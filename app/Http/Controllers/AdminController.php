<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Message;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // DASHBOARD
    public function index()
    {
        $stats = [
            'total_users'    => User::count(),
            'total_messages' => Message::count(),
            'total_tasks'    => Task::count(),
        ];

        $tasksByStatus = Task::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $messagesByDay = Message::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as total')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topUsers = User::withCount('messages')
            ->orderByDesc('messages_count')
            ->limit(5)
            ->get();

        $recentTasks = Task::with(['assignee'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.index', compact(
            'stats', 'tasksByStatus', 'messagesByDay', 'topUsers', 'recentTasks'
        ));
    }

    // TASKS PAGE
    public function tasks(Request $request)
    {
        $query = Task::with(['assignee']);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('user_id')) {
            $query->where('assigned_to', $request->user_id);
        }

        $tasks   = $query->latest()->get();
        $members = User::whereIn('role', ['member', 'vicepresident'])->get();
        $vps     = User::where('role', 'vicepresident')->get();

        return view('admin.tasks', compact('tasks', 'members', 'vps'));
    }

    // MEMBERS PAGE
    public function members(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->get();

        return view('admin.members', compact('users'));
    }

    // MESSAGES PAGE
    public function messages(Request $request)
    {
        $messages = Message::with('sender')
            ->orderBy('created_at')
            ->get();

        return view('admin.messages', compact('messages'));
    }

    // PROFILE PAGE
    public function profile()
    {
        return view('admin.profile', ['user' => auth()->user()]);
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

    // UPDATE ROLE — fixed version
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role'       => 'required|in:president,vicepresident,member',
            'department' => 'nullable|in:Finance,RH,Marketing,Production,BD',
        ]);

        DB::table('users')->where('id', $user->id)->update([
            'role'       => $request->role,
            'department' => $request->department,
        ]);

        return back()->with('success', $user->name . ' est maintenant ' . $request->role . '. Il doit se reconnecter.');
    }

    // STORE NEW USER
    public function storeUser(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:8',
            'role'       => 'required|in:president,vicepresident,member',
            'department' => 'nullable|in:Finance,RH,Marketing,Production,BD',
        ]);

        User::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => $request->role,
            'department' => $request->department,
        ]);

        return back()->with('success', $request->name . ' a ete ajoute avec succes!');
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        DB::table('users')->where('id', $user->id)->delete();

        return back()->with('success', $user->name . ' a ete supprime.');
    }
}