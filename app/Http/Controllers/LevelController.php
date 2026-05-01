<?php

namespace App\Http\Controllers;

use App\Models\Level;
use Illuminate\Http\Request;

class LevelController extends Controller
{
    // Show create page
    public function create()
    {
        $levels = Level::latest()->get();
        return view('admin.levels.create', compact('levels'));
    }

    // Store level
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:levels,name'
        ]);

        Level::create([
            'name' => $request->name
        ]);

     return redirect()->route('admin.levels.index')
    ->with('success', 'Level created successfully');
    }

    // List levels page
    public function index()
    {
        $levels = Level::latest()->get();
        return view('admin.levels.index', compact('levels'));
    }

    // Delete level
    public function destroy(Level $level)
    {
        $level->delete();

        return redirect()->route('admin.levels.index')
            ->with('success', 'Level deleted successfully');
    }
}