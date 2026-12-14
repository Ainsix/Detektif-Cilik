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
        Schema::create('case_progress', function (Blueprint $table) {
            $table->id();
            // Pemilik progres. cascade = kalau user dihapus, progresnya ikut terhapus
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Nomor kasus yang sudah dipecahkan, misalnya '01'
            $table->string('case_no', 10);
            $table->timestamps();
            // Satu user tidak bisa mencatat kasus yang sama dua kali
            $table->unique(['user_id', 'case_no']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_progress');
    }
};
