<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>التقرير الإجمالي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
       /* صفحة A4 مع إطار مزدوج */
        @page { size: A4; margin: 10mm; }
        body {
            font-family: "Calibri", sans-serif; /* النص الأساسي */
            direction: rtl;
            text-align: right;
            background: #fff;
        }
        .a4-page {
            width: 100%;
            min-height: 277mm; /* أقل من 297mm بسبب الهوامش */
            border: 4px double #000;
            padding: 6mm 6mm 6mm;
            box-sizing: border-box;
        }

        /* ترويسة ثلاثية الأعمدة */
        .header-grid {
            display: grid;
            grid-template-columns: 1fr 120px 1fr;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }
        .header-right,
        .header-left,
        .report-title {
            font-family: "Simplified Arabic", sans-serif; /* الترويسة */
        }
        .header-right { text-align: right; line-height: 1.4;font-size: 18px;font-weight: 600; }
        .header-left  { text-align: left; direction: ltr; line-height: 1.4;font-size: 16px;font-weight: 600; }
        .header-logo img { max-height: 70px; display: block; margin: 0 auto; }

        /* خط فاصل خفيف تحت الترويسة */
        .header-line { border-bottom: 2px solid #000; width: 85%; margin: 6px auto 10px; }

        /* العنوانين في الوسط */
        .report-title { text-align: center; margin: 10px 0 14px; }
        .report-title h4 { margin: 0 0 6px; font-weight: 700; }
        .report-title div { font-size: 15px; }

        /* الجداول */
        .section-table,
        .mini-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            table-layout: fixed;
        }
        .section-table th, .section-table td,
        .mini-table th, .mini-table td {
            border: 1px solid #000;
            text-align: center;
            vertical-align: middle;
            padding: 6px;
            font-size: 15px;
            font-family: "Calibri", sans-serif; /* الجداول */
        }
        .section-name {
            width: 115px;
            font-weight: 700;
            background: #f2f2f2;
        }
        .col-desc   { width: auto; }
        .col-value  { width: 160px; }

        /* تذييل التاريخ */
        .footer {
            margin-top: 16px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .footer .dashed { border-top: 1px dashed #777; margin-top: 12px; }
        .muted { color: #666; font-size: 12px; font-family: "Calibri", sans-serif; }

        /* زر الطباعة (يختفي عند الطباعة) */
        .print-actions { margin: 8px 0 12px; text-align: start; }
        @media print {
            .print-actions { display: none !important; }
            body { margin: 0; -webkit-print-color-adjust: exact; }
        }

    </style>
</head>
<body>

<div class="print-actions">
    <button onclick="window.print()" class="btn btn-success">🖨️ طباعة</button>
</div>

<div class="a4-page">

    <!-- ترويسة -->
    <div class="header-grid">
        <div class="header-right">
            <div>الجمهورية العربية السورية</div>
            <div>الهيئة العامة للمنافذ البرية والبحرية</div>
        </div>
        <div class="header-logo text-center">
            <img src="{{ asset('photo.png') }}" alt="Logo">
        </div>
        <div class="header-left">
            <div>Syrian Arab Republic</div>
            <div>General Authority for Land and Sea Ports</div>
            <div>Customs Authority</div>
        </div>
    </div>
    <div class="header-line"></div>

    <!-- العنوان -->
    <div class="report-title">
        <h4>التقرير اليومي للعمل الجمركي</h4>
        <div>في الهيئة العامة للمنافذ البرية والبحرية</div>
    </div>

    <!-- الاستيراد -->
    <table class="section-table">
        <colgroup>
            <col class="section-name">
            <col class="col-desc">
            <col class="col-value">
        </colgroup>
        <tr>
            <!-- 👇 زِدنا الـ rowspan إلى 6 لأننا أضفنا سطر “قيمة الرسوم المستردة” داخل الجدول -->
            <th rowspan="6" class="section-name">الاستيراد</th>
            <th>الوصف</th>
            <th>العدد/القيمة</th>
        </tr>
        <tr>
            <td>عدد البيانات الجمركية المنجزة</td>
            <td>{{ $summary['import_total_records'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>عدد البيانات المنجزة في البواخر والسفن</td>
            <td>{{ $summary['import_ship_records'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>عدد البيانات المعفاة</td>
            <td>{{ $summary['import_exempt_records'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>محاولات التهريب المكتشفة</td>
            <td>{{ $summary['import_smuggling_attempts'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>قيمة الرسوم المستردة</td>
            <td>{{ isset($summary['import_refunded_fees']) ? number_format($summary['import_refunded_fees']) : '-' }}</td>
        </tr>
    </table>

    <!-- التصدير -->
    <table class="section-table">
        <colgroup>
            <col class="section-name">
            <col class="col-desc">
            <col class="col-value">
        </colgroup>
        <tr>
            <th rowspan="3" class="section-name">التصدير</th>
            <th>الوصف</th>
            <th>العدد/القيمة</th>
        </tr>
        <tr>
            <td>عدد البيانات المنجزة</td>
            <td>{{ $summary['exported_vehicles_total'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>عدد البيانات المنجزة عبر البواخر والسفن</td>
            <td>{{ $summary['export_ship_records'] ?? '-' }}</td>
        </tr>
    </table>

    <!-- الترانزيت -->
    <table class="mini-table">
        <tr>
            <th style="width:115px;background:#f2f2f2">الترانزيت</th>
            <th>الوصف</th>
            <th style="width:160px">العدد</th>
        </tr>
        <tr>
            <td></td>
            <td>عدد البيانات الجمركية المنجزة</td>
            <td>{{ $summary['transit_total_records'] ?? '-' }}</td>
        </tr>
    </table>


    <!-- المركبات -->
    <table class="section-table">
        <colgroup>
            <col class="section-name">
            <col class="col-desc">
            <col class="col-value">
        </colgroup>
        <tr>
            <th rowspan="2" class="section-name">المركبات</th>
            <th>الوصف</th>
            <th>العدد/القيمة</th>
        </tr>
        <tr>
            <td>عدد المركبات التي تم ترسيمها</td>
            <td>{{ $summary['registered_vehicles_total'] ?? '-' }}</td>
        </tr>
    </table>

    <!-- القضايا الجمركية -->
    <table class="section-table">
        <colgroup>
            <col class="section-name">
            <col class="col-desc">
            <col class="col-value">
        </colgroup>
        <tr>
            <th rowspan="2" class="section-name">القضايا الجمركية</th>
            <th>الوصف</th>
            <th>العدد/القيمة</th>
        </tr>
        <tr>
            <td>الغرامات المفروضة</td>
            <td>{{ isset($summary['fines_imposed']) ? number_format($summary['fines_imposed']) : '-' }}</td>
        </tr>
    </table>

    <!-- الكشف والمعاينة -->
    {{-- <table class="section-table">
        <colgroup>
            <col class="section-name">
            <col class="col-desc">
            <col class="col-value">
        </colgroup>
        <tr>
            <th rowspan="2" class="section-name">الكشف والمعاينة</th>
            <th>الوصف</th>
            <th>العدد/القيمة</th>
        </tr>
        <tr>
            <td>عدد البيانات التي ظهر فيها ضياع رسوم</td>
            <td>-</td>
        </tr>
    </table> --}}

    <!-- التاريخ أسفل الصفحة -->
    <div class="footer">
    @php
        $rf = $reportsDateRange['from'] ?? null;
        $rt = $reportsDateRange['to'] ?? null;
    @endphp

    <div class="muted">
        @if($rf && $rt && $rf !== $rt)
            بتاريخ التقارير: من <strong>{{ $rf }}</strong> إلى <strong>{{ $rt }}</strong>
        @elseif($rf)
            بتاريخ التقارير: <strong>{{ $rf }}</strong>
        @else
            بتاريخ التقارير: <strong>-</strong>
        @endif
    </div>

    <div class="dashed w-50"></div>
</div>



</body>
</html>
