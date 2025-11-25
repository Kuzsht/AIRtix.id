<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tiket', function (Blueprint $table) {
            $table->id('id_tiket');
            $table->string('asal_kota');
            $table->string('tujuan_kota');
            
            // foreign key
            $table->unsignedBigInteger('id_maskapai');
            $table->foreign('id_maskapai')
                  ->references('id_maskapai')
                  ->on('maskapai')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tiket');
    }
};
