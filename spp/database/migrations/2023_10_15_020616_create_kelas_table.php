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
        // Pada migration kelas
    Schema::create('kelas', function (Blueprint $table) {
        $table->id();
        $table->enum('kelas',['X','XI','XII']);
        $table->enum('jurusan',['AKL','PM','OTKP','TKJ','RPL']);
        $table->timestamps();
    });

    Schema::table('siswas', function (Blueprint $table) {
        $table->foreign('id_kelas')->references('id')->on('kelas')->onDelete('cascade');
    });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kelas');
    }
};
