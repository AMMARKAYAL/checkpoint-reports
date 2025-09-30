<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
    'user_id','report_date','prepared_title',
    'import_total_records','import_exempt_records','import_smuggling_attempts','import_goods_types',
    'import_corrective_actions','import_refunded_fees','import_tariff_adjustment',
    'exported_vehicles_total','export_goods_types',
    'exported_vehicle_refrigerated','exported_vehicle_trucks','exported_vehicle_tankers','exported_vehicle_other',
    'transit_total_records','transit_goods_types','transit_destination','transit_notes',
    'registered_vehicles_total',
    'registered_vehicle_private','registered_vehicle_truck','registered_vehicle_bus','registered_vehicle_other',
    'fines_imposed','confiscated_items','cases_registered',
    'inspection_notes','lost_fees_records',
    'import_ship_records',
    'export_ship_records',
    'office_name',
    'notes'

];


    protected $casts = [
        'report_date' => 'date',
        'import_ship_records' => 'integer',
        'export_ship_records' => 'integer',

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}