@extends('layouts.app')

@section('title', 'Workspace')

@push('styles')
<style>
    .workspace-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.75rem;
    }

    .filters {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .filters select {
        width: auto;
        padding: 0.45rem 0.8rem;
        font-size: 0.85rem;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 8px;
        color: var(--text);
        cursor: pointer;
    }

    .filters .btn-sm { font-size: 0.8rem; }

    .section-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--border);
    }

    .section-header h2 { margin-bottom: 0; }

    .count-badge {
        background: var(--surface2);
        color: var(--text-muted);
        padding: 0.1rem 0.55rem;
        border-radius: 99px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .task-list { display: flex; flex-direction: column; gap: 0.75rem; }

    .task-card {
        background: var(--surface2);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        transition: border-color 0.2s;
    }

    .task-card:hover { border-color: var(--accent); }

    .task-card.overdue  { border-left: 4px solid var(--red); }
    .task-card.due-today { border-left: 4px solid var(--yellow); }
    .task-card.completed-card { opacity: 0.65; }

    .task-info { flex: 1; min-width: 0; }

    .task-title {
        font-weight: 600;
        font-size: 0.95rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .task-title.done {
        text-decoration: line-through;
        color: var(--text-muted);
    }

    .task-meta {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        margin-top: 0.35rem;
        flex-wrap: wrap;
    }

    .task-meta span { font-size: 0.78rem; color: var(--text-muted); }
    .task-meta .due-red  { color: #fca5a5; font-weight: 600; }
    .task-meta .due-yellow { color: #fcd34d; font-weight: 600; }

    .task-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-shrink: 0;
    }

    .empty-state {
        text-align: center;
        padding: 2.5rem;
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    .empty-state .emoji { font-size: 2rem; display: block; margin-bottom: 0.5rem; }

    .sections { display: grid; gap: 2rem; }

    .stats-row {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.75rem;
        flex-wrap: wrap;
    }

    .stat-card {
        flex: 1;
        min-width: 130px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1rem 1.25rem;
    }
    .stat-card .stat-num { font-size: 1.75rem; font-weight: 700; }
    .stat-card .stat-label { font-size: 0.8rem; color: var(--text-muted); margin-top: 0.1rem; }
    .stat-pending .stat-num { color: var(--accent); }
    .stat-done .stat-num { color: var(--green); }
    .stat-overdue .stat-num { color: var(--red); }
</style>
@endpush

@section('content')
<div class="workspace-header">
    <div>
        <h1>My Workspace</h1>
        <p class="subtitle" style="margin-bottom:0">{{ now()->format('l, F j, Y') }}</p>
    </div>

    <form method="GET" action="{{ route('tasks.index') }}" class="filters">
        <select name="category" onchange="this.form.submit()">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>

        <select name="sort" onchange="this.form.submit()">
            <option value="due_date"   @selected(request('sort', 'due_date') === 'due_date')>Sort: Due Date</option>
            <option value="title"      @selected(request('sort') === 'title')>Sort: Title</option>
            <option value="created_at" @selected(request('sort') === 'created_at')>Sort: Newest</option>
        </select>

        @if(request('category') || request('sort'))
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary btn-sm">✕ Clear</a>
        @endif
    </form>
</div>

{{-- Stats row --}}
<div class="stats-row">
    <div class="stat-card stat-pending">
        <div class="stat-num">{{ $pending->count() }}</div>
        <div class="stat-label">Pending Tasks</div>
    </div>
    <div class="stat-card stat-done">
        <div class="stat-num">{{ $completed->count() }}</div>
        <div class="stat-label">Completed</div>
    </div>
    <div class="stat-card stat-overdue">
        <div class="stat-num">{{ $pending->filter(fn($t) => $t->isOverdue())->count() }}</div>
        <div class="stat-label">Overdue</div>
    </div>
</div>

<div class="sections">
    {{-- PENDING --}}
    <div>
        <div class="section-header">
            <h2>⏳ Pending</h2>
            <span class="count-badge">{{ $pending->count() }}</span>
        </div>

        @if($pending->isEmpty())
            <div class="empty-state">
                <span class="emoji">🎉</span>
                No pending tasks. You're all caught up!
            </div>
        @else
            <div class="task-list">
                @foreach($pending as $task)
                    @php
                        $cardClass = $task->isOverdue() ? 'overdue' : ($task->isDueToday() ? 'due-today' : '');
                    @endphp
                    <div class="task-card {{ $cardClass }}">
                        <div class="task-info">
                            <div class="task-title">{{ $task->title }}</div>
                            <div class="task-meta">
                                <span class="badge" style="background: {{ $task->category->color }}">
                                    {{ $task->category->name }}
                                </span>
                                @if($task->isOverdue())
                                    <span class="due-red">⚠ Overdue · {{ $task->due_date->format('M j') }}</span>
                                @elseif($task->isDueToday())
                                    <span class="due-yellow">🔔 Due Today</span>
                                @else
                                    <span>📅 {{ $task->due_date->format('M j, Y') }}</span>
                                @endif
                                @if($task->description)
                                    <span>· {{ Str::limit($task->description, 50) }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="task-actions">
                            {{-- Toggle to completed --}}
                            <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-success btn-sm" title="Mark as completed">✓ Done</button>
                            </form>
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary btn-sm">✏</a>
                            <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                                  onsubmit="return confirm('Delete this task?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">🗑</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- COMPLETED --}}
    <div>
        <div class="section-header">
            <h2>✅ Completed</h2>
            <span class="count-badge">{{ $completed->count() }}</span>
        </div>

        @if($completed->isEmpty())
            <div class="empty-state">
                <span class="emoji">📝</span>
                No completed tasks yet. Get to work!
            </div>
        @else
            <div class="task-list">
                @foreach($completed as $task)
                    <div class="task-card completed-card">
                        <div class="task-info">
                            <div class="task-title done">{{ $task->title }}</div>
                            <div class="task-meta">
                                <span class="badge" style="background: {{ $task->category->color }}">
                                    {{ $task->category->name }}
                                </span>
                                <span>📅 {{ $task->due_date->format('M j, Y') }}</span>
                            </div>
                        </div>
                        <div class="task-actions">
                            {{-- Toggle back to pending --}}
                            <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-secondary btn-sm" title="Move back to pending">↩ Undo</button>
                            </form>
                            <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                                  onsubmit="return confirm('Delete this task?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">🗑</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
