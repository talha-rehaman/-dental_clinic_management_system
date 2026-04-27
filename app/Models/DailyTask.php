<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class DailyTask extends Model
{
    protected $guarded = [];

    protected $appends = ['computed_status'];

    protected $casts = [
        'checklist_progress' => 'array',
        'photo_paths'        => 'array',
    ];

    public function template()
    {
        return $this->belongsTo(TaskTemplate::class, 'task_template_id');
    }

    public function surgery()
    {
        return $this->belongsTo(Surgery::class);
    }

    public function completedByUser()
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    public function getComputedStatusAttribute()
    {
        if ($this->status === 'completed') {
            return 'completed';
        }

        if (!$this->template || !$this->template->time_due) {
            return $this->status; // fallback
        }

        $dueTime = Carbon::parse($this->template->time_due);
        // Force the due time to be today's date if it's just a time string
        if ($this->created_at) {
            $dueTime->setDateFrom($this->created_at);
        } else {
            $dueTime->setDateFrom(Carbon::today());
        }

        $now = Carbon::now();

        if ($now->greaterThan($dueTime)) {
            return 'overdue';
        }

        if ($now->diffInMinutes($dueTime, false) <= 30 && $now->diffInMinutes($dueTime, false) >= 0) {
            return 'due_soon';
        }

        return 'pending';
    }
}

