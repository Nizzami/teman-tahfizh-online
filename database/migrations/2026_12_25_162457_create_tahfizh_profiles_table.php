<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guru_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('gelar')->nullable();
            $table->string('no_hp', 25)->nullable();
            $table->enum('status', ['Aktif', 'Cuti', 'Nonaktif'])->default('Aktif');
            $table->timestamps();
        });

        Schema::create('kelas_tahfizh', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('program');
            $table->foreignId('guru_profile_id')->nullable()->constrained('guru_profiles')->nullOnDelete();
            $table->string('jadwal_ringkas')->nullable();
            $table->unsignedInteger('kuota')->default(20);
            $table->enum('status', ['Aktif', 'Penuh', 'Arsip'])->default('Aktif');
            $table->timestamps();
        });

        Schema::create('santri_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nis')->unique();
            $table->foreignId('kelas_tahfizh_id')->nullable()->constrained('kelas_tahfizh')->nullOnDelete();
            $table->foreignId('guru_profile_id')->nullable()->constrained('guru_profiles')->nullOnDelete();
            $table->string('capaian_label')->default('0 Juz');
            $table->unsignedTinyInteger('capaian_persen')->default(0);
            $table->enum('status', ['Aktif', 'Cuti', 'Lulus'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('santri_profiles');
        Schema::dropIfExists('kelas_tahfizh');
        Schema::dropIfExists('guru_profiles');
    }
};
