<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <title>التقرير اليومي</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <style>
    /* --------- صفحة A4 بدون هوامش المتصفح ---------- */
    @page { size: 210mm 297mm; margin: 0; }
    html, body { height: 100%; }
    body{
      margin:0;
      background:#eee; /* للعرض فقط */
      /* افتراضي: كالِبري لباقي النصوص */
      font-family: Calibri, "Segoe UI", Tahoma, Arial, sans-serif;
      direction:rtl; text-align:right;
      -webkit-print-color-adjust: exact; print-color-adjust: exact;
    }

    /* كل ورقة A4 */
    .sheet{
      width:210mm;
      min-height:297mm;
      background:#fff;
      margin:0 auto 10px;
      box-shadow: 0 0 2mm rgba(0,0,0,.15);
      position:relative;
    }

    /* الإطار الداخلي */
    .frame{
      margin:6mm;
      border:3px double #000;
      padding:6mm;
      box-sizing:border-box;
      display:flex;
      flex-direction:column;
      gap:4mm;
    }

    /* الترويسة */
    .header-grid{
      display:grid;
      grid-template-columns: 1fr 26mm 1fr;
      align-items:center; gap:2mm;
    }
    /* الترويسة بخط Simplified Arabic */
    .header-right{
      text-align:right; line-height:1.25; font-size:16px;
      font-family: "Simplified Arabic", Arial, Tahoma, sans-serif; font-weight:700;
    }
    .header-left{
      text-align:left; direction:ltr; line-height:1.25; font-size:16px;
      font-family: "Simplified Arabic", Arial, Tahoma, sans-serif; font-weight:700;
    }
    .header-logo img{ max-height:18mm; display:block; margin:0 auto; }
    .header-line{ border-bottom:2px solid #000; margin-top:2mm; }

    .office-dots{
      display:inline-block; min-width:35mm;
      border-bottom:1px dotted #000; line-height:1;
      padding:0 2mm;
    }

    /* العنوان بخط Simplified Arabic */
    .title{
      text-align:center; font-weight:700; margin:0; font-size:14px;
      font-family: "Simplified Arabic", Arial, Tahoma, sans-serif;
    }

    /* الجداول: بخط Calibri */
    table{ width:100%; border-collapse:collapse; table-layout:fixed; }
    th,td{
      border:1px solid #000 !important;
      padding:2.2mm 2mm;
      font-size:12px; line-height:1.25;
      text-align:center; vertical-align:middle;
      word-break: break-word; overflow-wrap:anywhere; white-space: normal;
      font-family: Calibri, "Segoe UI", Tahoma, Arial, sans-serif; /* ← هنا Calibri */
    }
    .section-name{ width:28mm; font-weight:700; background:#f2f2f2; white-space:nowrap; }
    .mb-sec{ margin-top:2mm; }

    /* خلية نص متعدد الأسطر */
    .lost-fees-cell{ white-space:pre-line; line-height:1.35; text-align:right; font-size:12px; }

    /* أزرار الطباعة */
    .print-actions{ display:flex; justify-content:flex-start; gap:6px; }
    @media print{
      body{ background:#fff; }
      .sheet{ box-shadow:none; margin:0; }
      .print-actions{ display:none !important; }
    }

    /* منع كسر الصفوف */
    .keep-together{ page-break-inside: avoid; break-inside: avoid; }
    tr, th, td{ page-break-inside: avoid; break-inside: avoid; }
  </style>
</head>
<body>

  <!-- زر الطباعة -->
  <div class="print-actions" style="max-width:210mm; margin:6mm auto 6px;">
    <button class="btn btn-success" onclick="window.print()">
      <i class="bi bi-printer"></i> طباعة
    </button>
  </div>

  <!-- ورقة A4 -->
  <div class="sheet">
    <div class="frame">

      <!-- الترويسة -->
      <div>
        <div class="header-grid">
          <div class="header-right">
            <div>الجمهورية العربية السورية</div>
            <div>الهيئة العامة للمنافذ البرية والبحرية</div>
           <div>
            <span class="office-dots">
                {{ $report->office_name ?: '..........' }}
            </span>
            </div>

          </div>
          <div class="header-logo">
            <img src="{{ asset('photo.png') }}" alt="Logo">
          </div>
          <div class="header-left">
            <div>Syrian Arab Republic</div>
            <div>General Authority for Land and Sea Ports</div>
            <div>Customs Authority</div>
          </div>
        </div>
        <div class="header-line"></div>
      </div>

      <!-- العنوان -->
      <h5 class="title">( التقرير اليومي )</h5>

      <!-- الاستيراد -->
      <!-- الاستيراد -->
<section class="keep-together">
  <table class="mb-sec">
    <colgroup>
      <col class="section-name">
      <col style="width:14%"> <!-- عدد البيانات الجمركية المنجزة -->
      <col style="width:14%"> <!-- عدد البيانات في البواخر والسفن -->
      <col style="width:14%"> <!-- عدد البيانات المعفاة -->
      <col style="width:14%"> <!-- محاولات التهريب -->
      <col style="width:14%"> <!-- الإجراءات التصحيحية -->
      <col style="width:14%"> <!-- تعديل بند فرق رسوم -->
      <col style="width:16%"> <!-- قيمة الرسوم المستردة -->
    </colgroup>
    <tr>
      <th rowspan="2" class="section-name">الاستيراد</th>
      <th>عدد البيانات الجمركية المنجزة</th>
      <th>عدد البيانات المنجزة في البواخر والسفن</th>
      <th>عدد البيانات المعفاة</th>
      <th>محاولات التهريب المكتشفة</th>
      <th>الإجراءات التصحيحية</th>
      <th>تعديل بند فرق رسوم</th>
      <th>قيمة الرسوم المستردة</th>
    </tr>
    <tr>
      <td>{{ $report->import_total_records ?? 0 }}</td>
      <td>{{ $report->import_ship_records ?? 0 }}</td>
      <td>{{ $report->import_exempt_records ?? 0 }}</td>
      <td>{{ $report->import_smuggling_attempts ?? 0 }}</td>
      <td>{{ $report->import_corrective_actions ?: '—' }}</td>
      <td>{{ $report->import_tariff_adjustment ?: '—' }}</td>
      <td>{{ isset($report->import_refunded_fees) ? number_format($report->import_refunded_fees) : 0 }}</td>
    </tr>
    <tr>
      <th class="section-name">نوع البضائع المستوردة</th>
      <td colspan="7">{{ $report->import_goods_types ?: '—' }}</td>
    </tr>
  </table>
</section>


      <!-- التصدير -->
      <section class="keep-together">
        <table class="mb-sec">
          <colgroup>
            <col class="section-name">
            <col style="width:18%"><col style="width:18%">
            <col style="width:12%"><col style="width:12%">
            <col style="width:12%"><col style="width:12%">
          </colgroup>
          <tr>
            <th rowspan="2" class="section-name">التصدير</th>
            <th>عدد البيانات الجمركية المصدّرة</th>
            <th>عدد البيانات المصدَّرة (بواخر/سفن)</th>
            <th>برادات</th><th>شاحنات</th><th>صهاريج</th><th>غيرها</th>
          </tr>
          <tr>
            <td>{{ $report->exported_vehicles_total ?? 0 }}</td>
            <td>{{ $report->export_ship_records ?? 0 }}</td>
            <td>{{ $report->exported_vehicle_refrigerated ?? 0 }}</td>
            <td>{{ $report->exported_vehicle_trucks ?? 0 }}</td>
            <td>{{ $report->exported_vehicle_tankers ?? 0 }}</td>
            <td>{{ $report->exported_vehicle_other ?? 0 }}</td>
          </tr>
          <tr>
            <th class="section-name">نوع البضاعة المصدّرة</th>
            <td colspan="6">{{ $report->export_goods_types ?: '—' }}</td>
          </tr>
        </table>
      </section>

      <!-- الترانزيت -->
      <section class="keep-together">
        <table class="mb-sec">
          <colgroup><col class="section-name"><col><col><col></colgroup>
          <tr>
            <th rowspan="2" class="section-name">الترانزيت</th>
            <th>عدد البيانات الجمركية المنجزة</th>
            <th>نوع البضائع المارة بالترانزيت</th>
            <th>الوجهة النهائية</th>
          </tr>
          <tr>
            <td>{{ $report->transit_total_records ?? 0 }}</td>
            <td>{{ $report->transit_goods_types ?: '' }}</td>
            <td>{{ $report->transit_destination ?: '' }}</td>
          </tr>
          <tr><th class="section-name">ملاحظات</th><td colspan="3">{{ $report->transit_notes ?: '' }}</td></tr>
        </table>
      </section>

      <!-- المركبات -->
      <section class="keep-together">
        <table class="mb-sec">
          <colgroup><col class="section-name"><col><col><col><col></colgroup>
          <tr>
            <th rowspan="2" class="section-name">المركبات</th>
            <th>عدد المركبات التي تم ترسيمها</th>
            <th>سياحية</th><th>شاحنة</th><th>باص</th><th>غيرها</th>
          </tr>
          <tr>
            <td>{{ $report->registered_vehicles_total ?? 0 }}</td>
            <td>{{ $report->registered_vehicle_private ?? 0 }}</td>
            <td>{{ $report->registered_vehicle_truck ?? 0 }}</td>
            <td>{{ $report->registered_vehicle_bus ?? 0 }}</td>
            <td>{{ $report->registered_vehicle_other ?? 0 }}</td>
          </tr>
        </table>
      </section>

      <!-- القضايا الجمركية -->
      <section class="keep-together">
        <table class="mb-sec">
          <colgroup><col class="section-name"><col><col><col></colgroup>
          <tr>
            <th rowspan="2" class="section-name">القضايا الجمركية</th>
            <th>المواد المصادرة</th><th>الغرامات المفروضة</th><th>القضايا المسجلة/المتابعة</th>
          </tr>
          <tr>
            <td>{{ $report->confiscated_items ?: '' }}</td>
            <td>{{ isset($report->fines_imposed) ? number_format($report->fines_imposed) : 0 }}</td>
            <td>{{ $report->cases_registered ?: '' }}</td>
          </tr>
        </table>
      </section>

      <!-- الكشف والمعاينة -->
      <section class="keep-together">
        <table class="mb-sec">
          <colgroup><col class="section-name"><col></colgroup>
          <tr>
            <th class="section-name" rowspan="2">الكشف والمعاينة</th>
            <th>أرقام البيانات التي ظهر فيها ضياع رسوم + نوع البيان</th>
          </tr>
          <tr>
            <td class="lost-fees-cell">
              {!! trim($report->lost_fees_records ?? '') !== '' ? nl2br(e($report->lost_fees_records)) : '—' !!}
            </td>
          </tr>
        </table>
      </section>

      <!-- التوقيع والتاريخ -->
      <div style="border-top:1px dashed #777; padding-top:3mm;">
        <div style="display:grid; grid-template-columns:1.2fr 1fr 1fr; gap:4mm; font-size:12px;">
          <div>اسم معد التقرير: <strong>{{ $report->user?->name ?? '_____________________' }}</strong></div>
          <div>الصفة: <strong>{{ $report->prepared_title ?: '_____________________' }}</strong></div>
          <div>التوقيع: _____________________</div>
        </div>
        <div style="margin-top:3mm;">
          التاريخ :
          <strong>{{ $report->report_date?->format('Y') }}</strong> /
          <strong>{{ $report->report_date?->format('m') }}</strong> /
          <strong>{{ $report->report_date?->format('d') }}</strong> م
        </div>
      </div>

    </div>
  </div>

</body>
</html>
