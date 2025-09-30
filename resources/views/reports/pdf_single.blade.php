<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; direction: rtl; font-size: 12px; }
    table { width:100%; border-collapse: collapse; margin-bottom: 10px; }
    th, td { border:1px solid #333; padding:6px; text-align:center; }
    h2, h3 { text-align:center; margin: 5px 0; }
    .section { margin-top: 10px; }
</style>
</head>
<body>
    <h2>التقرير اليومي</h2>
    <p>التاريخ: {{ $report->report_date?->format('Y-m-d') }} | المستخدم: {{ $report->user->name }} @if($report->prepared_title) ({{ $report->prepared_title }}) @endif</p>

    <div class="section">
        <h3>الاستيراد</h3>
        <table>
            <tr>
                <th>عدد البيانات</th><th>المعفاة</th><th>محاولات التهريب</th><th>الرسوم المستردة</th><th>تعديل بند</th>
            </tr>
            <tr>
                <td>{{ $report->import_total_records }}</td>
                <td>{{ $report->import_exempt_records }}</td>
                <td>{{ $report->import_smuggling_attempts }}</td>
                <td>{{ number_format($report->import_refunded_fees,2) }}</td>
                <td>{{ $report->import_tariff_adjustment ?: '-' }}</td>
            </tr>
        </table>
        <p><strong>نوع البضائع:</strong> {{ $report->import_goods_types ?: '-' }}</p>
        <p><strong>الإجراءات التصحيحية:</strong> {{ $report->import_corrective_actions ?: '-' }}</p>
    </div>

    <div class="section">
        <h3>التصدير</h3>
        <table>
            <tr>
                <th>إجمالي مركبات مصدّرة</th><th>برادات</th><th>شاحنات</th><th>صهاريج</th><th>غيرها</th>
            </tr>
            <tr>
                <td>{{ $report->exported_vehicles_total }}</td>
                <td>{{ $report->exported_vehicle_refrigerated }}</td>
                <td>{{ $report->exported_vehicle_trucks }}</td>
                <td>{{ $report->exported_vehicle_tankers }}</td>
                <td>{{ $report->exported_vehicle_other }}</td>
            </tr>
        </table>
        <p><strong>نوع البضاعة المصدّرة:</strong> {{ $report->export_goods_types ?: '-' }}</p>
    </div>

    <div class="section">
        <h3>الترانزيت</h3>
        <table>
            <tr>
                <th>عدد البيانات</th><th>نوع البضائع</th><th>الوجهة</th><th>ملاحظات</th>
            </tr>
            <tr>
                <td>{{ $report->transit_total_records }}</td>
                <td>{{ $report->transit_goods_types ?: '-' }}</td>
                <td>{{ $report->transit_destination ?: '-' }}</td>
                <td>{{ $report->transit_notes ?: '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h3>المركبات المرسّمة</h3>
        <table>
            <tr>
                <th>الإجمالي</th><th>سياحية</th><th>شاحنات</th><th>باصات</th><th>غيرها</th>
            </tr>
            <tr>
                <td>{{ $report->registered_vehicles_total }}</td>
                <td>{{ $report->registered_vehicle_private }}</td>
                <td>{{ $report->registered_vehicle_truck }}</td>
                <td>{{ $report->registered_vehicle_bus }}</td>
                <td>{{ $report->registered_vehicle_other }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h3>القضايا الجمركية</h3>
        <table>
            <tr><th>المواد المصادرة</th><th>الغرامات المفروضة</th><th>القضايا المسجلة/المتابعة</th></tr>
            <tr>
                <td>{{ $report->confiscated_items ?: '-' }}</td>
                <td>{{ number_format($report->fines_imposed,2) }}</td>
                <td>{{ $report->cases_registered ?: '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h3>الكشف والمعاينة</h3>
        <p><strong>ملاحظات الكشف:</strong> {{ $report->inspection_notes ?: '-' }}</p>
        <p><strong>ضياع الرسوم:</strong><br>{{ $report->lost_fees_records ?: '-' }}</p>
    </div>

    @if($report->notes)
    <div class="section">
        <h3>ملاحظات إضافية</h3>
        <p>{{ $report->notes }}</p>
    </div>
    @endif
</body>
</html>
