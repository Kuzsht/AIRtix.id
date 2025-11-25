<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tiket;
use App\Models\Pemesanan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /**
     * Tampilkan halaman input detail pemesanan
     */
    public function input(Request $request)
    {
        // Validasi input GET
        $request->validate([
            'id_tiket' => 'required|integer|exists:tiket,id_tiket',
            'from' => 'required|string',
            'to' => 'required|string',
            'airline' => 'required|string',
            'price' => 'required|integer|min:0'
        ]);

        // Ambil data dari request
        $id_tiket = $request->id_tiket;
        $from = $request->from;
        $to = $request->to;
        $airline = $request->airline;
        $price = $request->price;

        // Validasi bahwa tiket benar-benar ada di database
        $ticket = Tiket::with('maskapai')
            ->where('id_tiket', $id_tiket)
            ->where('asal_kota', $from)
            ->where('tujuan_kota', $to)
            ->first();

        if (!$ticket || $ticket->maskapai->nama_maskapai != $airline) {
            return redirect()->route('search')->with('error', 'Data tiket tidak valid!');
        }

        return view('booking.input', compact('id_tiket', 'from', 'to', 'airline', 'price'));
    }

    /**
     * Tampilkan halaman pemilihan kursi
     */
    public function seat(Request $request)
    {
        // Validasi input
        $request->validate([
            'id_tiket' => 'required|integer|exists:tiket,id_tiket',
            'from' => 'required|string',
            'to' => 'required|string',
            'date' => 'required|date|after_or_equal:today',
            'airline' => 'required|string',
            'price' => 'required|integer|min:0',
            'penumpang' => 'required|integer|min:1|max:6'
        ]);

        $id_tiket = $request->id_tiket;
        $penumpang = $request->penumpang;
        $from = $request->from;
        $to = $request->to;
        $date = $request->date;
        $airline = $request->airline;
        $price = $request->price;

        // Validasi tanggal tidak boleh di masa lalu
        if (Carbon::parse($date)->lt(Carbon::today())) {
            return redirect()->back()->with('error', 'Tanggal keberangkatan tidak valid!');
        }

        // Ambil kursi yang sudah dipesan untuk tiket dan tanggal ini
        $bookings = Pemesanan::where('id_tiket', $id_tiket)
            ->where('tanggal_keberangkatan', $date)
            ->get();

        $bookedSeats = [];
        foreach ($bookings as $booking) {
            if (!empty($booking->kursi_dipilih)) {
                $seats = explode(',', $booking->kursi_dipilih);
                foreach ($seats as $seat) {
                    $bookedSeats[] = trim($seat);
                }
            }
        }

        return view('booking.seat', compact(
            'id_tiket', 
            'penumpang', 
            'from', 
            'to', 
            'date', 
            'airline', 
            'price', 
            'bookedSeats'
        ));
    }

    /**
     * Tampilkan halaman pembayaran
     */
    public function payment(Request $request)
    {
        // Validasi input
        $request->validate([
            'id_tiket' => 'required|integer|exists:tiket,id_tiket',
            'seats' => 'required|string',
            'passenger' => 'required|integer|min:1|max:6',
            'from' => 'required|string',
            'to' => 'required|string',
            'date' => 'required|date|after_or_equal:today',
            'airline' => 'required|string',
            'price' => 'required|integer|min:0'
        ]);

        $id_tiket = $request->id_tiket;
        $seatsRaw = $request->seats;
        $passengerCount = $request->passenger;
        $from = $request->from;
        $to = $request->to;
        $date = $request->date;
        $airline = $request->airline;
        $price = $request->price;

        // Parse seats
        $seats = array_filter(array_map('trim', explode(',', $seatsRaw)));

        // Validasi jumlah kursi sesuai dengan jumlah penumpang
        if (count($seats) != $passengerCount) {
            return redirect()->back()->with('error', 'Jumlah kursi tidak sesuai dengan jumlah penumpang!');
        }

        // Hitung total harga
        $totalPrice = $passengerCount * $price;

        return view('booking.payment', compact(
            'id_tiket',
            'seats',
            'passengerCount',
            'from',
            'to',
            'date',
            'airline',
            'price',
            'totalPrice'
        ));
    }

    /**
     * Proses pembayaran dan simpan pemesanan
     */
    public function success(Request $request)
    {
        // Validasi input
        $request->validate([
            'id_tiket' => 'required|integer|exists:tiket,id_tiket',
            'seats' => 'required|string',
            'passenger' => 'required|integer|min:1|max:6',
            'from' => 'required|string',
            'to' => 'required|string',
            'date' => 'required|date|after_or_equal:today',
            'price' => 'required|integer|min:0',
            'nama' => 'required|string|max:100',
            'card' => 'required|string|min:13|max:19',
            'exp' => 'required|string',
            'cvv' => 'required|string|min:3|max:4'
        ]);

        $id_tiket = $request->id_tiket;
        $seatsRaw = $request->seats;
        $passengerCount = $request->passenger;
        $from = $request->from;
        $to = $request->to;
        $date = $request->date;
        $price = $request->price;

        // Parse seats
        $seats = array_filter(array_map('trim', explode(',', $seatsRaw)));

        // Validasi jumlah kursi
        if (count($seats) != $passengerCount) {
            return redirect()->route('search')->with('error', 'Data tidak valid!');
        }

        // CEK KETERSEDIAAN KURSI (PENTING untuk menghindari double booking)
        $kursi_dipilih = implode(',', $seats);
        
        $existingBookings = Pemesanan::where('id_tiket', $id_tiket)
            ->where('tanggal_keberangkatan', $date)
            ->get();

        $bookedSeats = [];
        foreach ($existingBookings as $booking) {
            if (!empty($booking->kursi_dipilih)) {
                $existingSeats = explode(',', $booking->kursi_dipilih);
                foreach ($existingSeats as $seat) {
                    $bookedSeats[] = trim($seat);
                }
            }
        }

        // Cek apakah ada kursi yang bentrok
        $conflictSeats = array_intersect($seats, $bookedSeats);
        if (!empty($conflictSeats)) {
            return redirect()->route('search')->with('error', 
                'Kursi ' . implode(', ', $conflictSeats) . ' sudah dipesan. Silakan pilih kursi lain.');
        }

        // Generate kode booking unik
        $bookingCode = 'ATX' . strtoupper(substr(md5(time() . rand() . auth()->id()), 0, 8));

        // Hitung total harga
        $totalPrice = $passengerCount * $price;

        // Simpan ke database menggunakan transaction
        DB::beginTransaction();
        try {
            $pemesanan = Pemesanan::create([
                'kode_pemesanan' => $bookingCode,
                'tanggal_keberangkatan' => $date,
                'kursi_dipilih' => $kursi_dipilih,
                'jumlah_penumpang' => $passengerCount,
                'harga_total' => $totalPrice,
                'checkin' => 0,
                'id_tiket' => $id_tiket,
                'id_user' => auth()->id()
            ]);

            DB::commit();

            return view('booking.success', compact(
                'bookingCode',
                'from',
                'to',
                'date',
                'passengerCount',
                'seats',
                'totalPrice'
            ));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('search')->with('error', 'Terjadi kesalahan saat menyimpan pemesanan!');
        }
    }
}