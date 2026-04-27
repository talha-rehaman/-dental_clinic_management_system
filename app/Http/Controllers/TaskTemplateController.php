<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TaskTemplate;

class TaskTemplateController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'time_due'         => 'required',
            'role_responsible' => 'required|string',
            'priority'         => 'nullable|string|in:low,medium,high',
            'has_evidence'     => 'nullable|string',
            'evidence_type'    => 'nullable|string',
            'evidence_detail'  => 'nullable|string|max:255',
            'assigned_user_id' => 'nullable|exists:users,id',
            'compliance_file'  => 'nullable|file|mimes:pdf|max:10240',
        ]);

        if ($request->has_evidence === 'yes') {
            $data['evidence_required'] = ($request->evidence_type ?? 'Photo') . ': ' . ($request->evidence_detail ?? '');
        } else {
            $data['evidence_required'] = null;
        }

        $data['is_mandatory']    = $request->has('is_mandatory');
        $data['priority']        = $data['priority'] ?? 'medium';

        // Parse checklist steps (one per line)
        $steps = [];
        if ($request->filled('checklist_steps_raw')) {
            $steps = array_filter(array_map('trim', explode("\n", $request->checklist_steps_raw)));
        }
        $data['checklist_steps'] = !empty($steps) ? array_values($steps) : null;

        if ($request->hasFile('compliance_file')) {
            $file = $request->file('compliance_file');
            $filename = 'proc_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/compliance'), $filename);
            $data['compliance_file_path'] = 'uploads/compliance/' . $filename;
        }

        unset($data['has_evidence'], $data['evidence_type'], $data['evidence_detail'], $data['compliance_file']);
        $template = TaskTemplate::create($data);

        // Instantly generate Today's DailyTasks
        $surgeries = \App\Models\Surgery::all();
        foreach ($surgeries as $surgery) {
            \App\Models\DailyTask::create([
                'task_template_id' => $template->id,
                'surgery_id'       => $surgery->id,
                'status'           => 'pending',
            ]);
        }

        return back()->with('success', 'Task Template Created & Assigned for Today!');
    }

    public function update(Request $request, TaskTemplate $template)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'time_due'         => 'required',
            'role_responsible' => 'required|string',
            'priority'         => 'nullable|string|in:low,medium,high',
            'has_evidence'     => 'nullable|string',
            'evidence_type'    => 'nullable|string',
            'evidence_detail'  => 'nullable|string|max:255',
            'assigned_user_id' => 'nullable|exists:users,id',
            'compliance_file'  => 'nullable|file|mimes:pdf|max:10240',
        ]);

        if ($request->has_evidence === 'yes') {
            $data['evidence_required'] = ($request->evidence_type ?? 'Photo') . ': ' . ($request->evidence_detail ?? '');
        } else {
            $data['evidence_required'] = null;
        }

        $data['is_mandatory'] = $request->has('is_mandatory');
        $data['priority']     = $data['priority'] ?? 'medium';

        $steps = [];
        if ($request->filled('checklist_steps_raw')) {
            $steps = array_filter(array_map('trim', explode("\n", $request->checklist_steps_raw)));
        }
        $data['checklist_steps'] = !empty($steps) ? array_values($steps) : null;

        if ($request->hasFile('compliance_file')) {
            $file = $request->file('compliance_file');
            $filename = 'proc_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/compliance'), $filename);
            
            // Delete old file if exists
            if ($template->compliance_file_path && file_exists(public_path($template->compliance_file_path))) {
                @unlink(public_path($template->compliance_file_path));
            }
            
            $data['compliance_file_path'] = 'uploads/compliance/' . $filename;
        }

        unset($data['has_evidence'], $data['evidence_type'], $data['evidence_detail'], $data['compliance_file']);
        $template->update($data);
        return back()->with('success', 'Task Template Updated!');
    }

    public function destroy(TaskTemplate $template)
    {
        $template->delete();
        return back()->with('success', 'Task Template Deleted!');
    }
}