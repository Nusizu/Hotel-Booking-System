<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Invoice {{ $booking->booking_code }}</title>
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
    h1 { font-size: 22px; margin: 0; color: #1e3a5f; }
    table { width: 100%; border-collapse: collapse; }
    .head td { vertical-align: top; }
    .items th { background: #1e3a5f; color: #fff; text-align: left; padding: 7px; }
    .items td { border-bottom: 1px solid #ddd; padding: 7px; }
    .right { text-align: right; }
    .box { background: #f4f6f9; padding: 8px 10px; margin-top: 14px; }
    .badge { padding: 2px 8px; color: #fff; font-size: 11px; }
    .paid { background: #198754; } .pending { background: #e0a800; } .failed { background: #dc3545; }
</style>
</head>
<body>
<table class="head">
    <tr>
        <td><h1>INVOICE</h1><div>Hotel System</div></td>
        <td class="right">
            <div><strong>{{ $booking->payment->invoice_number ?? 'Belum ada invoice' }}</strong></div>
            <div>Kode Booking: {{ $booking->booking_code }}</div>
            <div>Tanggal: {{ fdate(now()) }}</div>
        </td>
    </tr>
</table>

<div class="box">
    <strong>Ditagihkan kepada</strong><br>
    {{ $booking->guest_name }}<br>
    {{ $booking->guest_phone }}<br>
    Akun: {{ $booking->user->email }}
</div>

<table class="items" style="margin-top:14px">
    <thead><tr><th>Deskripsi</th><th>Check-in</th><th>Check-out</th><th class="right">Malam</th><th class="right">Harga / Malam</th><th class="right">Subtotal</th></tr></thead>
    <tbody>
        <tr>
            <td>{{ $booking->room->hotel->name }}<br>{{ $booking->room->roomType->name }} - Kamar {{ $booking->room->room_number }}</td>
            <td>{{ fdate($booking->check_in_date) }}</td>
            <td>{{ fdate($booking->check_out_date) }}</td>
            <td class="right">{{ $booking->total_nights }}</td>
            <td class="right">{{ rupiah($booking->room->price_per_night) }}</td>
            <td class="right">{{ rupiah($booking->total_price) }}</td>
        </tr>
        <tr><td colspan="5" class="right"><strong>Total</strong></td><td class="right"><strong>{{ rupiah($booking->total_price) }}</strong></td></tr>
    </tbody>
</table>

<div class="box">
    <strong>Status Booking:</strong> {{ ucfirst($booking->status) }}<br>
    <strong>Pembayaran:</strong>
    @if ($booking->payment)
        <span class="badge {{ $booking->payment->status }}">{{ strtoupper($booking->payment->status) }}</span>
        via {{ \App\Models\Payment::METHODS[$booking->payment->payment_method] }}
        @if ($booking->payment->paid_at) pada {{ fdate($booking->payment->paid_at) }} @endif
    @else
        <span class="badge pending">BELUM BAYAR</span>
    @endif
</div>

<p style="margin-top:24px;color:#666">Terima kasih telah memesan di Hotel System. Invoice ini dibuat otomatis oleh sistem.</p>
</body>
</html>
