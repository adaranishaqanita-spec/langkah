<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('name');
            $table->string('role')->default('siswa')->after('password');
            $table->string('sekolah')->nullable()->after('role');
            $table->string('kelas')->nullable()->after('sekolah');
            $table->string('nisn', 20)->nullable()->after('kelas');
            $table->string('no_telepon', 20)->nullable()->after('nisn');
            $table->unsignedSmallInteger('tahun_masuk')->nullable()->after('no_telepon');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'role', 'sekolah', 'kelas', 'nisn', 'no_telepon', 'tahun_masuk']);
        });
    }
};
