<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DailyTask;
use App\Models\Incident;
use App\Models\Surgery;
use Carbon\Carbon;

class TaskController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if (in_array($user->role, ['dentist', 'hygienist'])) {
            abort(403, 'Dentists and Hygienists do not have access to the Task module.');
        }

        // Auto-generate today's tasks if scheduler hasn't run
        $todayCount = DailyTask::whereDate('created_at', Carbon::today())->count();
        if ($todayCount === 0) {
            $templates = \App\Models\TaskTemplate::all();
            $surgeries = \App\Models\Surgery::all();
            foreach ($templates as $template) {
                foreach ($surgeries as $surgery) {
                    $exists = DailyTask::where('task_template_id', $template->id)
                        ->where('surgery_id', $surgery->id)
                        ->whereDate('created_at', Carbon::today())
                        ->exists();
                    if (!$exists) {
                        DailyTask::create([
                            'task_template_id' => $template->id,
                            'surgery_id' => $surgery->id,
                            'status' => 'pending',
                        ]);
                    }
                }
            }
        }

        $tasks = DailyTask::whereDate('created_at', Carbon::today())
            ->with(['template', 'surgery', 'completedByUser'])
            ->get();

        // Filter by assigned user OR role
        $tasks = $tasks->filter(function ($task) use ($user) {
            // If specifically assigned to someone, only that person sees it
            if ($task->template->assigned_user_id) {
                return $task->template->assigned_user_id == $user->id;
            }

            // Otherwise, fall back to role-based visibility
            if (in_array($user->role, ['manager', 'admin'])) return true;

            if ($user->role == 'nurse') {
                return $task->template->role_responsible == 'nurse';
            }

            if ($user->role == 'receptionist') {
                return $task->template->role_responsible == 'receptionist' || $task->computed_status == 'overdue';
            }

            return false;
        });

        if (!in_array($user->role, ['manager', 'admin'])) {
            $templates = collect();
        } else {
            $templates = \App\Models\TaskTemplate::with('assignedUser')->get();
        }

        $allUsers = \App\Models\User::orderBy('name')->get();

        // Incidents for today
        $surgeries = Surgery::all();
        if ($user->role === 'manager') {
            $todayIncidents = Incident::with(['reporter', 'surgery'])
                ->whereDate('created_at', Carbon::today())
                ->latest()->get();
        } else {
            $todayIncidents = Incident::with(['reporter', 'surgery'])
                ->where('reported_by', $user->id)
                ->whereDate('created_at', Carbon::today())
                ->latest()->get();
        }

        return view('tasks.index', compact('tasks', 'templates', 'todayIncidents', 'surgeries', 'allUsers'));
    }

    public function complete(Request $request, DailyTask $task)
    {
        if ($task->status === 'completed') {
            return back()->with('error', 'This task is already marked as completed.');
        }

        $request->validate([
            'photos.*' => 'nullable|image|max:4096',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'materials_used' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
            'checklist' => 'nullable|array',
        ]);

        // Handle multiple photo uploads
        $photoPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $filename = uniqid() . '_' . time() . '.' . $photo->getClientOriginalExtension();
                $photo->move(public_path('uploads/proofs'), $filename);
                $photoPaths[] = 'uploads/proofs/' . $filename;
            }
        }

        // Legacy single photo support
        $singlePath = null;
        if ($request->hasFile('photo')) {
            $filename = uniqid() . '_' . time() . '.' . $request->file('photo')->getClientOriginalExtension();
            $request->file('photo')->move(public_path('uploads/proofs'), $filename);
            $singlePath = 'uploads/proofs/' . $filename;
        }
        
        $task->update([
            'status' => 'completed',
            'completed_at' => Carbon::now(),
            'completed_by' => auth()->id(),
            'photo_proof_path' => $singlePath ?? ($photoPaths[0] ?? null),
            'photo_paths' => !empty($photoPaths) ? json_encode($photoPaths) : null,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'materials_used' => $request->materials_used,
            'notes' => $request->notes,
            'checklist_progress' => $request->has('checklist') ? json_encode($request->checklist) : null,
        ]);

        return back()->with('success', '✓ Task "' . $task->template->title . '" marked as completed!');
    }

    public function history(Request $request)
    {
        $date = $request->input('date', Carbon::today()->format('Y-m-d'));

        $query = DailyTask::whereDate('created_at', $date)
            ->with(['template', 'surgery', 'completedByUser']);

        $user = auth()->user();
        if ($user->role == 'nurse') {
            $query->whereHas('template', function ($q) {
                $q->where('role_responsible', 'nurse');
            });
        }

        $tasks = $query->get();
        return view('tasks.history', compact('tasks', 'date'));
    }
}
