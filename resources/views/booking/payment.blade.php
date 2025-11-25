@extends('layouts.app')

@section('title', 'Pembayaran - AIRtix.id')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/bookingPayment.css') }}">
@endpush

@section('content')
<h1 class="page-title">💳 Pembayaran</h1>

<div class="payment-wrapper">
    <!-- Summary Card -->
    <div class="card">
        <h2 class="card-title">📋 Ringkasan Pemesanan</h2>
        
        <div class="summary-item">
            <label>🛫 Dari:</label>
            <span>{{ $from }}</span>
        </div>

        <div class="summary-item">
            <label>🛬 Ke:</label>
            <span>{{ $to }}</span>
        </div>

        <div class="summary-item">
            <label>📅 Tanggal:</label>
            <span>{{ \Carbon\Carbon::parse($date)->format('d M Y') }}</span>
        </div>

        <div class="summary-item">
            <label>👥 Penumpang:</label>
            <span>{{ $passengerCount }} Orang</span>
        </div>

        <div class="seats-display">
            <strong>Kursi Dipilih:</strong>
            <div class="seat-tags">
                @if(!empty($seats))
                    @foreach($seats as $seat)
                        <span class="seat-tag">{{ $seat }}</span>
                    @endforeach
                @else
                    <span style="color: #999;">Belum ada kursi dipilih</span>
                @endif
            </div>
        </div>

        <div class="price-total">
            <div class="label">Total Pembayaran</div>
            <div class="amount">Rp {{ number_format($totalPrice, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Payment Form Card -->
    <div class="card">
        <h2 class="card-title">💳 Informasi Pembayaran</h2>

        <div class="card-visual">
            <div class="card-chip"></div>
            <div class="card-number">•••• •••• •••• ••••</div>
            <div class="card-info">
                <span>CARD HOLDER</span>
                <span>MM/YY</span>
            </div>
        </div>

        <form action="{{ route('booking.success') }}" method="POST" id="paymentForm">
            @csrf
            
            <!-- Hidden fields untuk kirim data -->
            <input type="hidden" name="id_tiket" value="{{ $id_tiket }}">
            <input type="hidden" name="seats" value="{{ implode(',', $seats) }}">
            <input type="hidden" name="passenger" value="{{ $passengerCount }}">
            <input type="hidden" name="from" value="{{ $from }}">
            <input type="hidden" name="to" value="{{ $to }}">
            <input type="hidden" name="date" value="{{ $date }}">
            <input type="hidden" name="price" value="{{ $price }}">

            <div class="form-group">
                <label for="nama">👤 Nama Pemilik Kartu</label>
                <input type="text" id="nama" name="nama" placeholder="Contoh: Budi Santoso" required maxlength="100">
            </div>

            <div class="form-group">
                <label for="card">💳 Nomor Kartu</label>
                <input type="text" id="card" name="card" maxlength="19" placeholder="1234 5678 9012 3456" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="exp">📅 Expired</label>
                    <input type="month" id="exp" name="exp" required>
                </div>

                <div class="form-group">
                    <label for="cvv">🔒 CVV</label>
                    <input type="password" id="cvv" name="cvv" maxlength="4" placeholder="123" required>
                </div>
            </div>

            <div class="btn-container">
                <a href="javascript:history.back()" class="btn btn-back">← Kembali</a>
                <button type="submit" class="btn btn-pay">💰 Bayar Sekarang</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Format card number
    const cardInput = document.getElementById('card');
    cardInput.addEventListener('input', (e) => {
        let value = e.target.value.replace(/\s/g, '');
        let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
        e.target.value = formattedValue;
    });

    // Validasi hanya angka untuk card
    cardInput.addEventListener('keypress', (e) => {
        if (!/[0-9]/.test(e.key) && e.key !== 'Backspace') {
            e.preventDefault();
        }
    });

    // Validasi cvv
    const cvvInput = document.getElementById('cvv');
    cvvInput.addEventListener('keypress', (e) => {
        if (!/[0-9]/.test(e.key) && e.key !== 'Backspace') {
            e.preventDefault();
        }
    });
    
    // Set minimum bulan ke bulan ini
    const expInput = document.getElementById('exp');
    const today = new Date();
    const minMonth = today.toISOString().slice(0, 7);
    expInput.min = minMonth;
    
    // Validasi form
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        const cardNumber = cardInput.value.replace(/\s/g, '');
        const cvv = cvvInput.value;
        const exp = expInput.value;
        
        if (cardNumber.length < 13 || cardNumber.length > 19) {
            e.preventDefault();
            alert('Nomor kartu tidak valid!');
            return false;
        }
        
        if (cvv.length < 3 || cvv.length > 4) {
            e.preventDefault();
            alert('CVV tidak valid!');
            return false;
        }
        
        if (!exp) {
            e.preventDefault();
            alert('Tanggal expired harus diisi!');
            return false;
        }
    });
</script>
@endpush