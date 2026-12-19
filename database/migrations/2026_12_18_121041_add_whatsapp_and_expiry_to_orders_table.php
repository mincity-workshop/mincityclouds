<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('customer_whatsapp', 30)->nullable()->after('customer_email');
            $table->date('expires_at')->nullable()->after('status');
            $table->timestamp('wa_reminder_sent_at')->nullable()->after('expires_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['customer_whatsapp', 'expires_at', 'wa_reminder_sent_at']);
        });
    }
};
