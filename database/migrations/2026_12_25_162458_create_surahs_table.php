<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surahs', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('nomor')->unique();
            $table->string('nama_latin');
            $table->string('arti');
            $table->string('nama_arab');
            $table->string('juz');
            $table->unsignedSmallInteger('jumlah_ayat');
            $table->enum('tempat_turun', ['Makkiyah', 'Madaniyah']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surahs');
    }
};
