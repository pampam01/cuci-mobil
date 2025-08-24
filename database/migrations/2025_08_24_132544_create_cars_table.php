<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_cars_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->string('plate_number')->unique();
            $table->string('type'); // Contoh: 'Kecil', 'Sedang', 'Besar'
            $table->timestamps();
        });
    }
    // ...
};