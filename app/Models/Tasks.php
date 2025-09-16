<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tasks extends Model
{
    //
    protected $table = 'tasks';
    protected $fillable = ['title', 'description', 'due_date', 'user_id', 'completed'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
