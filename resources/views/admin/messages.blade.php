@extends('layouts.admin')
@section('title', 'Messages')
@section('content')

<div class="page-title">💬 Messages</div>

<div class="card" style="height:78vh;display:flex;flex-direction:column">

    <div class="card-header pt-3 fw-bold">
        Discussion generale
    </div>

    <div id="messages-container"
         class="flex-grow-1 overflow-auto p-3"
         style="background:var(--bg)">
        @forelse($messages as $message)
        <div class="mb-3 d-flex {{ $message->sender_id === auth()->id() ? 'justify-content-end' : '' }}">
            <div class="p-3 rounded-3 shadow-sm"
                 style="max-width:65%;
                        {{ $message->sender_id===auth()->id()
                            ? 'background:linear-gradient(135deg,#053F5C,#429EBD);color:#fff'
                            : 'background:#fff;color:#1a2a3a;border:1px solid rgba(5,63,92,0.06)' }}">
                <div class="d-flex justify-content-between gap-3 mb-1">
                    <small class="fw-bold">
                        {{ $message->sender_id===auth()->id() ? 'Moi' : $message->sender->name }}
                    </small>
                    <small style="opacity:.6">{{ $message->created_at->format('H:i') }}</small>
                </div>
                @if($message->tag)
                    <span class="badge bg-warning mb-1">{{ $message->tag }}</span>
                @endif
                @if($message->content)
                    <p class="mb-0">{{ $message->content }}</p>
                @endif
                @if($message->type==='image' && $message->media_url)
                    <img src="{{ asset('storage/'.$message->media_url) }}"
                         class="img-fluid rounded mt-1" style="max-height:200px">
                @endif
            </div>
        </div>
        @empty
        <div class="text-center text-muted py-5">Aucun message.</div>
        @endforelse
    </div>

    <div class="card-footer bg-white border-0 pb-3">
        <form method="POST" action="{{ route('messages.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="d-flex gap-2 mb-2">
                <select name="tag" class="form-select form-select-sm w-auto">
                    <option value="">Pas de tag</option>
                    <option value="@urgent">@urgent</option>
                    <option value="@fini">@fini</option>
                    <option value="@question">@question</option>
                </select>
                <label class="btn btn-sm btn-outline-secondary mb-0">
                    📎 <input type="file" name="media" class="d-none">
                </label>
            </div>
            <div class="input-group">
                <input type="text" name="content" class="form-control" placeholder="Ecrire un message...">
                <button class="btn btn-dark">Envoyer</button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
    const container = document.getElementById('messages-container');
    if (container) container.scrollTop = container.scrollHeight;

    let lastId = {{ $messages->last() ? $messages->last()->id : 0 }};
    setInterval(function() {
        fetch('{{ route("messages.poll") }}?since=' + lastId)
            .then(r => r.json())
            .then(msgs => {
                msgs.forEach(m => {
                    lastId = Math.max(lastId, m.id);
                    const isMe = {{ auth()->id() }} === m.sender_id;
                    const div = document.createElement('div');
                    div.className = 'mb-3 d-flex' + (isMe ? ' justify-content-end' : '');
                    let html = '<div class="p-3 rounded-3 shadow-sm" style="max-width:65%;' +
                        (isMe ? 'background:linear-gradient(135deg,#053F5C,#429EBD);color:#fff'
                              : 'background:#fff;color:#1a2a3a;border:1px solid rgba(5,63,92,0.06)') + '">';
                    html += '<small class="fw-bold">' + (isMe ? 'Moi' : m.sender) + '</small>';
                    html += '<small style="opacity:.6;margin-left:8px">' + m.time + '</small>';
                    if (m.content) html += '<p class="mb-0 mt-1">' + m.content + '</p>';
                    html += '</div>';
                    div.innerHTML = html;
                    container.appendChild(div);
                    container.scrollTop = container.scrollHeight;
                });
            });
    }, 5000);
</script>
@endsection