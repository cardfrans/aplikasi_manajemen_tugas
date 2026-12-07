<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('kode_mk', 20);
            $table->string('mata_kuliah', 100);
            $table->string('judul_tugas', 150);
            $table->text('deskripsi')->nullable();
            $table->text('sub_tugas')->nullable();
            $table->dateTime('deadline');
            $table->string('prioritas', 10)->default('Sedang');
            $table->string('status', 30)->default('Belum Dikerjakan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
