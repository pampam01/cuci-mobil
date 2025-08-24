<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Menghubungkan pesanan ini dengan mobil yang spesifik
            $table->foreignId('car_id')->constrained()->onDelete('cascade');
            
            $table->integer('queue_number')->nullable();
            $table->string('status')->default('PENDING_PAYMENT'); // Status awal saat pesanan dibuat
            
            // Kolom waktu untuk melacak setiap tahapan
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('wash_started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            
            $table->timestamps();
        });
    }
    // ...
};