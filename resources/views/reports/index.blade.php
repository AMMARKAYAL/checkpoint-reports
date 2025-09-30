<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-bold fs-3 mb-0 text-dark-green">
                <i class="bi bi-card-checklist me-2"></i> قائمة التقارير
            </h2>
            <div class="d-flex gap-2">
                <a href="{{ route('reports.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-circle me-1"></i> إنشاء تقرير جديد
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container my-4">

        <!-- فلترة التاريخ + المستخدم -->
        <!-- فلترة التاريخ + المستخدم -->
<div class="card shadow-sm mb-4 border-0 border-start border-4 border-dark-green">
    <div class="card-body bg-light-teal">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">من تاريخ</label>
                <input type="date" name="from" value="{{ request('from') }}" class="form-control shadow-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">إلى تاريخ</label>
                <input type="date" name="to" value="{{ request('to') }}" class="form-control shadow-sm">
            </div>

            @if(auth()->user()->hasRole('admin'))
            <div class="col-md-3">
                <label class="form-label fw-semibold">اسم المستخدم</label>
                <select name="user_id" class="form-select shadow-sm">
                    <option value="">الكل</option>
                    @foreach($users as $id => $name)
                        <option value="{{ $id }}" {{ request('user_id') == $id ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif

            <div class="col-md-3 d-flex align-items-end gap-2">
                <button class="btn btn-primary w-50 shadow-sm">
                    <i class="bi bi-funnel me-1"></i> فلترة
                </button>
                <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary w-50 shadow-sm">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> إعادة
                </a>
            </div>

            @if(auth()->user()->hasRole('admin'))
            <div class="col-md-3 d-flex align-items-end">
                <a href="{{ route('reports.printSummary', request()->only('from','to','user_id')) }}" 
                    target="_blank" 
                    class="btn btn-purple text-white w-100 shadow-sm">
                        <i class="bi bi-printer me-1"></i> طباعة التقرير الإجمالي
                </a>
            </div>
            @endif
        </form>
    </div>
</div>

        <!-- جدول التقارير -->
        <div class="card shadow-lg border-0">
            <div class="card-header bg-dark-green text-white fw-bold fs-5">
                <i class="bi bi-journal-text me-2"></i> قائمة التقارير
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>التاريخ</th>
                            <th>المستخدم</th>
                            <th>عدد الاستيراد</th>
                            <th>المعفاة</th>
                            <th>محاولات التهريب</th>
                            <th>الرسوم المستردة</th>
                            <th>الترانزيت</th>
                            <th>المركبات</th>
                            <th>الغرامات</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $r)
                        <tr>
                            <td>{{ $reports->total() - ($reports->firstItem() + $loop->index) + 1 }}</td>
                            <td><span class="badge bg-info text-dark">{{ $r->report_date?->format('Y-m-d') }}</span></td>
                            <td>{{ $r->user->name }}</td>

                            <td>{{ $r->import_total_records }}</td>
                            <td>{{ $r->import_exempt_records }}</td>
                            <td>{{ $r->import_smuggling_attempts }}</td>
                            <td>{{ number_format($r->import_refunded_fees, 2) }}</td>
                            <td>{{ $r->transit_total_records }}</td>
                            <td>{{ $r->registered_vehicles_total }}</td>
                            <td><span class="badge bg-warning text-dark">{{ number_format($r->fines_imposed,2) }}</span></td>

                            <!-- الإجراءات -->
                            <td class="d-flex flex-wrap gap-1 justify-content-center">
                                <a href="{{ route('reports.show',$r) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye me-1"></i> عرض
                                </a>
                                <a href="{{ route('reports.edit',$r) }}" class="btn btn-sm btn-warning text-white">
                                    <i class="bi bi-pencil-square me-1"></i> تعديل
                                </a>
                                @if(auth()->user()->hasRole('admin'))
                                <form action="{{ route('reports.destroy',$r) }}" method="POST" onsubmit="return confirm('تأكيد الحذف؟')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash me-1"></i> حذف
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted">لا توجد تقارير بعد</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $reports->links() }}
                </div>
            </div>
        </div>
    </div>

    <style>
        .bg-dark-green { background-color: #013e39 !important; }
        .text-dark-green { color: #013e39 !important; }
        .bg-light-teal { background-color: #e9f5f4 !important; }
        .btn-purple { background-color: #013e39; }
        .btn-purple:hover { background-color: #5936a2; }
    </style>
</x-app-layout>
