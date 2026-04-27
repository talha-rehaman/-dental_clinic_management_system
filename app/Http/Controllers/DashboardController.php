<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DailyTask;
use App\Models\TaskTemplate;
use App\Models\StockItem;
use App\Models\Surgery;
use App\Models\RotaAssignment;
use App\Models\User;
use App\Models\Incident;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Auto-generate today's tasks if scheduler hasn't run yet
        if (DailyTask::whereDate('created_at', Carbon::today())->count() === 0) {
            $templates = TaskTemplate::all();
            $allSurgeries = Surgery::all();
            foreach ($templates as $template) {
                foreach ($allSurgeries as $surgery) {
                    $exists = DailyTask::where('task_template_id', $template->id)
                        ->where('surgery_id', $surgery->id)
                        ->whereDate('created_at', Carbon::today())
                        ->exists();
                    if (!$exists) {
                        DailyTask::create([
                            'task_template_id' => $template->id,
                            'surgery_id'       => $surgery->id,
                            'status'           => 'pending',
                        ]);
                    }
                }
            }
        }

        $user = auth()->user();
        $isManager = $user && in_array($user->role, ['manager', 'admin']);
        
        $allTodayTasks = DailyTask::whereDate('created_at', Carbon::today())->with('template', 'surgery')->get();
        
        if ($isManager) {
            $todayTasks = $allTodayTasks;
        } else {
            // Fetch Rota Assignment
            $tempAssignment = RotaAssignment::where('user_id', $user->id)
                ->where('shift_date', Carbon::today()->toDateString())
                ->where('is_published', true)
                ->first();

            $clinicianRoles = ['nurse', 'dentist', 'hygienist', 'therapist', 'tco', 'principal', 'gdb', 'apprentice_nurse', 'trainee_nurse', 'lead_nurse'];
            $isClinician = in_array($user->role, $clinicianRoles);

            $todayTasks = $allTodayTasks->filter(function($task) use ($user, $tempAssignment, $isClinician) {
                if (!$task->template) return false;

                // 1. Explicit Assignment (by name)
                if ($task->template->assigned_user_id == $user->id) {
                    return true;
                }

                // 2. Role-based Visibility
                if ($user->role === 'receptionist') {
                    return $task->template->role_responsible === 'receptionist';
                }

                if ($isClinician) {
                    // Clinical tasks (Standard 'nurse' tasks or exact role match)
                    $roleMatches = $task->template->role_responsible === $user->role || ($user->role === 'nurse' && $task->template->role_responsible === 'nurse');
                    
                    if ($roleMatches) {
                        // If they are assigned to a surgery via Rota, show ONLY tasks for that surgery
                        // This prevents nurses from seeing tasks from ALL surgeries at once on dashboard
                        if ($tempAssignment) {
                            return $task->surgery_id == $tempAssignment->surgery_id;
                        }
                        // If no surgery assignment via Rota, they shouldn't see surgery tasks usually,
                        // but if we want them to see 0/X instead of 0/0, we should show them what they MIGHT be doing.
                        // However, to match clinical priority, if no Rota assignment, we show no surgery-specific tasks.
                        return false; 
                    }
                }

                return false;
            });
        }
        
        $todayTasks = $todayTasks->sortBy(function($task) {
            return $task->template ? Carbon::parse($task->template->time_due)->format('H:i:s') : '23:59:59';
        })->values();

        $completedTasksCount = $todayTasks->where('status', 'completed')->count();
        $totalTasksCount = $todayTasks->count();
        
        $complianceScore = $totalTasksCount > 0 ? round(($completedTasksCount / $totalTasksCount) * 100) : 100;

        // Overdue tasks for dashboard alerts
        if ($isManager || $user->role === 'receptionist') {
            $overdueTasks = $allTodayTasks->filter(function($task) { return $task->computed_status === 'overdue'; });
        } else {
            $overdueTasks = $todayTasks->filter(function($task) { return $task->computed_status === 'overdue'; });
        }
        $overdueTasksCount = $overdueTasks->count();
        
        // MVP Simulated base metrics for CQC Breakdown based on overall compliance
        $cqcSafeScore = min(100, $complianceScore + 6);
        $cqcEffectiveScore = max(0, $complianceScore - 6);
        $cqcWellLedScore = min(100, $complianceScore + 1);

        $allStockItems = StockItem::all();
        $lowStockItems = $allStockItems->whereIn('computed_status', ['low', 'critical']);

        $todayRota = RotaAssignment::whereDate('shift_date', Carbon::today()->toDateString())->where('is_published', true)->with('user', 'surgery')->get();
        
        $myAssignment = null;
        $myCoworkers  = [];

        if (auth()->check() && !in_array(auth()->user()->role, ['manager', 'admin'])) {
            // ── Direct DB query — avoids Collection type-coercion pitfalls ──
            $myAssignment = RotaAssignment::where('user_id', auth()->id())
                ->where('shift_date', Carbon::today()->toDateString())
                ->where('is_published', true)
                ->with('user', 'surgery')
                ->first();

            if ($myAssignment) {
                // Find co-workers in the same surgery today from the already-loaded collection
                $myCoworkers = $todayRota
                    ->where('surgery_id', $myAssignment->surgery_id)
                    ->where('user_id', '!=', auth()->id())
                    ->map(fn($r) => optional($r->user)->name)
                    ->filter()
                    ->values()
                    ->toArray();
            }
        }

        $todayRota->map(function($rota) {
            $lastTask = DailyTask::where('completed_by', $rota->user_id)
                ->whereDate('completed_at', Carbon::today())
                ->with('template')
                ->latest('completed_at')
                ->first();
            $rota->last_task = $lastTask;
            return $rota;
        });

        $surgeries = Surgery::all();

        $surgeries = $surgeries->map(function($surgery) use ($todayTasks, $todayRota) {
            $surgeryTasks = $todayTasks->where('surgery_id', $surgery->id);
            $surgery->is_compliant = $surgeryTasks->count() > 0
                && $surgeryTasks->where('status', '!=', 'completed')->count() === 0;
            
            // Map the same assignments used everywhere else to ensure 100% accuracy in the Grid
            $surgery->setRelation('rotaAssignments', $todayRota->where('surgery_id', $surgery->id)->values());
            
            return $surgery;
        });

        // Incidents — open ones for the manager dashboard widget
        $openIncidents = Incident::with(['reporter', 'surgery'])
            ->where('status', 'open')
            ->latest()
            ->take(5)
            ->get();
        $totalOpenIncidents = Incident::where('status', 'open')->count();

        return view('dashboard', compact(
            'todayTasks', 'completedTasksCount', 'totalTasksCount', 'overdueTasks', 'overdueTasksCount',
            'complianceScore', 'lowStockItems', 'todayRota', 'surgeries', 'cqcSafeScore', 'cqcEffectiveScore', 'cqcWellLedScore',
            'myAssignment', 'myCoworkers', 'openIncidents', 'totalOpenIncidents'
        ));
    }

    public function generateCqcReport(Request $request)
    {
        if (!in_array(auth()->user()->role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized action.');
        }

        $startDate = Carbon::parse($request->input('start_date', now()->subDays(14)->format('Y-m-d')))->startOfDay();
        $endDate = Carbon::parse($request->input('end_date', now()->format('Y-m-d')))->endOfDay();

        // 1. Tasks aggregate
        $tasksInPeriod = DailyTask::whereBetween('created_at', [$startDate, $endDate])->get();
        $totalTasks = $tasksInPeriod->count();
        $completedTasks = $tasksInPeriod->where('status', 'completed')->count();
        $overdueTasks = $tasksInPeriod->where('status', 'overdue')->count();
        $missingTasks = $totalTasks - $completedTasks - $overdueTasks; // remaining pending
        $taskCompletionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 100;

        // 2. Stock aggregate
        $stockChecks = \App\Models\StockCheckLog::whereBetween('created_at', [$startDate, $endDate])->get();
        $totalStockChecks = $stockChecks->count();

        // 3. Staff Rota Hours
        $rotaAssignments = RotaAssignment::whereBetween('shift_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])->get();
        $totalShifts = $rotaAssignments->count();
        $totalStaffHours = $totalShifts * 8; // Assuming 8 hour shifts

        // 4. Calculate Mock Incidents (for MVP, let's say 0)
        $totalIncidents = 0;

        // 5. CQC Standard Map (RAG logic)
        $cqcSafe = [
            'score' => min(100, $taskCompletionRate + 12),
            'status' => 'Pass',
            'rag' => ($taskCompletionRate >= 80) ? 'green' : 'amber'
        ];
        
        $cqcEffective = [
            'score' => $taskCompletionRate,
            'status' => $taskCompletionRate . '%',
            'rag' => ($taskCompletionRate >= 85) ? 'green' : (($taskCompletionRate >= 60) ? 'amber' : 'red')
        ];

        $cqcWellLed = [
            'score' => min(100, $taskCompletionRate + ($totalShifts > 0 ? 5 : 0)),
            'status' => 'Pass',
            'rag' => ($totalTasks > 0 && $totalShifts > 0) ? 'green' : 'amber'
        ];

        return view('reports.cqc', compact(
            'startDate', 'endDate', 
            'totalTasks', 'completedTasks', 'overdueTasks', 'missingTasks', 'taskCompletionRate',
            'totalStockChecks', 'totalShifts', 'totalStaffHours', 'totalIncidents',
            'cqcSafe', 'cqcEffective', 'cqcWellLed'
        ));
    }
}
