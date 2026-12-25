<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('target_hafalans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_profile_id')->constrained('santri_profiles')->cascadeOnDelete();
            $table->string('periode');
            $table->string('target_materi');
            $table->date('tenggat')->nullable();
            $table->string('realisasi')->default('0');
            $table->unsignedTinyInteger('persen')->default(0);
            $table->enum('status', ['On Track', 'Tuntas', 'Perlu Evaluasi'])->default('On Track');
            $table->timestamps();
        });

        Schema::create('setoran_hafalans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_profile_id')->constrained('santri_profiles')->cascadeOnDelete();
            $table->foreignId('guru_profile_id')->nullable()->constrained('guru_profiles')->nullOnDelete();
            $table->foreignId('surah_id')->nullable()->constrained('surahs')->nullOnDelete();
            $table->string('surah_nama');
            $table->unsignedSmallInteger('ayat_awal');
            $table->unsignedSmallInteger('ayat_akhir');
            $table->unsignedSmallInteger('jumlah_ayat');
            $table->enum('predikat', ['Mutqin', 'Lancar', 'Ulang'])->default('Lancar');
            $table->text('catatan')->nullable();
            $table->timestamp('waktu_setor')->useCurrent();
            $table->timestamps();
        });

        Schema::create('murajaahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_profile_id')->constrained('santri_profiles')->cascadeOnDelete();
            $table->foreignId('guru_profile_id')->nullable()->constrained('guru_profiles')->nullOnDelete();
            $table->string('materi');
            $table->string('cakupan');
            $table->enum('metode', ['Disimak Guru', 'Tasmi / Pasangan', 'Murajaah Mandiri'])->default('Disimak Guru');
            $table->enum('tingkat', ['Sangat Lancar', 'Lancar', 'Perlu Ulang'])->default('Lancar');
            $table->text('catatan')->nullable();
            $table->timestamp('waktu_murajaah')->useCurrent();
            $table->timestamps();
        });

        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_tahfizh_id')->nullable()->constrained('kelas_tahfizh')->nullOnDelete();
            $table->foreignId('guru_profile_id')->nullable()->constrained('guru_profiles')->nullOnDelete();
            $table->string('kegiatan');
            $table->enum('jenis', ['Halaqah Setoran', 'Murajaah Bersama', 'Evaluasi'])->default('Halaqah Setoran');
            $table->string('hari');
            $table->string('jam');
            $table->string('kanal')->nullable();
            $table->timestamps();
        });

        Schema::create('pengaturans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_program')->default('Teman Tahfizh Online');
            $table->string('periode_aktif')->default('Semester Genap 2026/2027');
            $table->string('zona_waktu')->default('Asia/Jakarta');
            $table->string('email_admin')->default('admin@temantahfizh.id');
            $table->unsignedTinyInteger('batas_hari_tertinggal')->default(5);
            $table->unsignedTinyInteger('target_murajaah_pekan')->default(4);
            $table->boolean('pengingat_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturans');
        Schema::dropIfExists('jadwals');
        Schema::dropIfExists('murajaahs');
        Schema::dropIfExists('setoran_hafalans');
        Schema::dropIfExists('target_hafalans');
    }
};
