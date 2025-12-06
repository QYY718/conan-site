<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'content',
        'user_id',
        'commentable_id',
        'commentable_type'
    ];

    // 多态关联
    public function commentable()
    {
        return $this->morphTo();
    }

    // 评论者
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
