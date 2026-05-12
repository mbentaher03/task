<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $skillsList = $user->skills ? json_decode($user->skills, true) : [];
        return view('profile.edit', compact('user', 'skillsList'));
    }
    
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'display_name' => 'required|string|max:50',
            'skills' => 'nullable|array',
            'avatar' => 'nullable|image|max:2048'
        ]);
        
        $user->display_name = $request->display_name;
        
        if ($request->has('skills')) {
            $user->skills = json_encode($request->skills);
        }
        
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar_url = $path;
        }
        
        $user->save();
        
        return redirect()->route('profile.edit')->with('success', 'Profil mis à jour');
    }
}