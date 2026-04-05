<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Task extends Model
{
    use SoftDeletes;
    public function category()
    {
        return $this->belongsTo(Category::class);// المهمة تنتمي للتصنيف
    }

    public function user()
    {
        return $this->belongsTo(User::class);// المهمة تنتمي للمستخدم
    }
}
