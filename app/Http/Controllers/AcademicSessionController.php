<?php


namespace App\Http\Controllers;

use App\Models\AcademicSession;
use Illuminate\Http\Request;

class AcademicSessionController extends Controller
{
    public function create()
    {
        return view('admin.academic_sessions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:academic_sessions,name',
            'is_active' => 'nullable|boolean',
        ]);

        // enforce single active session
        if ($request->is_active) {
            AcademicSession::where('is_active', true)
                ->update(['is_active' => false]);
        }

        AcademicSession::create([
            'name' => $request->name,
            'is_active' => $request->is_active ?? false,
        ]);

        return redirect()->back()->with('success', 'Academic session created successfully');
    }
    public function index()
    {
        $sessions = AcademicSession::with('semesters')->latest()->get();

        return view('admin.sessions.index', compact('sessions'));
    }
}
