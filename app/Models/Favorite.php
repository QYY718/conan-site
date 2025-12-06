<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $fillable = [
        'user_id',
        'target_id',
        'target_type',
    ];

    public function target()
    {
        return $this->morphTo();
    }
}
