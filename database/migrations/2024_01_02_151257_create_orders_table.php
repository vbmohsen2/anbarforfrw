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
        Schema::create('orders', function (Blueprint $table) {
            $table->id()->from(1000);
            $table->foreignId('user_id')->constrained();
            $table->integer('asker');
            $table->string('delivery');
            $table->biginteger('request_id')->nullable();
            $table->boolean('is_moaven')->default(false);
            $table->boolean('is_zihesab')->default(false);
            $table->integer('moaven_id')->nullable();
            $table->integer('zihesab_id')->nullable();
            $table->boolean('iszihesab_checked')->default(false);
            $table->boolean('ismoaven_checked')->default(false);
            $table->boolean('is_archived')->default(false);
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
