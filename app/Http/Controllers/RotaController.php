<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RotaAssignment;
use App\Models\Surgery;
use App\Models\User;
use Carbon\Carbon;

class RotaController extends Controller
{
    public function index()
    {
        $surgeries = Surgery::all();

        // Fetch ALL staff regardless of active status so manager sees everyone.
        // Inactive staff are shown greyed-out in the palette so the manager knows
        // they need to be activated first via the Staff Management page.
        $staff = User::where('role', '!=', 'admin')
                     ->orderBy('is_active', 'desc')   // active staff first
                     ->orderBy('name')
                     ->get();
        // MVP: Just show current week assignments
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        
        $assignments = RotaAssignment::where('shift_date', '>=', $startOfWeek)
                        ->where('shift_date', '<=', $endOfWeek)
                        ->with('user', 'surgery')
                        ->orderBy('id') // Added to ensure stable position in grid
                        ->get();
        
        $weekDays = [];
        for ($i = 0; $i < 6; $i++) { // Mon–Sat (6 days; medical practices often work Saturdays)
            $weekDays[] = $startOfWeek->copy()->addDays($i)->format('Y-m-d');
        }
        
        $isPublished = $assignments->where('is_published', true)->count() > 0;
                        
        return view('rota.index', compact('surgeries', 'staff', 'assignments', 'weekDays', 'isPublished'));
    }
    
    public function assignAjax(Request $request)
    {
        if (!in_array(auth()->user()->role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized action.');
        }
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'surgery_id' => 'required|exists:surgeries,id',
            'shift_date' => 'required|date'
        ]);

        if (!$request->has('override')) {
            $leave = \App\Models\StaffLeave::where('user_id', $request->user_id)
                        ->where('leave_date', $request->shift_date)->first();
            if ($leave) {
                return response()->json(['conflict' => true, 'message' => 'Staff member is on leave on this date. Override?'], 409);
            }
        }

        // Logic to handle "Move": if staff is moved from another date, delete old entry
        if ($request->old_date && $request->old_date != $request->shift_date) {
            RotaAssignment::where('user_id', $request->user_id)
                ->where('shift_date', $request->old_date)
                ->delete();
        }
        
        // MVP: Only one assignment per user per day.
        // Always reset is_published to false when an assignment is created/changed
        // so the manager must republish to push changes to the dashboard.
        RotaAssignment::updateOrCreate(
            ['user_id' => $request->user_id, 'shift_date' => $request->shift_date],
            [
                'surgery_id'  => $request->surgery_id,
                'assigned_by' => auth()->id(),
                'is_published' => false,
            ]
        );

        return response()->json(['success' => true]);
    }

    public function publishWeek()
    {
        if (!in_array(auth()->user()->role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized action.');
        }
        $startOfWeek = Carbon::now()->startOfWeek()->toDateString();
        $endOfWeek = Carbon::now()->endOfWeek()->toDateString();

        RotaAssignment::where('shift_date', '>=', $startOfWeek)
            ->where('shift_date', '<=', $endOfWeek)
            ->update(['is_published' => true]);

        return back()->with('success', 'Rota has been published to all staff!');
    }

    public function removeAjax(Request $request)
    {
        if (!in_array(auth()->user()->role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized action.');
        }
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'shift_date' => 'required|date'
        ]);

        RotaAssignment::where('user_id', $request->user_id)
            ->where('shift_date', $request->shift_date)
            ->where('is_published', false) // Security: Only allow removing unpublished assignments
            ->delete();

        return response()->json(['success' => true]);
    }
}
