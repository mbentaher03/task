<?php
namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    // DASHBOARD — my tasks
    public function index(Request $request)
    {
        // My tasks stats
        $tasksByStatus = [
            'todo'        => Task::where('assigned_to', auth()->id())->where('status', 'todo')->count(),
            'in_progress' => Task::where('assigned_to', auth()->id())->where('status', 'in_progress')->count(),
            'done'        => Task::where('assigned_to', auth()->id())->where('status', 'done')->count(),
        ];

        // All tasks assigned to me
        $query = Task::with(['assignee'])
                     ->where('assigned_to', auth()->id());

        // Filter by name (assignee)
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter by date
        if ($request->filled('due_date')) {
            $query->whereDate('due_date', $request->due_date);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $allTasks = $query->latest()->get();

        return view('member.dashboard', compact(
            'tasksByStatus', 'allTasks'
        ));
    }

    // MESSAGES — global chat
    public function messages(Request $request)
    {
        $messages = Message::with('sender')
            ->orderBy('created_at')
            ->get();

        return view('member.messages', compact('messages'));
    }

    // TASKS — my own tasks only
    public function tasks(Request $request)
    {
        $query = Task::with(['assignee'])
                     ->where('assigned_to', auth()->id());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('due_date')) {
            $query->whereDate('due_date', $request->due_date);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $myTasks = $query->latest()->get();

        return view('member.tasks', compact('myTasks'));
    }

    // PROFILE — show profile
    public function profile()
    {
        return view('member.profile', ['user' => auth()->user()]);
    }

    // PROFILE — update profile
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'age'        => 'nullable|integer|min:16|max:100',
            'phone'      => 'nullable|string|max:20',
            'department' => 'nullable|string|max:100',
            'email'      => 'required|email|unique:users,email,' . auth()->id(),
        ]);

        auth()->user()->update([
            'name'       => $request->name,
            'age'        => $request->age,
            'phone'      => $request->phone,
            'department' => $request->department,
            'email'      => $request->email,
        ]);

        return back()->with('success', 'Profil mis a jour avec succes!');
    }

    // PROFILE — change password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->with('error', 'Mot de passe actuel incorrect.');
        }

        auth()->user()->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Mot de passe change avec succes!');
    }
}