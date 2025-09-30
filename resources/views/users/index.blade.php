<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold fs-4 text-primary">
            <i class="bi bi-people-fill me-2"></i> إدارة المستخدمين
        </h2>
    </x-slot>

    <div class="container py-4">

        <!-- زر إضافة مستخدم -->
        <div class="mb-3">
            <a href="{{ route('users.create') }}" class="btn btn-success">
                <i class="bi bi-person-plus me-1"></i> إضافة مستخدم
            </a>
        </div>

        <!-- جدول المستخدمين -->
        <div class="card shadow-lg border-0">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>الاسم</th>
                            <th>البريد</th>
                            <th>الدور</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                        <tr>
                            <td>{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $u->roles->pluck('name')->join(', ') }}
                                </span>
                            </td>
                            <td class="d-flex justify-content-center gap-2">
                                <a href="{{ route('users.edit',$u) }}" class="btn btn-sm btn-warning text-white">
                                    <i class="bi bi-pencil-square"></i> تعديل
                                </a>

                                @if(auth()->id() !== $u->id)
                                <form action="{{ route('users.destroy',$u) }}" method="POST" onsubmit="return confirm('تأكيد الحذف؟')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> حذف
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- روابط الصفحات -->
                <div class="mt-3">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
