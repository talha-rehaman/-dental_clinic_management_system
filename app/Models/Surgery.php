<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Surgery extends Model
{
    protected $guarded = [];
    
    public function rotaAssignments()
    {
        return $this->hasMany(RotaAssignment::class);
    }

    public function dailyTasks()
    {
        return $this->hasMany(DailyTask::class);
    }
}

