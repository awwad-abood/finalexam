@extends('cms.parent')

@section('title', 'إضافة مهمة جديدة')

@section('content')

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">إضافة مهمة جديدة</h3>
            </div>

            <form action="{{ route('cms.tasks.store') }}" method="POST">
                @csrf
                <div class="card-body">

                    <div class="form-group">
                        <label>عنوان المهمة <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}">
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>الوصف</label>
                        <textarea name="description" id="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>التصنيف <span class="text-danger">*</span></label>
                        <select name="category_id"  id="category_id" class="form-control @error('category_id') is-invalid @enderror">
                            <option value="">اختر التصنيف...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>الحالة</label>
                        <select name="status" id="status" class="form-control">
                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>قيد التنفيذ</option>
                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>مكتملة</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>المالك (المستخدم)</label>
                        <select name="user_id" id="user_id" class="form-control">
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id || auth()->id() == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="button" onclick ="performStore()" class="btn btn-primary">حفظ المهمة</button>
                    <a href="{{ route('cms.tasks.index') }}" class="btn btn-secondary">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('scripts')

<script>
function performStore(){
let formdata= new FormData();
formdata.append('title',document.getElementById('title').value);
formdata.append('description',document.getElementById('description').value);
formdata.append('category_id',document.getElementById('category_id').value);
formdata.append('status',document.getElementById('status').value);
formdata.append('user_id',document.getElementById('user_id').value);


store('/cms/tasks', formdata) 



}


</script>



@endsection