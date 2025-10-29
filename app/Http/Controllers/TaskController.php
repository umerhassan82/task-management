<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::orderBy('priority')->get();
        $projects = Project::orderBy('name')->get();

        return view('tasks.index', compact('tasks', 'projects'));
    }


    public function reorder(Request $request)
    {
        $ids = $request->input('ids');
        foreach ($ids as $index => $id) {
            Task::where('id', $id)->update(['priority' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'priority' => 'nullable|integer',
        ]);

        if (!isset($data['priority'])) {
            $max = Task::max('priority') ?? 0;
            $data['priority'] = $max + 1;
        }

        if (!empty($request->input('project_id'))) {
            $data['project_id'] = $request->input('project_id');
        }

        Task::create($data);
        return redirect()->route('tasks.index');
    }

    public function destroy(Task $task)
    {
        $task->delete(); // soft delete
        return redirect()->route('tasks.index');
    }
}
