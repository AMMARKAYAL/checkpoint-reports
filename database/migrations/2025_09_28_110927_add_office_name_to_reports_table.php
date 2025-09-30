<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->string('office_name')->nullable()->after('prepared_title'); // 👈 جديد
        });
    }
    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn('office_name');
        });
    }
};