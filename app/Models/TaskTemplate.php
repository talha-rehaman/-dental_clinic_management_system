<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskTemplate extends Model
{
    protected $guarded = [];

    protected $casts = [
        'checklist_steps'  => 'array',
        'is_mandatory'     => 'boolean',
        'assigned_user_id' => 'integer',
    ];

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }
}

