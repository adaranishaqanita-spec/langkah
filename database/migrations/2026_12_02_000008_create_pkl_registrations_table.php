<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pkl_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pkl_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('menunggu');
            $table->date('tanggal_daftar');
            $table->timestamps();
            $table->unique(['user_id', 'pkl_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pkl_registrations');
    }
};
