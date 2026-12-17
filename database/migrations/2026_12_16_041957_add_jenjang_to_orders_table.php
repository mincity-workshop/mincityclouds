<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('jenjang', 10)->nullable()->after('npsn');
        });

        DB::table('orders')->where('item_code', 'rdm-ra')->update(['jenjang' => 'RA']);

        // Best-effort backfill from subdomain/name hints for existing records.
        $orders = DB::table('orders')->whereNull('jenjang')->get();
        foreach ($orders as $order) {
            $haystack = strtolower(($order->subdomain ?? '').' '.($order->customer_name ?? '').' '.($order->item_name ?? ''));
            $jenjang = null;
            if (str_contains($haystack, 'mas ') || str_contains($haystack, 'mas-') || preg_match('/\bmas\b/', $haystack) === 1) {
                $jenjang = 'MA';
            } elseif (preg_match('/\bmts\b/', $haystack) === 1) {
                $jenjang = 'MTs';
            } elseif (preg_match('/\bmi\b/', $haystack) === 1 || preg_match('/\bmin\b/', $haystack) === 1 || preg_match('/\bmis\b/', $haystack) === 1) {
                $jenjang = 'MI';
            } elseif (preg_match('/\bra\b/', $haystack) === 1) {
                $jenjang = 'RA';
            }
            if ($jenjang) {
                DB::table('orders')->where('id', $order->id)->update(['jenjang' => $jenjang]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('jenjang');
        });
    }
};
