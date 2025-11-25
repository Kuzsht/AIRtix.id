@extends('layouts.app')

@section('title', 'Detail Pemesanan - AIRtix.id')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/inputSearch.css') }}">
@endpush

@section('content')
<div class="container">
    <h1 class="page-title">Detail Pemesanan</h1>
    <p class="subtitle">Lengkapi informasi penerbangan Anda</p>

    <div class="flight-summary">
        <div class="summary-title">✈️ Penerbangan Dipilih</div>
        <div class="flight-route">
            <div class="route-city">
                <div class="route-city-name">{{ $from }}</div>
            </div>
            <div class="route-arrow">→</div>
            <div class="route-city">
                <div class="route-city-name">{{ $to }}</div>
            </div>
        </div>
        <div class="airline-info">
            🛫 {{ $airline }}
        </div>
    </div>

    <form method="GET" action="{{ route('booking.seat') }}" id="bookingForm">
        <input type="hidden" name="id_tiket" value="{{ $id_tiket }}">
        <input type="hidden" name="from" value="{{ $from }}">
        <input type="hidden" name="to" value="{{ $to }}">
        <input type="hidden" name="airline" value="{{ $airline }}">
        <input type="hidden" name="price" value="{{ $price }}">

        <div class="form-group">
            <label for="date">📅 Tanggal Keberangkatan</label>
            <input type="date" id="date" name="date" required min="{{ date('Y-m-d') }}">
        </div>

        <div class="form-group">
            <label for="penumpang">👥 Jumlah Penumpang</label>
            <select id="penumpang" name="penumpang" required>
                <option value="">-- Pilih Jumlah Penumpang --</option>
                <option value="1">1 Penumpang</option>
                <option value="2">2 Penumpang</option>
                <option value="3">3 Penumpang</option>
                <option value="4">4 Penumpang</option>
                <option value="5">5 Penumpang</option>
                <option value="6">6 Penumpang</option>
            </select>
        </div>

        <div class="price-estimate">
            <div class="price-estimate-label">Estimasi Total Harga</div>
            <div class="price-estimate-amount" id="totalPrice">Rp 0</div>
        </div>

        <div class="btn-container">
            <a href="{{ route('search') }}" class="btn btn-back">← Kembali</a>
            <button type="submit" class="btn btn-submit">Pilih Kursi →</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const pricePerSeat = parseInt("{{ $price }}");
    const penumpangSelect = document.getElementById('penumpang');
    const totalPriceDisplay = document.getElementById('totalPrice');

    penumpangSelect.addEventListener('change', function() {
        const passengerCount = parseInt(this.value) || 0;
        const totalPrice = pricePerSeat * passengerCount;
        
        totalPriceDisplay.textContent = 'Rp ' + totalPrice.toLocaleString('id-ID');
    });

    // Set tanggal minimum hari ini
    document.getElementById('date').min = new Date().toISOString().split('T')[0];
    
    // Validasi form sebelum submit
    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        const date = document.getElementById('date').value;
        const penumpang = document.getElementById('penumpang').value;
        
        if (!date || !penumpang) {
            e.preventDefault();
            alert('Silakan lengkapi semua data!');
            return false;
        }
        
        // Validasi tanggal tidak boleh di masa lalu
        const selectedDate = new Date(date);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            e.preventDefault();
            alert('Tanggal keberangkatan tidak boleh di masa lalu!');
            return false;
        }
    });
</script>
@endpush