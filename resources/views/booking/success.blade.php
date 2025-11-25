@extends('layouts.app')

@section('title', 'Pembayaran Berhasil - AIRtix.id')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/paymentSuccess.css') }}">
@endpush

@section('content')
<div class="success-container">
    <div class="success-icon">✅</div>
    <h1 class="success-title">Pembayaran Berhasil!</h1>
    <p class="success-subtitle">Terima kasih, pembayaran Anda telah diterima dan diproses.</p>

    <div class="booking-code">
        <div class="booking-code-label">Kode Booking</div>
        <div class="booking-code-value">{{ $bookingCode }}</div>
    </div>

    <div class="summary-box">
        <div class="summary-title">📋 Detail Pemesanan</div>
        
        <div class="summary-row">
            <span class="summary-label">🛫 Dari:</span>
            <span class="summary-value">{{ $from }}</span>
        </div>

        <div class="summary-row">
            <span class="summary-label">🛬 Ke:</span>
            <span class="summary-value">{{ $to }}</span>
        </div>

        <div class="summary-row">
            <span class="summary-label">📅 Tanggal:</span>
            <span class="summary-value">{{ \Carbon\Carbon::parse($date)->format('d M Y') }}</span>
        </div>

        <div class="summary-row">
            <span class="summary-label">👥 Penumpang:</span>
            <span class="summary-value">{{ $passengerCount }} Orang</span>
        </div>

        <div class="summary-row">
            <span class="summary-label">🪑 Kursi:</span>
            <div class="seats-list">
                @if(!empty($seats) && is_array($seats) && count($seats) > 0)
                    @foreach($seats as $seat)
                        @php
                            $seatClean = trim($seat);
                        @endphp
                        @if(!empty($seatClean))
                            <span class="seat-badge">{{ $seatClean }}</span>
                        @endif
                    @endforeach
                @endif
            </div>
        </div>

        <div class="total-row">
            <span class="total-label">Total Pembayaran:</span>
            <span class="total-amount">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="action-buttons">
        <a href="{{ route('history') }}" class="btn btn-primary">📋 Lihat Riwayat</a>
        <a href="{{ route('home') }}" class="btn btn-secondary">🏠 Kembali ke Beranda</a>
    </div>
</div>
@endsection