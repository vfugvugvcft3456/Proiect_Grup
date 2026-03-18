<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = \App\Models\Task::orderByDesc('created_at');
        $stare = request('stare');
        if ($stare) {
            $query->where('stare', $stare);
        }
        $tasks = $query->paginate(8)->appends(['stare' => $stare]);
        return view('tasks.index', compact('tasks', 'stare'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nume' => 'required|string|max:255',
            'descriere' => 'required|string',
            'stare' => 'required|in:În curs,Finalizată,Anulată',
        ]);
        $validated['data_modificarii'] = now();
        $task = \App\Models\Task::create($validated);
        return redirect()->route('tasks.index')->with('success', 'Activitate adăugată cu succes!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = \App\Models\Task::findOrFail($id);
        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $task = \App\Models\Task::findOrFail($id);
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nume' => 'required|string|max:255',
            'descriere' => 'required|string',
            'stare' => 'required|in:În curs,Finalizată,Anulată',
        ]);
        $validated['data_modificarii'] = now();
        $task = \App\Models\Task::findOrFail($id);
        $task->update($validated);
        return redirect()->route('tasks.index')->with('success', 'Activitate actualizată cu succes!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = \App\Models\Task::findOrFail($id);
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Activitate ștearsă cu succes!');
    }
}
