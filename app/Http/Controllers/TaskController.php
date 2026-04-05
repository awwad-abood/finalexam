<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\User;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::all();
        return response()->view('cms.tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $users = User::all();
        return response()->view('cms.tasks.create', compact('categories','users'));
    }
    public function trashed()
    {
        $trashedTasks = Task::onlyTrashed()
                            ->with(['category', 'user'])
                            ->latest()
                            ->get();

        return view('cms.tasks.trashed', compact('trashedTasks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // 1. التحقق من البيانات
    $validator = Validator($request->all(), [
        'title' => 'required|string|min:3|max:100',
        'description' => 'nullable|string',
        'category_id' => 'required|exists:categories,id',
        'status' => 'required|in:pending,completed',
        'user_id' => 'required|exists:users,id',
    ], [
        // رسائل خطأ مخصصة (اختياري)
        'title.required' => 'عنوان المهمة مطلوب',
        'category_id.required' => 'يجب اختيار تصنيف للمهمة',
    ]);

    if (!$validator->fails()) {
        // 2. الحفظ في قاعدة البيانات
        $task = new Task();
        $task->title = $request->input('title');
        $task->description = $request->input('description');
        $task->category_id = $request->input('category_id');
        $task->status = $request->input('status');
        $task->user_id = $request->input('user_id');
        
        $isSaved = $task->save();

        // 3. الرد على الـ Axios (Response)
        return response()->json([
            'message' => $isSaved ? 'تم حفظ المهمة بنجاح' : 'فشل حفظ المهمة'
        ], $isSaved ? 201 : 400);

    } else {
        // رد في حال وجود خطأ في التحقق
        return response()->json([
            'message' => $validator->getMessageBag()->first()
        ], 400);
    }
}

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $task = Task::findOrFail($id);
        $categories = Category::all();
    $users = User::all();
        return response()->view('cms.tasks.edit',compact('task', 'categories', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
    $task = Task::find($id);

    if ($id) {
        $isDeleted = $task->delete();
    }else {
        return response()->json([
            'icon'    => 'error',
            'title'   => 'فشل الحذف!',
            'text'    => 'المهمة غير موجودة أو تم حذفها مسبقاً.',
        ], 400);
    }
}
}