@extends('cms.parent')

@section('title', 'تعديل المهمة')

@section('content')

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit"></i> تعديل المهمة
                </h3>
            </div>

            <form action="{{ route('cms.tasks.update', $task) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-body">

                    <!-- عنوان المهمة -->
                    <div class="form-group">
                        <label>عنوان المهمة <span class="text-danger">*</span></label>
                        <input type="text" id="title"   name="title" class="form-control @error('title') is-invalid @enderror" 
                               value="{{ old('title', $task->title) }}">
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- الوصف -->
                    <div class="form-group">
                        <label>الوصف</label>
                        <textarea name="description" id="description"  class="form-control" 
                                  rows="4">{{ old('description', $task->description) }}</textarea>
                    </div>

                    <!-- التصنيف -->
                    <div class="form-group">
                        <label>التصنيف <span class="text-danger">*</span></label>
                        <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror">
                            <option value="">اختر التصنيف...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                    {{ old('category_id', $task->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- الحالة -->
                    <div class="form-group">
                        <label>حالة المهمة</label>
                        <select name="status" id="status" class="form-control">
                            <option value="pending" {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>
                                قيد التنفيذ
                            </option>
                            <option value="completed" {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>
                                مكتملة
                            </option>
                        </select>
                    </div>

                    <!-- المالك (المستخدم) -->
                    <div class="form-group">
                        <label>المالك</label>
                        <select name="user_id" id="user_id" class="form-control">
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" 
                                    {{ old('user_id', $task->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <!-- أزرار الحفظ والإلغاء -->
                <div class="card-footer">
                    <button type="button" onclick ="performStore()" class="btn btn-success">
                        <i class="fas fa-save"></i> حفظ التعديلات
                    </button>
                    
                    <a href="{{ route('cms.tasks.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('scripts')

<script>
function performUpdate(id) {
    let formdata = new FormData();
    formdata.append('title', document.getElementById('title').value);
    formdata.append('description', document.getElementById('description').value);
    formdata.append('category_id', document.getElementById('category_id').value);
    formdata.append('status', document.getElementById('status').value);
    formdata.append('user_id', document.getElementById('user_id').value);
    
    formdata.append('_method', 'PUT');

    store('/cms/tasks/' + id, formdata); 
}

</script>



@endsection