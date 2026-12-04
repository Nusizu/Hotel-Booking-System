{{-- Langkah status booking. Variabel: $booking --}}
@php
    $paid = $booking->payment?->status === 'paid';
    $confirmed = in_array($booking->status, ['confirmed', 'completed'], true);
    $completed = $booking->status === 'completed';
@endphp
@if ($booking->status === 'cancelled')
    <div class="alert alert-danger"><i class="bi bi-x-circle me-1"></i> Booking ini telah dibatalkan.</div>
@else
    <ul class="steps">
        <li class="done"><span class="dot"><i class="bi bi-check-lg"></i></span><div>Booking dibuat</div></li>
        <li class="{{ $paid ? 'done' : 'current' }}"><span class="dot"><i class="bi {{ $paid ? 'bi-check-lg' : 'bi-credit-card' }}"></i></span><div>Pembayaran</div></li>
        <li class="{{ $confirmed ? 'done' : ($paid ? 'current' : '') }}"><span class="dot"><i class="bi {{ $confirmed ? 'bi-check-lg' : 'bi-patch-check' }}"></i></span><div>Dikonfirmasi</div></li>
        <li class="{{ $completed ? 'done' : '' }}"><span class="dot"><i class="bi {{ $completed ? 'bi-check-lg' : 'bi-flag' }}"></i></span><div>Selesai</div></li>
    </ul>
@endif
