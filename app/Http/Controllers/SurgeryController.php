<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Surgery;

class SurgeryController extends Controller
{
    public function index()
    {
        $surgeries = Surgery::withCount(['rotaAssignments', 'dailyTasks'])->get();
        return view('surgeries.index', compact('surgeries'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:surgeries,name',
        ]);

        Surgery::create($data);

        return back()->with('success', 'Surgery added successfully!');
    }

    public function update(Request $request, Surgery $surgery)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:surgeries,name,' . $surgery->id,
        ]);

        $surgery->update($data);

        return back()->with('success', 'Surgery updated successfully!');
    }

    public function destroy(Surgery $surgery)
    {
        // Try deleting it. If there are constraints, it will throw an exception.
        // We catch it and show a friendly error if foreign keys block it.
        try {
            $surgery->delete();
            return back()->with('success', 'Surgery deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Cannot delete this surgery. It has assigned tasks or rotas.');
        }
    }
}
