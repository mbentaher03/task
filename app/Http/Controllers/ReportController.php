<?php
namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // 1. Requête SQL brute (équivalent Doctrine SQL)
    public function mostActiveUsers()
    {
        $sql = "SELECT u.name, COUNT(m.id) as message_count 
                FROM users u 
                INNER JOIN messages m ON m.sender_id = u.id 
                GROUP BY u.id, u.name 
                ORDER BY message_count DESC 
                LIMIT 5";
        
        $activeUsers = DB::select($sql);
        return view('reports.active-users', compact('activeUsers'));
    }
    
    // 2. Query Builder Laravel (équivalent Query Builder Symfony)
    public function mostPinnedMessages()
    {
        $pinnedStats = DB::table('messages')
            ->select('sender_id', DB::raw('COUNT(*) as pinned_count'))
            ->where('is_pinned', true)
            ->groupBy('sender_id')
            ->orderBy('pinned_count', 'DESC')
            ->get();
            
        return $pinnedStats;
    }
    
    // 3. Eloquent — global stats
    public function progressReport()
    {
        $report = [
            'total_messages' => Message::count(),
            'pinned_messages' => Message::where('is_pinned', true)->count(),
            'total_users' => User::count(),
        ];
        
        return view('reports.progress', compact('report'));
    }
    
    // 4. Recherche par tag (équivalent BookSearch du TP4)
    public function searchByTag(Request $request)
    {
        $tag = $request->input('tag');
        
        $messages = Message::with('sender')
            ->where('tag', $tag)
            ->orderBy('created_at', 'DESC')
            ->get();
            
        return view('reports.tag-search', compact('messages', 'tag'));
    }
}