<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('type', ['masuk', 'keluar', 'penyesuaian_masuk', 'penyesuaian_keluar']);
            $table->integer('quantity');
            $table->date('date');
            $table->enum('status', ['pending', 'selesai', 'batal'])->default('selesai');
            $table->text('notes')->nullable();
            $table->timestamps();

            // Relasi ke tabel lain
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
