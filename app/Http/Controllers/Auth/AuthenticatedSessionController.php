<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();
        
        if ($user && in_array($user->role, ['nurse', 'receptionist'])) {
            $pendingMandatory = \App\Models\DailyTask::whereDate('created_at', \Carbon\Carbon::today())
                ->where('status', '!=', 'completed')
                ->whereHas('template', function($q) use ($user) {
                    $q->where('is_mandatory', true)
                      ->where('role_responsible', $user->role);
                })
                ->count();
                
            if ($pendingMandatory > 0) {
                return redirect()->route('tasks.index')->with('error', 'You cannot sign off shift until all mandatory tasks are completed!');
            }
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('https://effinics.reshortai.com/');
    }
}
