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
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->string('kode_booking', 20)->nullable()->unique();
        $table->foreignId('perangkat_daerah_id')->constrained('perangkat_daerah');
        $table->date('tanggal_mulai');
        $table->date('tanggal_selesai');
        $table->time('jam_mulai');
        $table->time('jam_selesai');
        $table->string('judul_meeting');
        $table->string('nama_pemesan');
        $table->string('no_whatsapp', 20);
        $table->string('file_surat');
        $table->string('status')->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
