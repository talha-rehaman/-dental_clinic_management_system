<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\TaskTemplate;
use App\Models\Surgery;
use App\Models\DailyTask;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    $templates = TaskTemplate::all();
    $surgeries = Surgery::all();
    $count = 0;

    foreach ($templates as $template) {
        foreach ($surgeries as $surgery) {
            $exists = DailyTask::where('task_template_id', $template->id)
                ->where('surgery_id', $surgery->id)
                ->whereDate('created_at', today())
                ->exists();

            if (!$exists) {
                DailyTask::create([
                    'task_template_id' => $template->id,
                    'surgery_id' => $surgery->id,
                    'status' => 'pending'
                ]);
                $count++;
            }
        }
    }

    \Log::info("Daily tasks generated: {$count} tasks created at " . now());

})->dailyAt('06:00')->name('generate_daily_tasks');
