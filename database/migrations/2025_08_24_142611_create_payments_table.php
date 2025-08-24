<?php   
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained();
            $table->string('status')->default('pending'); // pending, success, failed
            $table->decimal('amount', 10, 2);
            $table->string('transaction_id')->nullable(); // ID dari Midtrans
            $table->json('raw_response')->nullable(); // Untuk menyimpan semua data dari Midtrans
            $table->timestamps();
        });
    }
    // ...
};