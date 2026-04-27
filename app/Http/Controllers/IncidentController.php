<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incident;
use App\Models\Surgery;

class IncidentController extends Controller
{
    /**
     * Show the incident log form + list of own incidents for the logged-in user.
     * Manager sees ALL incidents.
     */
    public function index()
    {
        $user      = auth()->user();
        if (in_array($user->role, ['dentist', 'hygienist'])) {
            abort(403, 'Dentists and Hygienists do not have access to the Incident module.');
        }
        $surgeries = Surgery::all();

        if (in_array($user->role, ['manager', 'admin'])) {
            $incidents = Incident::with(['reporter', 'surgery'])
                ->latest()
                ->get();
        } else {
            // Staff only see their own reports
            $incidents = Incident::with(['reporter', 'surgery'])
                ->where('reported_by', $user->id)
                ->latest()
                ->get();
        }

        return view('incidents.index', compact('incidents', 'surgeries'));
    }

    /**
     * Store a new incident report submitted by staff.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'type'        => 'required|in:incident,near_miss,issue',
            'severity'    => 'required|in:low,medium,high,critical',
            'description' => 'required|string|min:10',
            'surgery_id'  => 'nullable|exists:surgeries,id',
        ]);

        $validated['reported_by'] = auth()->id();
        $validated['status']      = 'open';

        Incident::create($validated);

        return redirect()->route('incidents.index')
            ->with('success', '✓ Incident report submitted successfully. Manager has been notified.');
    }

    /**
     * Manager updates the status / adds notes to an incident.
     */
    public function updateStatus(Request $request, Incident $incident)
    {
        if (!in_array(auth()->user()->role, ['manager', 'admin'])) {
            abort(403);
        }

        $request->validate([
            'status'        => 'required|in:open,under_review,resolved',
            'manager_notes' => 'nullable|string|max:1000',
        ]);

        $incident->update([
            'status'        => $request->status,
            'manager_notes' => $request->manager_notes,
        ]);

        return response()->json(['success' => true, 'status' => $incident->status]);
    }
}
