<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel disasters.
     */
    public function up(): void
    {
        Schema::create('disasters', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_bencana'); // Contoh: Banjir, Gempa Bumi, Tanah Longsor
            $table->string('lokasi');        // Contoh: Jakarta, Jawa Barat
            $table->text('deskripsi');      // Keterangan detail kejadian
            $table->timestamps();           // Kolom created_at dan updated_at
        });
    }

    /**
     * Batalkan migrasi (hapus tabel).
     */
    public function down(): void
    {
        Schema::dropIfExists('disasters');
    }
};