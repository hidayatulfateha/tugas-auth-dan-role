<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Todo;
use Illuminate\Http\Request;

class Todo extends Model
{
    protected $fillable = ['title', 'completed', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

