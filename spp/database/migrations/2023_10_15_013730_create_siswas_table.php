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
        Schema::create('siswas', function (Blueprint $table) {
            $table->id('nisn', 10);
            $table->char('nis', 8);
            $table->string('nama', 35);
            $table->string('photo')->nullable(); // Menggunakan string untuk menyimpan nama file
            $table->text('tempat_tgllahir');
            $table->enum('agama',['islam','katolik','kristen','budha','hindu']);
            $table->string('jurusan');
            $table->string('tahun_angkatan');
            $table->unsignedBigInteger('id_kelas'); // Kolom id_kelas sebagai foreign key
            $table->text('alamat');
            $table->char('no_telp', 15);
            $table->unsignedBigInteger('id_spp'); // Kolom id_spp sebagai foreign key
            $table->timestamps();
        
            // Definisi foreign key
            $table->foreign('id_kelas')->references('id')->on('kelas'); // Pastikan ini sesuai dengan nama tabel dan kolom di tabel kelas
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
        Schema::dropIfExists('siswas');
    }
};
