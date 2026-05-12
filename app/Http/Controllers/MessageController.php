<?php
namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MessageController extends Controller
{
    // Send a message (text or image/file)
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'nullable|string|max:1000',
            'media'   => 'nullable|file|max:5120', // 5MB max
            'tag'     => 'nullable|in:@urgent,@fini,@question',
        ]);

        $type     = 'text';
        $mediaUrl = null;
        $mediaName = null;
        $mediaSizeKb = null;

        // Handle file/image upload
        if ($request->hasFile('media')) {
            $file        = $request->file('media');
            $mediaName   = $file->getClientOriginalName();
            $mediaSizeKb = round($file->getSize() / 1024);
            $mediaUrl    = $file->store('messages', 'public');
            $type        = str_starts_with($file->getMimeType(), 'image/') ? 'image' : 'file';
        }

        // Must have content OR a file
        if (!$request->filled('content') && !$mediaUrl) {
            return back()->with('error', 'Ecrivez un message ou joignez un fichier.');
        }

        Message::create([
            'sender_id'     => auth()->id(),
            'content'       => $request->content,
            'type'          => $type,
            'media_url'     => $mediaUrl,
            'media_name'    => $mediaName,
            'media_size_kb' => $mediaSizeKb,
            'is_pinned'     => false,
            'tag'           => $request->tag,
        ]);

        return back();
    }

    // Pin/unpin a message (VP and President only)
    public function pin(Message $message)
    {
        $message->update(['is_pinned' => !$message->is_pinned]);
        return back()->with('success', $message->is_pinned ? 'Message epingle!' : 'Message desepingle!');
    }

    // Poll for new messages (for auto-refresh)
    public function poll(Request $request)
    {
        $since = $request->query('since', 0);

        $messages = Message::with('sender')
            ->where('id', '>', $since)
            ->orderBy('created_at')
            ->get()
            ->map(function ($m) {
                return [
                    'id'         => $m->id,
                    'sender'     => $m->sender->name,
                    'sender_id'  => $m->sender_id,
                    'content'    => $m->content,
                    'type'       => $m->type,
                    'media_url'  => $m->media_url ? asset('storage/' . $m->media_url) : null,
                    'media_name' => $m->media_name,
                    'tag'        => $m->tag,
                    'is_pinned'  => $m->is_pinned,
                    'time'       => $m->created_at->format('H:i'),
                ];
            });

        return response()->json($messages);
    }

    // Delete a message
    public function destroy(Message $message)
    {
        if ($message->sender_id !== auth()->id() &&
            !in_array(auth()->user()->role, ['president', 'vicepresident'])) {
            abort(403);
        }

        if ($message->media_url) {
            Storage::disk('public')->delete($message->media_url);
        }

        $message->delete();
        return back()->with('success', 'Message supprime!');
    }
}