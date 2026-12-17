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
            $table->string('invoice_id')->unique();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('item_code');
            $table->string('item_name');
            $table->unsignedInteger('price');
            $table->string('status')->default('pending'); // pending, processing, active
            $table->string('payment_url')->nullable();
            $table->string('service_url')->nullable();
            $table->string('subdomain')->nullable();
            $table->string('nsm')->nullable();
            $table->string('npsn')->nullable();
            $table->text('rdm_token')->nullable(); // encrypted cast
            $table->timestamps();

            $table->index('customer_email');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
