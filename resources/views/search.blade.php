@extends('layouts.app')

@section('title', 'Pilih Penerbangan - AIRtix.id')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/search.css') }}">
@endpush

@section('content')
<div class="back-wrapper">
    <a href="{{ route('home') }}" class="back-btn">← Kembali ke Beranda</a>
</div>

<h1 class="page-title">Pilih Penerbangan</h1>

@if($tickets->count() > 0)
    <div class="flights-grid">
        @foreach($tickets as $ticket)
            <div class="flight-card">
                <div class="airline-name">
                    ✈️ {{ $ticket->maskapai->nama_maskapai }}
                </div>

                <div class="route-display">
                    <div class="city">
                        <div class="city-name">{{ $ticket->asal_kota }}</div>
                        <div class="city-label">🛫 Keberangkatan</div>
                    </div>
                    <div class="plane-icon">→</div>
                    <div class="city">
                        <div class="city-name">{{ $ticket->tujuan_kota }}</div>
                        <div class="city-label">🛬 Tujuan</div>
                    </div>
                </div>

                <div class="price-section">
                    <div class="price-label">Harga per Kursi</div>
                    <div class="price-amount">Rp {{ number_format($ticket->maskapai->harga_satukursi, 0, ',', '.') }}</div>
                </div>

                <form action="{{ route('booking.input') }}" method="get">
                    <input type="hidden" name="id_tiket" value="{{ $ticket->id_tiket }}">
                    <input type="hidden" name="from" value="{{ $ticket->asal_kota }}">
                    <input type="hidden" name="to" value="{{ $ticket->tujuan_kota }}">
                    <input type="hidden" name="airline" value="{{ $ticket->maskapai->nama_maskapai }}">
                    <input type="hidden" name="price" value="{{ $ticket->maskapai->harga_satukursi }}">
                    <button type="submit" class="select-btn">🎫 Pilih Penerbangan</button>
                </form>
            </div>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <div class="empty-icon">✈️</div>
        <h2 class="empty-title">Tidak Ada Penerbangan Tersedia</h2>
        <p style="color: #999; margin-bottom: 25px;">Belum ada tiket penerbangan yang terdaftar di sistem.</p>
    </div>
@endif
@endsection