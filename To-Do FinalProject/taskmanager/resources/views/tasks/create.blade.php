@extends('layouts.app')

@section('title', 'New Task')

@push('styles')
<style>
    .form-card { max-width: 600px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .form-actions { display: flex; gap: 0.75rem; margin-top: 1.5rem; }
    @media (max-width: 500px) { .form-row { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<h1>Create New Task</h1>
<p class="subtitle">Fill in the details below to add a task to your workspace.</p>

<div class="card form-card">
    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf

        <div class="form-group">
            <label for="title">Task Title <span style="color:var(--red)">*</span></label>
            <input type="text" id="title" name="title"
                   value="{{ old('title') }}"
                   placeholder="e.g. Finish the Laravel assignment"
                   autofocus>
            @error('title')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description <span style="color:var(--text-muted)">(optional)</span></label>
            <textarea id="description" name="description"
                      placeholder="Add any notes or details...">{{ old('description') }}</textarea>
            @error('description')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="category_id">Category <span style="color:var(--red)">*</span></label>
                <select id="category_id" name="category_id">
                    <option value="">Select a category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="due_date">Due Date <span style="color:var(--red)">*</span></label>
                <input type="date" id="due_date" name="due_date"
                       value="{{ old('due_date') }}"
                       min="{{ now()->toDateString() }}">
                @error('due_date')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Create Task</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
