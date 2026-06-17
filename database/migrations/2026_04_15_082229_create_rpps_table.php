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
    Schema::create('rpps', function (Blueprint $table) {
        $table->id();
        $table->string('nama_guru');
        $table->string('mata_pelajaran');
        $table->string('kelas');
        $table->text('tujuan_pembelajaran');
        $table->text('kegiatan_pembelajaran');
        $table->text('penilaian');
        $table->integer('skor')->nullable(); // hasil evaluasi
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rpps');
    }
};
