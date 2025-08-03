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
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();

            $table->boolean('is_moaven')->default(false);
            $table->boolean('is_zihesab')->default(false);
            $table->integer('moaven_id');
            $table->integer('zihesab_id');
            $table->boolean('iszihesab_checked')->default(false);
            $table->boolean('ismoaven_checked')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
