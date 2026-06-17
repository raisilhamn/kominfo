<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presensi', function (Blueprint $table) {
            $table->id('id_presensi');
            $table->foreignId('id_pegawai')->constrained('pegawai', 'id_pegawai');
            $table->date('tanggal');
            $table->enum('status_hadir', ['hadir', 'alpa']);
            $table->time('jam_masuk')->nullable();
            $table->time('jam_keluar')->nullable();
            $table->time('jam_masuk_normal')->default('09:00:00');
            $table->time('jam_keluar_normal')->default('17:00:00');
            $table->integer('terlambat_menit')->default(0);
            $table->integer('lembur_menit')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presensi');
    }
};
