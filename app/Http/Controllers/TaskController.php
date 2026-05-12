<?php
namespace App\Http\Controllers;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|max:255',
            'description'  => 'nullable|string|max:2000',
            'assigned_to'  => 'required|exists:users,id',
            'priority'     => 'in:low,medium,high',
            'due_date'     => 'nullable|date',
        ]);

        Task::create([
            'title'        => $request->title,
            'description'  => $request->description,
            'assigned_to'  => $request->assigned_to,
            'priority'     => $request->priority ?? 'medium',
            'due_date'     => $request->due_date,
            'status'       => 'todo',
        ]);

        return back()->with('success', 'Tache assignee a ' . User::find($request->assigned_to)->name . '!');
    }

    public function index(Request $request)
    {
        $tasks = Task::with(['assignee'])->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    public function edit(Task $task)
    {
        $members = User::whereIn('role', ['member', 'vicepresident'])->get();
        return view('tasks.edit', compact('task', 'members'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title'        => 'required|max:255',
            'description'  => 'nullable|string|max:2000',
            'assigned_to'  => 'required|exists:users,id',
            'priority'     => 'in:low,medium,high',
            'status'       => 'in:todo,in_progress,done',
            'due_date'     => 'nullable|date',
        ]);

        $task->update([
            'title'        => $request->title,
            'description'  => $request->description,
            'assigned_to'  => $request->assigned_to,
            'priority'     => $request->priority,
            'status'       => $request->status,
            'due_date'     => $request->due_date,
        ]);

        return redirect()->route('admin.tasks')->with('success', 'Tache mise a jour!');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return back()->with('success', 'Tache supprimee.');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $task->update(['status' => $request->status]);
        return back()->with('success', 'Statut mis a jour!');
    }
}