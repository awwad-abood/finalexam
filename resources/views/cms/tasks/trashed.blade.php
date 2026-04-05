@extends('cms.parent')

@section('title', 'الأرشيف - المهام المحذوفة')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card card-danger">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-trash"></i> المهام المحذوفة (الأرشيف)
                </h3>
                <div class="card-tools">
                    <a href="{{ route('cms.tasks.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> العودة للمهام
                    </a>
                </div>
            </div>

            <div class="card-body table-responsive">
                @if($trashedTasks->isEmpty())
                    <div class="alert alert-info text-center">
                        لا توجد مهام محذوفة في الأرشيف حالياً.
                    </div>
                @else
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>العنوان</th>
                                <th>التصنيف</th>
                                <th>الحالة</th>
                                <th>المالك</th>
                                <th>تاريخ الحذف</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($trashedTasks as $task)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $task->title }}</td>
                                    <td>
                                        <span class="badge" style="background-color: {{ $task->category->color ?? '#6c757d' }}; color: white;">
                                            {{ $task->category->name ?? 'غير محدد' }}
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
                                    <td>{{ $task->deleted_at->format('Y-m-d H:i') }}</td>
                                    <td>
                                        <!-- زر الاستعادة -->
                                        <form action="{{ route('cms.tasks.restore', $task->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm" 
                                                    onclick="return confirm('هل تريد استعادة هذه المهمة؟')">
                                                <i class="fas fa-undo"></i> استعادة
                                            </button>
                                        </form>

                                        <!-- زر الحذف النهائي -->
                                        <form action="{{ route('cms.tasks.forceDelete', $task->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" 
                                                    onclick="return confirm('تحذير: سيتم حذف المهمة نهائياً ولا يمكن استرجاعها!')">
                                                <i class="fas fa-trash"></i> حذف نهائي
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection