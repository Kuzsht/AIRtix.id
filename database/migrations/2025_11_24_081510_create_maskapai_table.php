<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('maskapai', function (Blueprint $table) {
            $table->id('id_maskapai');
            $table->string('nama_maskapai');
            $table->integer('harga_satukursi');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('maskapai');
    }
};