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
        Schema::create('order_havales', function (Blueprint $table) {
            $table->id()->from(1000);
            $table->foreignId('orders_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kala_id')->constrained();
            $table->float('numbers', 10, 2)->unsigned();
            $table->string('description')->nullable();
            $table->float('price',12)->unsigned();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_havales');
    }
};
