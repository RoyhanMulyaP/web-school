<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('tingkat');        // X, XI, XII
            $table->string('jurusan');        // RPL, AK, MP, BD, LP
            $table->integer('nomor_kelas');  // 1,2,3,4
            $table->string('nama_kelas');     // X RPL 1
            $table->string('wali_kelas')->nullable(); // Nama wali kelas
            $table->string('tahun_ajaran')->nullable();
            $table->timestamps();
        });

        Schema::table('classes', function (Blueprint $table) {
            // Tambahkan kolom baru jika belum ada
            if (!Schema::hasColumn('classes', 'kapasitas')) {
                $table->integer('kapasitas')->default(40)->after('tahun_ajaran');
            }
            if (!Schema::hasColumn('classes', 'ruangan')) {
                $table->string('ruangan')->nullable()->after('kapasitas');
            }
            if (!Schema::hasColumn('classes', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('ruangan');
            }
            if (!Schema::hasColumn('classes', 'status')) {
                $table->enum('status', ['aktif', 'tidak_aktif'])->default('aktif')->after('deskripsi');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
        
    }
};
