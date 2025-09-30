<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; direction: rtl; font-size: 12px; }
    table { width:100%; border-collapse: collapse; margin-top:10px; }
    th, td { border:1px solid #333; padding:6px; text-align:center; }
    h2 { text-align:center; margin: 5px 0; }
</style>
</head>
<body>
    <h2>التقرير الإجمالي لجميع التقارير</h2>

    <table>
        <thead>
            <tr><th>العنصر</th><th>المجموع</th></tr>
        </thead>
        <tbody>
            <tr><td>إجمالي بيانات الاستيراد</td><td>{{ $summary['import_total_records'] }}</td></tr>
            <tr><td>عدد البيانات المعفاة</td><td>{{ $summary['import_exempt_records'] }}</td></tr>
            <tr><td>محاولات التهريب المكتشفة</td><td>{{ $summary['import_smuggling_attempts'] }}</td></tr>
            <tr><td>إجمالي بيانات الترانزيت</td><td>{{ $summary['transit_total_records'] }}</td></tr>
            <tr><td>إجمالي المركبات المرسومة</td><td>{{ $summary['registered_vehicles_total'] }}</td></tr>
            <tr><td>إجمالي المركبات المصدّرة</td><td>{{ $summary['exported_vehicles_total'] }}</td></tr>
            <tr><td>مجموع الغرامات</td><td>{{ number_format($summary['fines_imposed'],2) }}</td></tr>
        </tbody>
    </table>
</body>
</html>
