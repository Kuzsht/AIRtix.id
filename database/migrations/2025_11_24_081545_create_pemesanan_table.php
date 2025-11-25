<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id('id_pemesanan');
            $table->string('kode_pemesanan')->unique();
            $table->date('tanggal_keberangkatan');
            $table->string('kursi_dipilih');
            $table->integer('jumlah_penumpang');
            $table->decimal('harga_total', 10, 2);
            $table->boolean('checkin')->default(0);
            $table->foreignId('id_tiket')->constrained('tiket', 'id_tiket')->onDelete('cascade');
            $table->foreignId('id_user')->constrained('user', 'id_user')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pemesanan');
    }
};