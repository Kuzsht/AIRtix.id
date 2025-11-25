@extends('layouts.app')

@section('title', 'Riwayat Pemesanan - AIRtix.id')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/history.css') }}">
@endpush

@section('content')
<div class="back-wrapper">
    <a href="{{ route('home') }}" class="back-btn">← Kembali ke Beranda</a>
</div>

<h1 class="page-title">📋 Riwayat Pemesanan</h1>

@if($bookings->count() == 0)
    <div class="empty-state">
        <div class="empty-icon">🔭</div>
        <h2 class="empty-title">Belum Ada Riwayat Pemesanan</h2>
        <p class="empty-text">Anda belum melakukan pemesanan tiket. Mulai perjalanan Anda sekarang!</p>
        <a href="{{ route('search') }}" class="btn">🚀 Pesan Tiket Sekarang</a>
    </div>
@else
    <div class="bookings-grid">
        @foreach($bookings as $booking)
            @php
                $seats = !empty($booking->kursi_dipilih) ? explode(',', $booking->kursi_dipilih) : [];
            @endphp
            <div class="booking-card">
                <div class="booking-header">
                    <div class="booking-code">{{ $booking->kode_pemesanan }}</div>
                    <span class="booking-status {{ $booking->checkin == 1 ? 'status-checkedin' : 'status-pending' }}">
                        {{ $booking->checkin == 1 ? 'Sudah Check-in' : 'Belum Check-in' }}
                    </span>
                </div>

                <div class="booking-route">
                    <div class="route-city">
                        <div class="route-city-name">{{ $booking->tiket->asal_kota }}</div>
                        <small>🛫 Keberangkatan</small>
                    </div>
                    <div class="route-icon">✈️</div>
                    <div class="route-city">
                        <div class="route-city-name">{{ $booking->tiket->tujuan_kota }}</div>
                        <small>🛬 Tujuan</small>
                    </div>
                </div>

                <div class="booking-details">
                    <div class="detail-row">
                        <span class="detail-label">✈️ Maskapai</span>
                        <span class="detail-value">{{ $booking->tiket->maskapai->nama_maskapai }}</span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">📅 Tanggal</span>
                        <span class="detail-value">{{ $booking->tanggal_keberangkatan->format('d M Y') }}</span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">👥 Penumpang</span>
                        <span class="detail-value">{{ $booking->jumlah_penumpang }} Orang</span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">🪑 Kursi</span>
                        <div class="seats-mini">
                            @foreach($seats as $seat)
                                <span class="seat-mini">{{ trim($seat) }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="booking-total">
                    <span class="total-label">Total Pembayaran:</span>
                    <span class="total-amount">Rp {{ number_format($booking->harga_total, 0, ',', '.') }}</span>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection