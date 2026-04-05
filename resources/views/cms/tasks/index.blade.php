@extends('cms.parent')

@section('title', 'المهام - إدارة المهام')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">جميع المهام</h3>
                <div class="card-tools">
                    <a href="{{ route('cms.tasks.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> إضافة مهمة جديدة
                    </a>
                    <a href="{{ route('cms.tasks.trashed') }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-trash"></i> عرض الأرشيف
                    </a>
                </div>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>العنوان</th>
                            <th>الوصف</th>
                            <th>التصنيف</th>
                            <th>الحالة</th>
                            <th>المالك</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $task->title }}</td>
                                <td>{{ Str::limit($task->description, 50) }}</td>
                                <td>
                                    <span class="badge" style="background-color: {{ $task->category->color }}; color: white;">
                                        {{ $task->category->name }}
                                    </span>
                                </td>
                                <td>
                                    @if($task->status == 'completed')
                                        <span class="badge badge-success">مكتملة</span>
                                    @else
                                        <span class="badge badge-warning">قيد التنفيذ</span>
                                    @endif
                                </td>
                                <td>{{ $task->user->name ?? 'غير محدد' }}</td>
                                <td>
                                    <a href="{{ route('cms.tasks.edit', $task) }}" class="btn btn-info btn-sm">تعديل</a>
                                    <form action="{{ route('cms.tasks.destroy', $task) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">لا توجد مهام حالياً</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection