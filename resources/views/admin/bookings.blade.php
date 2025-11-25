@extends('layouts.admin')

@section('title', 'Kelola Pemesanan - AIRtix.id Admin')

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="back-btn">← Kembali ke Dashboard</a>
            <h1 class="page-title">📋 Kelola Pemesanan</h1>
            <p class="page-subtitle">Manage semua pemesanan tiket</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-cards">
        <div class="stat-card">
            <div class="stat-icon">📋</div>
            <div class="stat-info">
                <div class="stat-label">Total Pemesanan</div>
                <div class="stat-value">{{ number_format($totalBookings) }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">💰</div>
            <div class="stat-info">
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <div class="stat-info">
                <div class="stat-label">Sudah Check-in</div>
                <div class="stat-value">{{ number_format($checkedIn) }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">⏳</div>
            <div class="stat-info">
                <div class="stat-label">Belum Check-in</div>
                <div class="stat-value">{{ number_format($pending) }}</div>
            </div>
        </div>
    </div>

    <div class="data-table">
        <div class="table-header">
            <h2>📊 Daftar Pemesanan</h2>
        </div>
        
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kode Booking</th>
                        <th>User</th>
                        <th>Rute</th>
                        <th>Maskapai</th>
                        <th>Tanggal</th>
                        <th>Penumpang</th>
                        <th>Kursi</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        @php
                            $seats = !empty($booking->kursi_dipilih) ? explode(',', $booking->kursi_dipilih) : [];
                        @endphp
                        <tr>
                            <td>{{ $booking->id_pemesanan }}</td>
                            <td><strong>{{ $booking->kode_pemesanan }}</strong></td>
                            <td>
                                <div>{{ $booking->user->name }}</div>
                                <small style="color: #999;">{{ $booking->user->email_user }}</small>
                            </td>
                            <td>{{ $booking->tiket->asal_kota }} → {{ $booking->tiket->tujuan_kota }}</td>
                            <td>{{ $booking->tiket->maskapai->nama_maskapai }}</td>
                            <td>{{ $booking->tanggal_keberangkatan->format('d M Y') }}</td>
                            <td>{{ $booking->jumlah_penumpang }} orang</td>
                            <td>
                                <div class="seats-display">
                                    @foreach($seats as $seat)
                                        <span class="seat-badge">{{ trim($seat) }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td><strong>Rp {{ number_format($booking->harga_total, 0, ',', '.') }}</strong></td>
                            <td>
                                @if($booking->checkin == 1)
                                    <span class="badge badge-success">✅ Check-in</span>
                                @else
                                    <span class="badge badge-warning">⏳ Pending</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <form method="POST" action="{{ route('admin.bookings.checkin', $booking->id_pemesanan) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-action btn-edit" 
                                                onclick="return confirm('Ubah status check-in?')">
                                            🔄 Toggle
                                        </button>
                                    </form>
                                    
                                    <form method="POST" action="{{ route('admin.bookings.delete', $booking->id_pemesanan) }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" 
                                                onclick="return confirm('Yakin ingin menghapus pemesanan ini?')">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection