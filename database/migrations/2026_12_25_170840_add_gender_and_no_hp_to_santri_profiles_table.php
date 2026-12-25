<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('santri_profiles', function (Blueprint $table) {
            $table->enum('gender', ['L', 'P'])->default('L')->after('nis');
            $table->string('no_hp', 25)->nullable()->after('gender');
        });
    }

    public function down(): void
    {
        Schema::table('santri_profiles', function (Blueprint $table) {
            $table->dropColumn(['gender', 'no_hp']);
        });
    }
};