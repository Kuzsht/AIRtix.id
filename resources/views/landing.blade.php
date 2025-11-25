@extends('layouts.app')

@section('title', 'AIRtix.id - Pesan Tiket Pesawat Mudah')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/landingPage.css') }}">
@endpush

@section('content')
<section class="hero">
    <div class="hero-content">
        <h2>Terbang Lebih Mudah, Hidup Lebih Indah</h2>
        <p>Pesan tiket pesawat ke seluruh dunia dengan harga terbaik dan layanan terpercaya</p>
        <button class="hero-btn" onclick="window.location.href='{{ route('search') }}'">🚀 Mulai Pesan Sekarang</button>
    </div>
</section>

<section class="stats-wrapper">
    <div class="stats-container">
        <div class="stat-box">
            <div class="stat-number">{{ number_format($totalTiket) }}</div>
            <div class="stat-label">Tiket</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ number_format($totalMaskapai) }}</div>
            <div class="stat-label">Maskapai</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ number_format($totalPemesanan) }}</div>
            <div class="stat-label">Pemesanan</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ number_format($totalUser) }}</div>
            <div class="stat-label">User Terdaftar</div>
        </div>
    </div>
</section>

<h2 class="section-title" data-text="LAYANAN">Layanan AIRtix.id</h2>

<section class="features">
    <div class="feature-card">
        <div class="feature-icon">🎫</div>
        <h3>Pesan Tiket</h3>
        <p>Cari dan pesan tiket pesawat sesuai tujuan, tanggal, dan dapatkan harga terbaik untuk perjalanan Anda.</p>
        <a href="{{ route('search') }}" class="feature-btn">Pesan Sekarang</a>
    </div>
    
    <div class="feature-card">
        <div class="feature-icon">📋</div>
        <h3>Riwayat Pemesanan</h3>
        <p>Lihat dan kelola semua riwayat pemesanan tiket Anda dengan mudah dalam satu tempat.</p>
        <a href="{{ route('history') }}" class="feature-btn">Lihat Riwayat</a>
    </div>
    
    <div class="feature-card">
        <div class="feature-icon">✅</div>
        <h3>Check-in Online</h3>
        <p>Hemat waktu Anda dengan melakukan check-in secara online sebelum keberangkatan.</p>
        <a href="{{ route('checkin') }}" class="feature-btn">Check-in Now</a>
    </div>
    
    <div class="feature-card">
        <div class="feature-icon">👤</div>
        <h3>Kelola Profil</h3>
        <p>Atur informasi akun dan preferensi perjalanan Anda untuk pengalaman yang lebih personal.</p>
        <a href="{{ route('profile') }}" class="feature-btn">Lihat Profil</a>
    </div>
</section>
@endsection