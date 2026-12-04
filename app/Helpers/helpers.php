<?php

use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

if (! function_exists('fnumber')) {
    /** Format angka: 10000 -> 10.000 */
    function fnumber($value): string
    {
        return number_format((float) $value, 0, ',', '.');
    }
}

if (! function_exists('rupiah')) {
    /** Format rupiah: 850000 -> Rp 850.000 */
    function rupiah($value): string
    {
        return 'Rp '.fnumber($value);
    }
}

if (! function_exists('fdate')) {
    /** Format tanggal: 2026-02-01 -> 1 Feb 2026 */
    function fdate($value): string
    {
        return $value ? Carbon::parse($value)->translatedFormat('j M Y') : '-';
    }
}

if (! function_exists('img_src')) {
    /** URL gambar upload, fallback ke placeholder di public/img */
    function img_src(?string $path): string
    {
        return ($path && file_exists(public_path($path)))
            ? asset($path)
            : asset('img/no-image.svg');
    }
}

if (! function_exists('upload_image')) {
    /**
     * Simpan gambar ke public/uploads/{folder} dengan format nama YmdHis-nama-file.ext
     * @return string path relatif (disimpan di kolom img_url)
     */
    function upload_image(UploadedFile $file, string $folder): string
    {
        // Ekstensi diambil dari ISI file (bukan nama file dari pengguna) agar lebih aman
        $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
        $ext = $ext === 'jpeg' ? 'jpg' : $ext;

        $name = now()->format('YmdHis').'-'
            .(Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'file')
            .'.'.$ext;

        $file->move(public_path('uploads/'.$folder), $name);

        return 'uploads/'.$folder.'/'.$name;
    }
}

if (! function_exists('delete_image')) {
    /** Hapus file gambar lama dari public/ */
    function delete_image(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}

if (! function_exists('wa_phone')) {
    /** Normalisasi nomor WhatsApp: 0812xxx -> 62812xxx */
    function wa_phone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return $digits;
    }
}

if (! function_exists('badge_class')) {
    /** Kelas badge Bootstrap berdasarkan status booking / pembayaran / kamar */
    function badge_class(?string $status): string
    {
        return match ($status) {
            'confirmed', 'paid', 'available' => 'bg-success',
            'cancelled', 'failed', 'maintenance' => 'bg-danger',
            'completed' => 'bg-secondary',
            default => 'bg-warning text-dark', // pending
        };
    }
}

if (! function_exists('make_slug')) {
    /** Slug unik pada tabel tertentu (menambah -2, -3, ... jika sudah dipakai) */
    function make_slug(string $table, string $text, ?int $ignoreId = null): string
    {
        $base = Str::slug($text) ?: 'item';
        $slug = $base;
        $i = 2;

        while (\Illuminate\Support\Facades\DB::table($table)
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}

if (! function_exists('wa_link')) {
    /** Link WhatsApp (wa.me) dengan pesan otomatis */
    function wa_link(?string $phone, string $text): string
    {
        return 'https://wa.me/'.wa_phone($phone).'?text='.rawurlencode($text);
    }
}
