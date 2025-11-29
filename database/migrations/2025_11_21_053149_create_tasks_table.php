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
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();
        // Agar tugas terhubung ke user yang login
        $table->foreignId('user_id')->constrained()->onDelete('cascade');

        $table->string('course');       // Mata Kuliah
        $table->string('title');        // Judul Tugas
        $table->text('description')->nullable(); // Deskripsi (boleh kosong)
        $table->dateTime('deadline');   // Tenggat waktu
        $table->string('category');     // Kategori (Academic, Project, dll)
        $table->boolean('completed')->default(false); // Status selesai
        $table->dateTime('completed_at')->nullable(); // Waktu selesai
        $table->timestamps();           // Tanggal dibuat & diupdate
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
