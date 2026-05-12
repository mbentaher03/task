@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')

{{-- WELCOME BANNER --}}
<div class="welcome-banner">
    <h2>👋 Bonjour, {{ auth()->user()->name }} !</h2>
    <p>Bienvenue sur votre tableau de bord. Voici un apercu de l'activite.</p>
    <img src="{{ asset('images/illustration1.png') }}" alt=""
         class="banner-illustration d-none d-lg-block">
</div>

{{-- STATS --}}
<div class="row mb-4 g-4">
    <div class="col-md-4">
        <a href="{{ route('admin.members') }}" class="text-decoration-none">
            <div class="stat-card stat-danger">
                <div class="stat-number">{{ $stats['total_users'] }}</div>
                <div class="stat-label">Utilisateurs</div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.messages') }}" class="text-decoration-none">
            <div class="stat-card stat-warning">
                <div class="stat-number">{{ $stats['total_messages'] }}</div>
                <div class="stat-label">Messages</div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.tasks') }}" class="text-decoration-none">
            <div class="stat-card stat-success">
                <div class="stat-number">{{ $stats['total_tasks'] }}</div>
                <div class="stat-label">Taches</div>
            </div>
        </a>
    </div>
</div>

{{-- CHARTS --}}
<div class="row mb-4 g-4">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header pt-3 fw-bold">Taches par statut</div>
            <div class="card-body">
                <canvas id="taskChart" height="220"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card">
            <div class="card-header pt-3 fw-bold">Messages par jour</div>
            <div class="card-body">
                <canvas id="messageChart" height="220"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- RECENT TASKS + TOP USERS --}}
<div class="row g-4">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header pt-3 fw-bold d-flex justify-content-between align-items-center">
                Taches recentes
                <a href="{{ route('admin.tasks') }}" class="btn btn-sm btn-dark">Voir tout</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Tache</th>
                            <th>Assigne a</th>
                            <th>Statut</th>
                            <th>Priorite</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentTasks as $task)
                        <tr>
                            <td><strong>{{ $task->title }}</strong></td>
                            <td><small>{{ $task->assignee->name ?? '-' }}</small></td>
                            <td>
                                <span class="badge bg-{{
                                    $task->status==='done'        ? 'success' :
                                    ($task->status==='in_progress'? 'warning'  : 'secondary')
                                }}">{{ $task->status }}</span>
                            </td>
                            <td>
                                <span class="badge bg-{{
                                    $task->priority==='high'   ? 'danger' :
                                    ($task->priority==='medium' ? 'warning' : 'info')
                                }}">{{ $task->priority }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card">
            <div class="card-header pt-3 fw-bold">Top membres actifs</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr><th>#</th><th>Nom</th><th>Messages</th></tr>
                    </thead>
                    <tbody>
                        @foreach($topUsers as $i => $user)
                        <tr>
                            <td>
                                <span style="display:inline-flex;align-items:center;justify-content:center;
                                    width:24px;height:24px;border-radius:50%;font-size:11px;font-weight:700;
                                    background:{{ $i===0 ? 'var(--accent)' : ($i===1 ? 'var(--primary)' : '#e0e0e0') }};
                                    color:{{ $i<2 ? '#fff' : '#666' }}">
                                    {{ $i + 1 }}
                                </span>
                            </td>
                            <td>{{ $user->name }}</td>
                            <td><span class="badge bg-primary">{{ $user->messages_count }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('taskChart'), {
    type: 'doughnut',
    data: {
        labels: ['A faire', 'En cours', 'Termine'],
        datasets: [{
            data: [
                {{ $tasksByStatus['todo'] ?? 0 }},
                {{ $tasksByStatus['in_progress'] ?? 0 }},
                {{ $tasksByStatus['done'] ?? 0 }}
            ],
            backgroundColor: ['#e74c3c','#F7AD19','#27ae60'],
            borderWidth: 0
        }]
    },
    options: {
        cutout: '65%',
        plugins: { legend: { position:'bottom', labels: { padding:16, font: { family:'Inter' } } } }
    }
});

new Chart(document.getElementById('messageChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($messagesByDay->pluck('date')) !!},
        datasets: [{
            label: 'Messages',
            data: {!! json_encode($messagesByDay->pluck('total')) !!},
            borderColor: '#429EBD',
            backgroundColor: 'rgba(66,158,189,0.08)',
            borderWidth: 2.5,
            tension: 0.4, fill: true,
            pointRadius: 4,
            pointBackgroundColor: '#429EBD'
        }]
    },
    options: {
        scales: {
            y: { beginAtZero: true, grid: { color: 'rgba(5,63,92,0.04)' } },
            x: { grid: { display: false } }
        },
        plugins: { legend: { labels: { font: { family:'Inter' } } } }
    }
});
</script>
@endsection