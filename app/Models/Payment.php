<?php

namespace App\Models;

use App\Models\Concerns\Archivable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Payment extends Model
{
    use Archivable;

    public const METHODS = ['transfer' => 'Transfer Bank', 'ewallet' => 'E-Wallet', 'cash' => 'Cash'];
    public const STATUSES = ['pending', 'paid', 'failed'];

    protected $table = 'tbl_payments';

    protected $fillable = ['booking_id', 'invoice_number', 'payment_method', 'amount', 'status', 'paid_at', 'archived'];

    protected $casts = ['paid_at' => 'datetime', 'amount' => 'integer'];

    protected static function booted(): void
    {
        static::creating(function (Payment $p) {
            $p->invoice_number = $p->invoice_number ?: 'TMP'.Str::random(10);
        });

        // Nomor invoice final: INV-20261124-0001
        static::created(function (Payment $p) {
            $p->invoice_number = 'INV-'.now()->format('Ymd').'-'.str_pad($p->id, 4, '0', STR_PAD_LEFT);
            $p->saveQuietly();
        });

        // paid_at otomatis mengikuti status
        static::saving(function (Payment $p) {
            if ($p->status === 'paid' && ! $p->paid_at) {
                $p->paid_at = now();
            } elseif ($p->status !== 'paid') {
                $p->paid_at = null;
            }
        });

        // Sinkron status booking: paid -> confirmed
        static::saved(function (Payment $p) {
            $booking = $p->booking;
            if (! $booking) {
                return;
            }
            if ($p->status === 'paid' && $booking->status === 'pending') {
                $booking->update(['status' => 'confirmed']);
            } elseif ($p->status !== 'paid' && $booking->status === 'confirmed') {
                $booking->update(['status' => 'pending']);
            }
        });
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
