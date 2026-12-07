<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('proyek', function (Blueprint $table) {
            $table->id();
            $table->string('nama_proyek');
            $table->string('lokasi');
            $table->decimal('nilai_kontrak', 15, 2);
            $table->date('tanggal_mulai');
            $table->date('tanggal_estimasi_selesai');
            $table->enum('status', ['Baru', 'Berjalan', 'Selesai'])->default('Baru');
            $table->integer('progress')->default(0);
            $table->foreignId('pic_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('proyek');
    }
};