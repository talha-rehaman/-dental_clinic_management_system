<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    /**
     * Display a listing of the staff members.
     */
    public function index()
    {
        if (!in_array(auth()->user()->role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized action.');
        }

        $staffList = User::orderBy('id', 'desc')->get();
        return view('staff.index', compact('staffList'));
    }

    /**
     * Store a newly created staff member in storage.
     */
    public function store(Request $request)
    {
        if (!in_array(auth()->user()->role, ['manager', 'admin'])) {
            abort(403);
        }

        $validated = $request->validate([
            'name'                    => ['required', 'string', 'max:255'],
            'email'                   => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'                => ['required', 'string', 'min:8'],
            'role'                    => ['required', 'string', 'max:255'],
            // Training
            'training_type'           => ['nullable', 'string', 'max:255'],
            'training_completed_at'   => ['nullable', 'date'],
            'training_expires_at'     => ['nullable', 'date'],
            // Registration
            'registration_body'       => ['nullable', 'string', 'max:100'],
            'registration_number'     => ['nullable', 'string', 'max:100'],
            'registration_expires_at' => ['nullable', 'date'],
        ]);

        $plainPassword = $validated['password'];
        $validated['password'] = Hash::make($validated['password']);
        
        // Ensure new staff (unless perhaps a manager, but usually all) default to inactive
        $validated['is_active'] = false;

        $user = User::create($validated);

        // Send Email with Credentials
        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\StaffCredentialsMail($user, $plainPassword));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Staff Mail Failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Staff Member Added! Credentials sent via email.');
    }

    /**
     * Update the specified staff member in storage.
     */
    public function update(Request $request, User $user)
    {
        if (!in_array(auth()->user()->role, ['manager', 'admin'])) {
            abort(403);
        }

        $validated = $request->validate([
            'name'                    => ['required', 'string', 'max:255'],
            'email'                   => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password'                => ['nullable', 'string', 'min:8'],
            'role'                    => ['required', 'string', 'max:255'],
            // Training
            'training_type'           => ['nullable', 'string', 'max:255'],
            'training_completed_at'   => ['nullable', 'date'],
            'training_expires_at'     => ['nullable', 'date'],
            // Registration
            'registration_body'       => ['nullable', 'string', 'max:100'],
            'registration_number'     => ['nullable', 'string', 'max:100'],
            'registration_expires_at' => ['nullable', 'date'],
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return back()->with('success', 'Staff Member Updated Successfully!');
    }

    /**
     * Toggle the active status of a staff member
     */
    public function toggleStatus(User $user)
    {
        if (!in_array(auth()->user()->role, ['manager', 'admin'])) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        if ($user->id === auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Cannot toggle yourself'], 400);
        }

        $user->update([
            'is_active' => !$user->is_active
        ]);

        return response()->json([
            'success' => true,
            'is_active' => $user->is_active,
            'message' => 'Status updated successfully'
        ]);
    }

    /**
     * Remove the specified staff member from storage.
     */
    public function destroy(User $user)
    {
        if (!in_array(auth()->user()->role, ['manager', 'admin'])) {
            abort(403);
        }
        
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return back()->with('success', 'Staff Member Deleted Successfully!');
    }
}
