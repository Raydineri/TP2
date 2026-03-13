<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
// SELECT * FROM tasks ORDER BY created_at DESC
    public function index()
    {
        $tasks = Task::latest()->get();
        return view('tasks.index', compact('tasks'));
    }


    /**
     * Show the form for creating a new resource.
     */
// Afficher le formulaire de création
    public function create()
    {
        return view('tasks.create');
    }


    /**
     * Store a newly created resource in storage.
     */
// INSERT INTO tasks (title, description) VALUES (?, ?)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3|max:255',
            'description' => 'nullable|max:1000',
        ]);
        Task::create($request->only(['title', 'description']));
        return redirect()->route('tasks.index')
            ->with('success', 'Tâche créée !');
    }


    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        //
    }
}
