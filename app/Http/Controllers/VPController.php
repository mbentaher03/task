<?php
namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class VPController extends Controller
{
    // DASHBOARD
    public function index(Request $request)
    {
        $query = Task::where('assigned_to', auth()->id());

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $myTasks = $query->latest()->get();
        $myDepartment = auth()->user()->department;
        $members = User::where('role', 'member')
            ->where('department', $myDepartment)
            ->get();

        $tasksByStatus = [
            'todo'        => Task::where('assigned_to', auth()->id())->where('status', 'todo')->count(),
            'in_progress' => Task::where('assigned_to', auth()->id())->where('status', 'in_progress')->count(),
            'done'        => Task::where('assigned_to', auth()->id())->where('status', 'done')->count(),
        ];

        return view('vp.dashboard', compact('myTasks', 'members', 'tasksByStatus'));
    }

    // MESSAGES — global chat
    public function messages(Request $request)
    {
        $messages = Message::with('sender')
            ->orderBy('created_at')
            ->get();

        return view('vp.messages', compact('messages'));
    }

    // TASKS RECEIVED — from admin
    public function tasksReceived(Request $request)
    {
        $query = Task::where('assigned_to', auth()->id());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('due_date')) {
            $query->whereDate('due_date', $request->due_date);
        }

        $tasks = $query->latest()->get();

        return view('vp.tasks-received', compact('tasks'));
    }

    // TASKS ASSIGN — to members in same department
    public function tasksAssign(Request $request)
    {
        $myDepartment = auth()->user()->department;
        $members = User::where('role', 'member')
            ->where('department', $myDepartment)
            ->get();

        // Tasks assigned by this VP to members in their department
        $assignedTasks = Task::with(['assignee'])
            ->whereHas('assignee', function($q) use ($myDepartment) {
                $q->where('role', 'member')
                  ->where('department', $myDepartment);
            })
            ->latest()
            ->get();

        return view('vp.tasks-assign', compact('members', 'assignedTasks'));
    }

    // PROFILE
    public function profile()
    {
        return view('vp.profile', ['user' => auth()->user()]);
    }

    // UPDATE PROFILE
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'age'        => 'nullable|integer|min:16|max:100',
            'phone'      => 'nullable|string|max:20',
            'department' => 'nullable|string|max:100',
            'email'      => 'required|email|unique:users,email,' . auth()->id(),
        ]);

        DB::table('users')->where('id', auth()->id())->update([
            'name'       => $request->name,
            'age'        => $request->age,
            'phone'      => $request->phone,
            'department' => $request->department,
            'email'      => $request->email,
        ]);

        return back()->with('success', 'Profil mis a jour!');
    }

    // UPDATE PASSWORD
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->with('error', 'Mot de passe actuel incorrect.');
        }

        DB::table('users')->where('id', auth()->id())
            ->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Mot de passe change!');
    }
}