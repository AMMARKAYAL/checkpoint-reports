<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            // عدد البيانات المنجزة في البواخر/السفن للاستيراد
            $table->unsignedInteger('import_ship_records')->default(0)
                  ->after('import_tariff_adjustment'); // عدل الـ after إذا لزم

            // عدد البيانات المصدَّرة عبر البواخر/السفن
            $table->unsignedInteger('export_ship_records')->default(0)
                  ->after('export_goods_types'); // عدل الـ after إذا لزم
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn(['import_ship_records', 'export_ship_records']);
        });
    }
};