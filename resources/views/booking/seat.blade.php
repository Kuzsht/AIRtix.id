@extends('layouts.app')

@section('title', 'Pilih Kursi - AIRtix.id')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/seat.css') }}">
@endpush

@section('content')
<div class="back-wrapper">
    <a href="javascript:history.back()" class="back-btn">← Kembali</a>
</div>

<div class="container">
    <h2>Pilih Kursi Penumpang</h2>
    
    <div class="passenger-info">
        <p>Jumlah Penumpang: <span>{{ $penumpang }}</span> Orang</p>
    </div>

    <form id="seatForm" method="GET" action="{{ route('booking.payment') }}">
        <!-- Hidden fields -->
        <input type="hidden" name="id_tiket" value="{{ $id_tiket }}">
        <input type="hidden" name="from" value="{{ $from }}">
        <input type="hidden" name="to" value="{{ $to }}">
        <input type="hidden" name="date" value="{{ $date }}">
        <input type="hidden" name="airline" value="{{ $airline }}">
        <input type="hidden" name="price" value="{{ $price }}">
        <input type="hidden" name="passenger" value="{{ $penumpang }}">
        <input type="hidden" name="seats" id="selectedSeats" value="">
        
        <div class="airplane-container">
            <div class="cockpit">
                <span>🧑‍✈️ KOKPIT</span>
            </div>
            
            <div class="seats">
                @for ($i = 1; $i <= 20; $i++)
                    @php
                        $seatNumber = "K" . $i;
                        $isBooked = in_array($seatNumber, $bookedSeats);
                    @endphp
                    <div class="seat {{ $isBooked ? 'booked' : '' }}" 
                         data-seat="{{ $seatNumber }}"
                         @if($isBooked) data-booked="true" @endif>
                        {{ $seatNumber }}
                    </div>
                @endfor
            </div>
        </div>

        <div class="legend">
            <div class="legend-item">
                <div class="legend-box available"></div>
                <span>Tersedia</span>
            </div>
            <div class="legend-item">
                <div class="legend-box selected-demo"></div>
                <span>Dipilih</span>
            </div>
            <div class="legend-item">
                <div class="legend-box booked-demo"></div>
                <span>Terpesan</span>
            </div>
        </div>

        <div class="selection-counter">
            <p>Kursi Terpilih: <span id="counterDisplay">0</span> / {{ $penumpang }}</p>
        </div>

        <button type="submit" class="submit-btn" id="submitBtn" disabled>🚀 Lanjutkan ke Pembayaran</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const seats = document.querySelectorAll('.seat');
    const selectedSeatsInput = document.getElementById('selectedSeats');
    const seatForm = document.getElementById('seatForm');
    const submitBtn = document.getElementById('submitBtn');
    const counterDisplay = document.getElementById('counterDisplay');
    const maxSeats = parseInt(@json($penumpang));


    let selected = [];

    function updateCounter() {
        counterDisplay.textContent = selected.length;
        
        if (selected.length === maxSeats) {
            submitBtn.disabled = false;
            submitBtn.style.opacity = '1';
        } else {
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.5';
        }
    }

    seats.forEach(seat => {
        // Skip kursi yang sudah dipesan
        if (seat.dataset.booked === 'true') {
            seat.addEventListener('click', () => {
                alert('⚠️ Kursi ini sudah dipesan oleh penumpang lain!');
            });
            return;
        }

        seat.addEventListener('click', () => {
            const seatNumber = seat.dataset.seat;

            if (seat.classList.contains('selected')) {
                seat.classList.remove('selected');
                selected = selected.filter(s => s !== seatNumber);
            } else {
                if (selected.length < maxSeats) {
                    seat.classList.add('selected');
                    selected.push(seatNumber);
                } else {
                    seat.style.animation = 'shake 0.5s';
                    setTimeout(() => {
                        seat.style.animation = '';
                    }, 500);
                    
                    alert(`⚠️ Anda hanya bisa memilih ${maxSeats} kursi!`);
                }
            }

            selectedSeatsInput.value = selected.join(',');
            updateCounter();
        });
    });

    seatForm.addEventListener('submit', (e) => {
        if (selected.length !== maxSeats) {
            e.preventDefault();
            alert(`⚠️ Silakan pilih tepat ${maxSeats} kursi sebelum melanjutkan!`);
        }
    });

    updateCounter();
</script>
@endpush