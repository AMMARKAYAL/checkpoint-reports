<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">✏️ تعديل التقرير</h2></x-slot>

    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow sm:rounded-lg p-6 space-y-6">
            <form method="POST" action="{{ route('reports.update',$report) }}">
                @csrf
                @method('PUT')

                <!-- التاريخ والصفة -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm">📅 تاريخ التقرير</label>
                        <input type="date" name="report_date" class="border rounded p-2 w-full"
                               value="{{ old('report_date', $report->report_date?->format('Y-m-d')) }}" required>
                    </div>
                    <div>
                        <label class="block text-sm">👤 اسم معد التقرير / الصفة</label>
                        <input type="text" name="prepared_title" class="border rounded p-2 w-full"
                               value="{{ old('prepared_title',$report->prepared_title) }}">
                    </div>
                      <div class="col-md-6">
                        <label class="form-label fw-semibold">اسم الأمانة</label>
                        <input type="text" name="office_name" class="form-control"
                               value="{{ old('office_name') }}" placeholder="مثال: أمانة جمارك اللاذقية">
                    </div>
                </div>

                <!-- الاستيراد -->
                <h3 class="font-bold mt-4">📦 الاستيراد</h3>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm">عدد البيانات الجمركية المنجزة</label>
                        <input type="number" name="import_total_records" class="border p-2 rounded w-full"
                               value="{{ old('import_total_records',$report->import_total_records) }}">
                    </div>
                    <div>
                        <label class="block text-sm">عدد بيانات المعفاة</label>
                        <input type="number" name="import_exempt_records" class="border p-2 rounded w-full"
                               value="{{ old('import_exempt_records',$report->import_exempt_records) }}">
                    </div>
                    <div>
                        <label class="block text-sm">محاولات التهريب المكتشفة</label>
                        <input type="number" name="import_smuggling_attempts" class="border p-2 rounded w-full"
                               value="{{ old('import_smuggling_attempts',$report->import_smuggling_attempts) }}">
                    </div>
                    <div>
                        <label class="block text-sm">عدد البيانات (بواخر/سفن)</label>
                        <input type="number" name="import_ship_records" class="border p-2 rounded w-full"
                               value="{{ old('import_ship_records',$report->import_ship_records) }}">
                    </div>
                    <div class="col-span-3">
                        <label class="block text-sm">نوع البضائع المستوردة</label>
                        <textarea name="import_goods_types" class="border p-2 rounded w-full" rows="2">{{ old('import_goods_types',$report->import_goods_types) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm">الإجراءات التصحيحية</label>
                        <input type="text" name="import_corrective_actions" class="border p-2 rounded w-full"
                               value="{{ old('import_corrective_actions',$report->import_corrective_actions) }}">
                    </div>
                    <div>
                        <label class="block text-sm">قيمة الرسوم المستردة</label>
                        <input type="number" step="0.01" name="import_refunded_fees" class="border p-2 rounded w-full"
                               value="{{ old('import_refunded_fees',$report->import_refunded_fees) }}">
                    </div>
                    <div>
                        <label class="block text-sm">تعديل بند فرق رسوم</label>
                        <input type="text" name="import_tariff_adjustment" class="border p-2 rounded w-full"
                               value="{{ old('import_tariff_adjustment',$report->import_tariff_adjustment) }}">
                    </div>
                </div>

                <!-- التصدير -->
                <h3 class="font-bold mt-4">🚚 التصدير</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm">عدد السيارات المصدَّرة (إجمالي)</label>
                        <input type="number" name="exported_vehicles_total" class="border p-2 rounded w-full"
                               value="{{ old('exported_vehicles_total',$report->exported_vehicles_total) }}">
                    </div>
                    <div>
                        <label class="block text-sm">نوع البضاعة المصدّرة</label>
                        <input type="text" name="export_goods_types" class="border p-2 rounded w-full"
                               value="{{ old('export_goods_types',$report->export_goods_types) }}">
                    </div>
                    <div>
                        <label class="block text-sm">عدد البيانات (بواخر/سفن)</label>
                        <input type="number" name="export_ship_records" class="border p-2 rounded w-full"
                               value="{{ old('export_ship_records',$report->export_ship_records) }}">
                    </div>
                </div>
                <div class="grid grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm">برادات</label>
                        <input type="number" name="exported_vehicle_refrigerated" class="border p-2 rounded w-full"
                               value="{{ old('exported_vehicle_refrigerated',$report->exported_vehicle_refrigerated) }}">
                    </div>
                    <div>
                        <label class="block text-sm">شاحنات</label>
                        <input type="number" name="exported_vehicle_trucks" class="border p-2 rounded w-full"
                               value="{{ old('exported_vehicle_trucks',$report->exported_vehicle_trucks) }}">
                    </div>
                    <div>
                        <label class="block text-sm">صهاريج</label>
                        <input type="number" name="exported_vehicle_tankers" class="border p-2 rounded w-full"
                               value="{{ old('exported_vehicle_tankers',$report->exported_vehicle_tankers) }}">
                    </div>
                    <div>
                        <label class="block text-sm">غيرها</label>
                        <input type="number" name="exported_vehicle_other" class="border p-2 rounded w-full"
                               value="{{ old('exported_vehicle_other',$report->exported_vehicle_other) }}">
                    </div>
                </div>

                <!-- الترانزيت -->
                <h3 class="font-bold mt-4">🚛 الترانزيت</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm">عدد البيانات الجمركية المنجزة</label>
                        <input type="number" name="transit_total_records" class="border p-2 rounded w-full"
                               value="{{ old('transit_total_records',$report->transit_total_records) }}">
                    </div>
                    <div>
                        <label class="block text-sm">نوع البضائع المارة بالترانزيت</label>
                        <input type="text" name="transit_goods_types" class="border p-2 rounded w-full"
                               value="{{ old('transit_goods_types',$report->transit_goods_types) }}">
                    </div>
                    <div>
                        <label class="block text-sm">الوجهة النهائية</label>
                        <input type="text" name="transit_destination" class="border p-2 rounded w-full"
                               value="{{ old('transit_destination',$report->transit_destination) }}">
                    </div>
                    <div>
                        <label class="block text-sm">ملاحظات</label>
                        <input type="text" name="transit_notes" class="border p-2 rounded w-full"
                               value="{{ old('transit_notes',$report->transit_notes) }}">
                    </div>
                </div>

                <!-- المركبات -->
                <h3 class="font-bold mt-4">🚗 المركبات</h3>
                <div class="grid grid-cols-5 gap-4">
                    <div>
                        <label class="block text-sm">إجمالي المركبات</label>
                        <input type="number" name="registered_vehicles_total" class="border p-2 rounded w-full"
                               value="{{ old('registered_vehicles_total',$report->registered_vehicles_total) }}">
                    </div>
                    <div>
                        <label class="block text-sm">سياحية</label>
                        <input type="number" name="registered_vehicle_private" class="border p-2 rounded w-full"
                               value="{{ old('registered_vehicle_private',$report->registered_vehicle_private) }}">
                    </div>
                    <div>
                        <label class="block text-sm">شاحنات</label>
                        <input type="number" name="registered_vehicle_truck" class="border p-2 rounded w-full"
                               value="{{ old('registered_vehicle_truck',$report->registered_vehicle_truck) }}">
                    </div>
                    <div>
                        <label class="block text-sm">باصات</label>
                        <input type="number" name="registered_vehicle_bus" class="border p-2 rounded w-full"
                               value="{{ old('registered_vehicle_bus',$report->registered_vehicle_bus) }}">
                    </div>
                    <div>
                        <label class="block text-sm">غيرها</label>
                        <input type="number" name="registered_vehicle_other" class="border p-2 rounded w-full"
                               value="{{ old('registered_vehicle_other',$report->registered_vehicle_other) }}">
                    </div>
                </div>

                <!-- القضايا الجمركية -->
                <h3 class="font-bold mt-4">⚖️ القضايا الجمركية</h3>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm">المواد المصادرة</label>
                        <input type="text" name="confiscated_items" class="border p-2 rounded w-full"
                               value="{{ old('confiscated_items',$report->confiscated_items) }}">
                    </div>
                    <div>
                        <label class="block text-sm">الغرامات المفروضة</label>
                        <input type="number" step="0.01" name="fines_imposed" class="border p-2 rounded w-full"
                               value="{{ old('fines_imposed',$report->fines_imposed) }}">
                    </div>
                    <div>
                        <label class="block text-sm">القضايا المسجلة / المتابعة</label>
                        <input type="text" name="cases_registered" class="border p-2 rounded w-full"
                               value="{{ old('cases_registered',$report->cases_registered) }}">
                    </div>
                </div>

                <!-- الكشف والمعاينة -->
                <h3 class="font-bold mt-4">🔍 الكشف والمعاينة</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm">ملاحظات الكشف والمعاينة</label>
                        <textarea name="inspection_notes" class="border p-2 rounded w-full" rows="2">{{ old('inspection_notes',$report->inspection_notes) }}</textarea>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-sm">أرقام البيانات التي ظهر فيها ضياع رسوم + نوع البيان</label>
                        <textarea name="lost_fees_records" class="border p-2 rounded w-full" rows="3">{{ old('lost_fees_records',$report->lost_fees_records) }}</textarea>
                    </div>
                </div>

                <!-- الملاحظات -->
                <h3 class="font-bold mt-4">📝 ملاحظات إضافية</h3>
                <textarea name="notes" class="border p-2 rounded w-full" rows="3">{{ old('notes',$report->notes) }}</textarea>

                <div class="flex gap-3 mt-4">
                    <button class="bg-blue-600 text-white px-4 py-2 rounded">✅ تحديث</button>
                    <a href="{{ route('reports.index') }}" class="px-4 py-2 border rounded">⬅️ رجوع</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
