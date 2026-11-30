<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('billing_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pc_id')->constrained('pcs')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('nama_pelanggan', 100);
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai')->nullable();
            $table->unsignedInteger('durasi_menit')->nullable();
            $table->unsignedInteger('tarif_per_jam');
            $table->unsignedInteger('biaya_pc')->default(0);
            $table->unsignedInteger('biaya_fnb')->default(0);
            $table->unsignedInteger('total_bayar')->default(0);
            $table->enum('status', ['aktif', 'selesai'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billing_sessions');
    }
};
