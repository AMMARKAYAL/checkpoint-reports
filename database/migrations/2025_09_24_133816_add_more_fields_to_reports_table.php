<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('reports', function (Blueprint $table) {
        // استيراد
        $table->string('import_corrective_actions')->nullable();
        $table->decimal('import_refunded_fees', 15, 2)->default(0);
        $table->string('import_tariff_adjustment')->nullable();

        // تصدير - تفاصيل المركبات
        $table->integer('exported_vehicle_refrigerated')->default(0);
        $table->integer('exported_vehicle_trucks')->default(0);
        $table->integer('exported_vehicle_tankers')->default(0);
        $table->integer('exported_vehicle_other')->default(0);

        // الترانزيت
        $table->string('transit_destination')->nullable();
        $table->text('transit_notes')->nullable();

        // المركبات - تفاصيل الأنواع
        $table->integer('registered_vehicle_private')->default(0);
        $table->integer('registered_vehicle_truck')->default(0);
        $table->integer('registered_vehicle_bus')->default(0);
        $table->integer('registered_vehicle_other')->default(0);

        // القضايا
        $table->string('cases_registered')->nullable();

        // الكشف والمعاينة
        $table->text('inspection_notes')->nullable();
        $table->text('lost_fees_records')->nullable();
    });
}

public function down()
{
    Schema::table('reports', function (Blueprint $table) {
        $table->dropColumn([
            'import_corrective_actions','import_refunded_fees','import_tariff_adjustment',
            'exported_vehicle_refrigerated','exported_vehicle_trucks','exported_vehicle_tankers','exported_vehicle_other',
            'transit_destination','transit_notes',
            'registered_vehicle_private','registered_vehicle_truck','registered_vehicle_bus','registered_vehicle_other',
            'cases_registered','inspection_notes','lost_fees_records'
        ]);
    });
}

};