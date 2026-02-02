<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Task;

class TaskController extends Controller
{
    // Show all tasks of the logged-in user
    public function index()
    {
        $tasks = auth()->user()
            ->tasks()
            ->latest()
            ->get();

        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'max:255'],
        ]);

        Task::create([
            'title' => $request->title,
            'user_id' => auth()->id(),
        ]);

        return back();
    }

    public function update(\App\Models\Task $task)
        {
            abort_if($task->user_id !== auth()->id(), 403);

            $task->update([
                'completed' => ! $task->completed,
            ]);

            return back();
        }

    public function destroy(\App\Models\Task $task)
        {
            abort_if($task->user_id !== auth()->id(), 403);

            $task->delete();

            return back();
        }



}
