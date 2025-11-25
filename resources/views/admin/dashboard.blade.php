@extends('layouts.admin')

@section('title', 'Admin Dashboard - AIRtix.id')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/adminDashboard.css') }}">
@endpush

@section('content')
<section class="hero">
    <div class="hero-content">
        <div class="admin-badge">👑 ADMIN DASHBOARD</div>
        <h2>Selamat Datang, Administrator!</h2>
        <p>Kelola sistem AIRtix.id dengan mudah dan efisien</p>
    </div>
</section>

<div class="container">
    <h2 class="section-title">Statistik Sistem</h2>
    
    <div class="stats-grid">
        <div class="stat-card">
            <span class="icon">👥</span>
            <h3>Total Pengguna</h3>
            <div class="number">{{ number_format($stats['users']) }}</div>
        </div>
        
        <div class="stat-card">
            <span class="icon">📋</span>
            <h3>Total Pemesanan</h3>
            <div class="number">{{ number_format($stats['bookings']) }}</div>
        </div>
        
        <div class="stat-card">
            <span class="icon">💰</span>
            <h3>Total Revenue</h3>
            <div class="number" style="font-size: 32px;">Rp {{ number_format($stats['revenue']/1000000, 1) }}JT</div>
        </div>
        
        <div class="stat-card">
            <span class="icon">✈️</span>
            <h3>Total Maskapai</h3>
            <div class="number">{{ number_format($stats['airlines']) }}</div>
        </div>
    </div>

    <h2 class="section-title">Menu Admin</h2>
    
    <div class="admin-menu">
        <a href="{{ route('admin.users') }}" class="admin-menu-item">
            <span class="icon">👥</span>
            <h4>Kelola User</h4>
            <p>Manage pengguna sistem</p>
        </a>
        
        <a href="{{ route('admin.airlines') }}" class="admin-menu-item">
            <span class="icon">✈️</span>
            <h4>Kelola Maskapai</h4>
            <p>Tambah/edit maskapai</p>
        </a>
        
        <a href="{{ route('admin.tickets') }}" class="admin-menu-item">
            <span class="icon">🎫</span>
            <h4>Kelola Tiket</h4>
            <p>Manage tiket penerbangan</p>
        </a>
        
        <a href="{{ route('admin.bookings') }}" class="admin-menu-item">
            <span class="icon">📋</span>
            <h4>Kelola Pemesanan</h4>
            <p>Lihat semua pemesanan</p>
        </a>
    </div>

    <div class="recent-bookings">
        <h3>📊 Pemesanan Terbaru</h3>
        @if($recentBookings->count() > 0)
            @foreach($recentBookings as $booking)
                <div class="booking-item">
                    <div>
                        <strong>{{ $booking->kode_pemesanan }}</strong><br>
                        <small>
                            {{ $booking->user->username }} • 
                            {{ $booking->tiket->maskapai->nama_maskapai }} • 
                            {{ $booking->tiket->asal_kota }} → 
                            {{ $booking->tiket->tujuan_kota }}
                        </small>
                    </div>
                    <div style="text-align: right;">
                        <strong>Rp {{ number_format($booking->harga_total, 0, ',', '.') }}</strong><br>
                        <small>{{ $booking->tanggal_keberangkatan->format('d M Y') }}</small>
                    </div>
                </div>
            @endforeach
        @else
            <p style="text-align: center; color: #999; padding: 40px 0;">Belum ada pemesanan</p>
        @endif
    </div>
</div>
@endsection