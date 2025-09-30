<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
{
    $query = Report::with('user')->orderBy('report_date', 'desc');

    // ✅ المستخدم العادي يشوف تقاريره فقط
    if (auth()->user()->hasRole('user')) {
        $query->where('user_id', auth()->id());
    }

    // فلترة بالتاريخ (من → إلى)
    if ($request->filled('from')) {
        $query->whereDate('report_date', '>=', $request->from);
    }
    if ($request->filled('to')) {
        $query->whereDate('report_date', '<=', $request->to);
    }

    // ✅ فلترة باسم المستخدم (فقط للأدمن)
    if ($request->filled('user_id') && auth()->user()->hasRole('admin')) {
        $query->where('user_id', $request->user_id);
    }

    $reports = $query->paginate(10);

    // لعرض المستخدمين في قائمة منسدلة
    $users = [];
    if (auth()->user()->hasRole('admin')) {
        $users = \App\Models\User::pluck('name', 'id');
    }

    return view('reports.index', compact('reports', 'users'));
}


    public function create()
    {
        return view('reports.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'report_date'   => 'required|date',
            'prepared_title'=> 'nullable|string|max:255',
            'office_name'   => 'nullable|string|max:255', // 👈 جديد

            // الاستيراد
            'import_total_records'      => 'nullable|integer|min:0',
            'import_exempt_records'     => 'nullable|integer|min:0',
            'import_smuggling_attempts' => 'nullable|integer|min:0',
            'import_goods_types'        => 'nullable|string',
            'import_corrective_actions' => 'nullable|string',
            'import_refunded_fees'      => 'nullable|numeric|min:0',
            'import_tariff_adjustment'  => 'nullable|string',
            'import_ship_records'       => 'nullable|integer|min:0',

            // التصدير
            'exported_vehicles_total'      => 'nullable|integer|min:0',
            'export_goods_types'           => 'nullable|string',
            'exported_vehicle_refrigerated'=> 'nullable|integer|min:0',
            'exported_vehicle_trucks'      => 'nullable|integer|min:0',
            'exported_vehicle_tankers'     => 'nullable|integer|min:0',
            'exported_vehicle_other'       => 'nullable|integer|min:0',
            'export_ship_records'          => 'nullable|integer|min:0',

            // الترانزيت
            'transit_total_records' => 'nullable|integer|min:0',
            'transit_goods_types'   => 'nullable|string',
            'transit_destination'   => 'nullable|string',
            'transit_notes'         => 'nullable|string',

            // المركبات
            'registered_vehicles_total' => 'nullable|integer|min:0',
            'registered_vehicle_private'=> 'nullable|integer|min:0',
            'registered_vehicle_truck'  => 'nullable|integer|min:0',
            'registered_vehicle_bus'    => 'nullable|integer|min:0',
            'registered_vehicle_other'  => 'nullable|integer|min:0',

            // القضايا
            'confiscated_items' => 'nullable|string',
            'fines_imposed'     => 'nullable|numeric|min:0',
            'cases_registered'  => 'nullable|string',

            // الكشف والمعاينة
            'inspection_notes' => 'nullable|string',
            'lost_fees_records'=> 'nullable|string',

            // ملاحظات عامة
            'notes' => 'nullable|string',
        ]);

        $data['user_id'] = auth()->id();
        Report::create($data);

        return redirect()->route('reports.index')->with('success', 'تم إنشاء التقرير بنجاح');
    }

    public function show(Report $report)
    {
        return view('reports.show', compact('report'));
    }

    public function edit(Report $report)
    {
        return view('reports.edit', compact('report'));
    }

    public function update(Request $request, Report $report)
    {
        $data = $request->validate([
            'report_date'   => 'required|date',
            'prepared_title'=> 'nullable|string|max:255',
            'office_name'   => 'nullable|string|max:255',

            // الاستيراد
            'import_total_records'      => 'nullable|integer|min:0',
            'import_exempt_records'     => 'nullable|integer|min:0',
            'import_smuggling_attempts' => 'nullable|integer|min:0',
            'import_goods_types'        => 'nullable|string',
            'import_corrective_actions' => 'nullable|string',
            'import_refunded_fees'      => 'nullable|numeric|min:0',
            'import_tariff_adjustment'  => 'nullable|string',
            'import_ship_records'       => 'nullable|integer|min:0',

            // التصدير
            'exported_vehicles_total'      => 'nullable|integer|min:0',
            'export_goods_types'           => 'nullable|string',
            'exported_vehicle_refrigerated'=> 'nullable|integer|min:0',
            'exported_vehicle_trucks'      => 'nullable|integer|min:0',
            'exported_vehicle_tankers'     => 'nullable|integer|min:0',
            'exported_vehicle_other'       => 'nullable|integer|min:0',
            'export_ship_records'          => 'nullable|integer|min:0',

            // الترانزيت
            'transit_total_records' => 'nullable|integer|min:0',
            'transit_goods_types'   => 'nullable|string',
            'transit_destination'   => 'nullable|string',
            'transit_notes'         => 'nullable|string',

            // المركبات
            'registered_vehicles_total' => 'nullable|integer|min:0',
            'registered_vehicle_private'=> 'nullable|integer|min:0',
            'registered_vehicle_truck'  => 'nullable|integer|min:0',
            'registered_vehicle_bus'    => 'nullable|integer|min:0',
            'registered_vehicle_other'  => 'nullable|integer|min:0',

            // القضايا
            'confiscated_items' => 'nullable|string',
            'fines_imposed'     => 'nullable|numeric|min:0',
            'cases_registered'  => 'nullable|string',

            // الكشف والمعاينة
            'inspection_notes' => 'nullable|string',
            'lost_fees_records'=> 'nullable|string',

            // ملاحظات عامة
            'notes' => 'nullable|string',
        ]);

        $report->update($data);

        return redirect()->route('reports.index')->with('success', 'تم تحديث التقرير بنجاح');
    }

    public function destroy(Report $report)
    {
        // ✅ فقط الأدمن يقدر يحذف
        if (auth()->user()->hasRole('admin')) {
            $report->delete();
            return redirect()->route('reports.index')->with('success', 'تم حذف التقرير');
        }
        return redirect()->route('reports.index')->with('error', 'غير مسموح لك بالحذف');
    }

    public function exportPdf(Report $report)
    {
        $pdf = Pdf::loadView('reports.pdf_single', compact('report'));
        return $pdf->download('report_'.$report->id.'.pdf');
    }

    public function exportAllPdf(Request $request)
    {
        $query = Report::query();

        if ($request->filled('from')) {
            $query->whereDate('report_date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('report_date', '<=', $request->to);
        }

        $summary = [
            'import_total_records'      => $query->sum('import_total_records'),
            'import_exempt_records'     => $query->sum('import_exempt_records'),
            'import_smuggling_attempts' => $query->sum('import_smuggling_attempts'),
            'import_ship_records'       => $query->sum('import_ship_records'),
            'export_ship_records'       => $query->sum('export_ship_records'),
            'transit_total_records'     => $query->sum('transit_total_records'),
            'registered_vehicles_total' => $query->sum('registered_vehicles_total'),
            'exported_vehicles_total'   => $query->sum('exported_vehicles_total'),
            'fines_imposed'             => $query->sum('fines_imposed'),
        ];

        $pdf = Pdf::loadView('reports.pdf_summary', compact('summary'));
        return $pdf->download('summary.pdf');
    }

   public function printSummary(Request $request)
{
    $query = Report::query();

    // فلترة حسب التاريخ
    if ($request->filled('from')) {
        $query->whereDate('report_date', '>=', $request->from);
    }
    if ($request->filled('to')) {
        $query->whereDate('report_date', '<=', $request->to);
    }

    // ✅ فلترة حسب المستخدم
    if ($request->filled('user_id')) {
        $query->where('user_id', $request->user_id);
    }

    // حساب المجاميع
    $summary = [
        'import_total_records'      => $query->sum('import_total_records'),
        'import_exempt_records'     => $query->sum('import_exempt_records'),
        'import_smuggling_attempts' => $query->sum('import_smuggling_attempts'),
        'import_refunded_fees'      => $query->sum('import_refunded_fees'),
        'import_ship_records'       => $query->sum('import_ship_records'),
        'transit_total_records'     => $query->sum('transit_total_records'),
        'registered_vehicles_total' => $query->sum('registered_vehicles_total'),
        'exported_vehicles_total'   => $query->sum('exported_vehicles_total'),
        'export_ship_records'       => $query->sum('export_ship_records'),
        'fines_imposed'             => $query->sum('fines_imposed'),
    ];

    // لعرض قيم الفلترة نفسها إن وُجدت
    $dateRange = [
        'from' => $request->from,
        'to'   => $request->to,
        'user_id' => $request->user_id, // 👈 جديد
    ];

    // ✅ مجال تواريخ التقارير بعد الفلترة
    $datesQ = Report::query();
    if ($request->filled('from')) {
        $datesQ->whereDate('report_date', '>=', $request->from);
    }
    if ($request->filled('to')) {
        $datesQ->whereDate('report_date', '<=', $request->to);
    }
    if ($request->filled('user_id')) {
        $datesQ->where('user_id', $request->user_id);
    }

    $reportsDateRange = [
        'from' => $datesQ->min('report_date'),
        'to'   => $datesQ->max('report_date'),
    ];

    return view('reports.print-summary', compact('summary', 'dateRange', 'reportsDateRange'));
}

}