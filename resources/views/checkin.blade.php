@extends('layouts.app')

@section('title', 'Check-in Online - AIRtix.id')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/checkIn.css') }}">
@endpush

@section('content')
<div class="back-wrapper">
    <a href="{{ route('home') }}" class="back-btn">← Kembali ke Beranda</a>
</div>

<h1 class="page-title">✅ Check-in Online</h1>

@if(session('success'))
    <div class="success-alert">
        <div class="icon">✅</div>
        <div class="text">
            <div class="title">Check-in Berhasil!</div>
            <div class="desc">{{ session('success') }}</div>
        </div>
    </div>
@endif

@if($pendingBookings->count() == 0)
    <div class="empty-state">
        <div class="empty-icon">✈️</div>
        <h2 class="empty-title">Tidak Ada Booking untuk Check-in</h2>
        <p class="empty-text">Anda belum memiliki booking yang perlu di-check-in. Pesan tiket terlebih dahulu!</p>
        <a href="{{ route('search') }}" class="btn">🚀 Pesan Tiket Sekarang</a>
    </div>
@else
    <div class="checkin-grid">
        @foreach($pendingBookings as $booking)
            @php
                $seats = !empty($booking->kursi_dipilih) ? explode(',', $booking->kursi_dipilih) : [];
            @endphp
            <div class="checkin-card">
                <div class="card-header">
                    <div class="booking-code-display">{{ $booking->kode_pemesanan }}</div>
                </div>

                <div class="route-display">
                    <div class="city-display">
                        <div class="city-name">{{ $booking->tiket->asal_kota }}</div>
                        <div class="city-label">🛫 Keberangkatan</div>
                    </div>
                    <div class="plane-icon">✈️</div>
                    <div class="city-display">
                        <div class="city-name">{{ $booking->tiket->tujuan_kota }}</div>
                        <div class="city-label">🛬 Tujuan</div>
                    </div>
                </div>

                <div class="flight-details">
                    <div class="detail-item">
                        <span class="detail-label">✈️ Maskapai</span>
                        <span class="detail-value">{{ $booking->tiket->maskapai->nama_maskapai }}</span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">📅 Tanggal Keberangkatan</span>
                        <span class="detail-value">{{ $booking->tanggal_keberangkatan->format('d M Y') }}</span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">👥 Jumlah Penumpang</span>
                        <span class="detail-value">{{ $booking->jumlah_penumpang }} Orang</span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">🪑 Kursi</span>
                        <div class="seats-display-mini">
                            @foreach($seats as $seat)
                                <span class="seat-badge-mini">{{ trim($seat) }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">💰 Total Pembayaran</span>
                        <span class="detail-value">Rp {{ number_format($booking->harga_total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('checkin.process') }}" class="checkin-form" onsubmit="return confirm('Apakah Anda yakin ingin melakukan check-in?')">
                    @csrf
                    <input type="hidden" name="id_pemesanan" value="{{ $booking->id_pemesanan }}">
                    <button type="submit" class="checkin-btn">✅ Check-in Sekarang</button>
                </form>
            </div>
        @endforeach
    </div>
@endif
@endsection

@push('scripts')
<script>
    const successAlert = document.querySelector('.success-alert');
    if (successAlert) {
        setTimeout(() => {
            successAlert.style.transition = 'all 0.5s ease';
            successAlert.style.opacity = '0';
            successAlert.style.transform = 'translateY(-20px)';
            setTimeout(() => successAlert.remove(), 500);
        }, 5000);
    }
</script>
@endpush