<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold fs-3 text-primary">
            <i class="bi bi-file-earmark-plus me-2"></i> إنشاء تقرير يومي كامل
        </h2>
    </x-slot>

    <div class="container my-4">
        <form method="POST" action="{{ route('reports.store') }}">
            @csrf

            <!-- التاريخ والصفة -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">تاريخ التقرير</label>
                        <input type="date" name="report_date" class="form-control"
                            value="{{ old('report_date', now()->toDateString()) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">اسم معد التقرير / الصفة</label>
                        <input type="text" name="prepared_title" class="form-control"
                            value="{{ old('prepared_title') }}" placeholder="أمين الجمارك، ...">
                    </div>

                    <!-- NEW: اسم الأمانة -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">اسم الأمانة</label>
                        <input type="text" name="office_name" class="form-control"
                               value="{{ old('office_name') }}" placeholder="مثال: أمانة جمارك اللاذقية">
                    </div>
                    <!-- /NEW -->
                </div>
            </div>

            <!-- الاستيراد -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light fw-bold text-primary">
                    <i class="bi bi-box-arrow-in-down me-1"></i> الاستيراد
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-4">
                        <label class="form-label">عدد البيانات الجمركية المنجزة</label>
                        <input type="number" name="import_total_records" class="form-control"
                            value="{{ old('import_total_records',0) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">عدد البيانات المنجزة (بواخر/سفن)</label>
                        <input type="number" name="import_ship_records" class="form-control"
                            value="{{ old('import_ship_records',0) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">عدد بيانات المعفاة</label>
                        <input type="number" name="import_exempt_records" class="form-control"
                            value="{{ old('import_exempt_records',0) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">محاولات التهريب المكتشفة</label>
                        <input type="number" name="import_smuggling_attempts" class="form-control"
                            value="{{ old('import_smuggling_attempts',0) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">نوع البضائع المستوردة</label>
                        <textarea name="import_goods_types" class="form-control" rows="2">{{ old('import_goods_types') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">الإجراءات التصحيحية</label>
                        <input type="text" name="import_corrective_actions" class="form-control"
                            value="{{ old('import_corrective_actions') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">قيمة الرسوم المستردة</label>
                        <input type="number" step="0.01" name="import_refunded_fees" class="form-control"
                            value="{{ old('import_refunded_fees',0) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">تعديل بند فرق رسوم</label>
                        <input type="text" name="import_tariff_adjustment" class="form-control"
                            value="{{ old('import_tariff_adjustment') }}">
                    </div>
                </div>
            </div>

            <!-- التصدير -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light fw-bold text-primary">
                    <i class="bi bi-box-arrow-up me-1"></i> التصدير
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label">عدد السيارات المصدَّرة (إجمالي)</label>
                        <input type="number" name="exported_vehicles_total" class="form-control"
                            value="{{ old('exported_vehicles_total',0) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">نوع البضاعة المصدّرة</label>
                        <input type="text" name="export_goods_types" class="form-control"
                            value="{{ old('export_goods_types') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">عدد البيانات المصدَّرة عبر البواخر/السفن</label>
                        <input type="number" name="export_ship_records" class="form-control"
                            value="{{ old('export_ship_records',0) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">برادات</label>
                        <input type="number" name="exported_vehicle_refrigerated" class="form-control"
                            value="{{ old('exported_vehicle_refrigerated',0) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">شاحنات</label>
                        <input type="number" name="exported_vehicle_trucks" class="form-control"
                            value="{{ old('exported_vehicle_trucks',0) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">صهاريج</label>
                        <input type="number" name="exported_vehicle_tankers" class="form-control"
                            value="{{ old('exported_vehicle_tankers',0) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">غيرها</label>
                        <input type="number" name="exported_vehicle_other" class="form-control"
                            value="{{ old('exported_vehicle_other',0) }}">
                    </div>
                </div>
            </div>

            <!-- الترانزيت -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light fw-bold text-primary">
                    <i class="bi bi-truck me-1"></i> الترانزيت
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label">عدد البيانات الجمركية المنجزة</label>
                        <input type="number" name="transit_total_records" class="form-control"
                            value="{{ old('transit_total_records',0) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">نوع البضائع المارة بالترانزيت</label>
                        <input type="text" name="transit_goods_types" class="form-control"
                            value="{{ old('transit_goods_types') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">الوجهة النهائية</label>
                        <input type="text" name="transit_destination" class="form-control"
                            value="{{ old('transit_destination') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">ملاحظات</label>
                        <input type="text" name="transit_notes" class="form-control"
                            value="{{ old('transit_notes') }}">
                    </div>
                </div>
            </div>

            <!-- المركبات -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light fw-bold text-primary">
                    <i class="bi bi-car-front me-1"></i> المركبات
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-2">
                        <label class="form-label">إجمالي المركبات</label>
                        <input type="number" name="registered_vehicles_total" class="form-control"
                            value="{{ old('registered_vehicles_total',0) }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">سياحية</label>
                        <input type="number" name="registered_vehicle_private" class="form-control"
                            value="{{ old('registered_vehicle_private',0) }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">شاحنات</label>
                        <input type="number" name="registered_vehicle_truck" class="form-control"
                            value="{{ old('registered_vehicle_truck',0) }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">باصات</label>
                        <input type="number" name="registered_vehicle_bus" class="form-control"
                            value="{{ old('registered_vehicle_bus',0) }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">غيرها</label>
                        <input type="number" name="registered_vehicle_other" class="form-control"
                            value="{{ old('registered_vehicle_other',0) }}">
                    </div>
                </div>
            </div>

            <!-- القضايا الجمركية -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light fw-bold text-primary">
                    <i class="bi bi-exclamation-triangle me-1"></i> القضايا الجمركية
                </div>
                <div class="card-body row g-3">
                    <div class="col-md-4">
                        <label class="form-label">المواد المصادرة</label>
                        <input type="text" name="confiscated_items" class="form-control"
                            value="{{ old('confiscated_items') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">الغرامات المفروضة</label>
                        <input type="number" step="0.01" name="fines_imposed" class="form-control"
                            value="{{ old('fines_imposed',0) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">القضايا المسجلة / المتابعة</label>
                        <input type="text" name="cases_registered" class="form-control"
                            value="{{ old('cases_registered') }}">
                    </div>
                </div>
            </div>

            <!-- الكشف والمعاينة -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light fw-bold text-primary">
                    <i class="bi bi-search me-1"></i> الكشف والمعاينة
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">ملاحظات الكشف والمعاينة</label>
                        <textarea name="inspection_notes" class="form-control" rows="2">{{ old('inspection_notes') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">أرقام البيانات التي ظهر فيها ضياع رسوم + نوع البيان</label>
                        <textarea name="lost_fees_records" class="form-control" rows="3"
                            placeholder="مثال: 12345 - بيان استيراد&#10;12346 - بيان تصدير">{{ old('lost_fees_records') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- الملاحظات -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light fw-bold text-primary">
                    <i class="bi bi-sticky me-1"></i> ملاحظات إضافية
                </div>
                <div class="card-body">
                    <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                </div>
            </div>

            <!-- الأزرار -->
            <div class="d-flex gap-2">
                <button class="btn btn-success px-4">
                    <i class="bi bi-save me-1"></i> حفظ
                </button>
                <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary px-4">
                    <i class="bi bi-arrow-left-circle me-1"></i> رجوع
                </a>
            </div>
        </form>
    </div>

    <!-- CSS إضافي -->
    <style>
        /* للطباعة */
        @media print {
            .btn, .card-header, nav, header, footer { display: none !important; }
            .card { box-shadow: none !important; border: 1px solid #ccc; margin-bottom: 10px; }
        }
    </style>
</x-app-layout>
