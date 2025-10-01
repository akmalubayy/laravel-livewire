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
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->unsigned();
            $table->foreignId('client_id')->references('id')->on('clients')->unsigned();
            $table->string('title');
            $table->dateTime('application_date');
            $table->dateTime('date_issued');
            $table->foreignId('product_id')->references('id')->on('products')->unsigned();
            $table->dateTime('expired_date');
            $table->enum('status', ['Active','Expired','Process','Pending'])->default('Pending');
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
