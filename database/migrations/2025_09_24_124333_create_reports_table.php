<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('report_date');
            $table->string('prepared_title')->nullable(); // صفة معد التقرير

            // الاستيراد
            $table->integer('import_total_records')->default(0);
            $table->integer('import_exempt_records')->default(0);
            $table->integer('import_smuggling_attempts')->default(0);
            $table->text('import_goods_types')->nullable();
            $table->integer('import_ship_records')->default(0);

            // التصدير (ملخّص بسيط)
            $table->integer('exported_vehicles_total')->default(0);
            $table->text('export_goods_types')->nullable();
            $table->integer('export_ship_records')->default(0);

            // الترانزيت
            $table->integer('transit_total_records')->default(0);
            $table->text('transit_goods_types')->nullable();

            // المركبات المرسّمة
            $table->integer('registered_vehicles_total')->default(0);

            // القضايا / الغرامات
            $table->decimal('fines_imposed', 15, 2)->default(0);
            $table->text('confiscated_items')->nullable();

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reports');
    }
};