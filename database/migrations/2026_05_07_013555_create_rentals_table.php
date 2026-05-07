<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration untuk membuat tabel.
     */
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            // 1. Primary Key (Auto Increment)
            $table->id();

            // 2. Kolom Data Utama
            $table->string('customer_name'); // Nama pelanggan (Varchar)
            $table->string('ps_name');       // Jenis PS (Varchar)
            $table->integer('hours');        // Durasi sewa (Integer)
            
            // 3. Kolom Tambahan (Opsional)
            // Menggunakan nullable agar boleh kosong
            $table->decimal('price', 10, 2)->nullable(); 
            
            // 4. Timestamps (INI YANG PENTING)
            // Ini otomatis akan membuat kolom 'created_at' dan 'updated_at' (dengan huruf 'd')
            $table->timestamps();
        });
    }

    /**
     * Batalkan migration (Rollback).
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};