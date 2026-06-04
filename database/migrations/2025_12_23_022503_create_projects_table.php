<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // Identitas proyek
            $table->string('kode_proyek', 50)->unique();
            $table->string('nama_proyek', 150);
            $table->text('deskripsi')->nullable();

            // Keuangan
            $table->decimal('nilai_proyek', 15, 2)->default(0);
            $table->decimal('nilai_diajukan', 15, 2)->default(0);
            $table->decimal('nilai_disetujui', 15, 2)->nullable();

            // File & gambar (path saja)
            $table->string('path_gambar')->nullable();
            $table->string('path_file')->nullable();

            // Persetujuan direktur
            $table->enum('status_persetujuan', [
                'menunggu',
                'disetujui',
                'ditolak'
            ])->default('menunggu');

            $table->text('catatan_persetujuan')->nullable();
            $table->timestamp('tanggal_persetujuan')->nullable();
            $table->string('disetujui_oleh', 100)->nullable();

            // Sistem
            $table->string('dibuat_oleh', 100);
            $table->boolean('aktif')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
