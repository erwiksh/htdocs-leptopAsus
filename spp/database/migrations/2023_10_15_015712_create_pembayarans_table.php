<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_petugas'); // Kolom id_petugas sebagai foreign key
            $table->unsignedBigInteger('nisn'); // Kolom nisn sebagai foreign key
            $table->date('tanggal_pembayaran');
            $table->unsignedBigInteger('id_spp'); // Kolom id_spp sebagai foreign key
            $table->decimal('jumlah_bayar', 10, 2);
            $table->timestamps();
        
            // Definisi foreign key
            $table->foreign('id_petugas')->references('id')->on('petugas');
            $table->foreign('nisn')->references('nisn')->on('siswas');
            $table->foreign('id_spp')->references('id')->on('spps');
        });
        
    }
    

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pembayarans');
    }
};
