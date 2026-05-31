@extends('layouts.app')

@section('title', 'Edit Task')

@push('styles')
<style>
    .form-card { max-width: 600px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .form-actions { display: flex; gap: 0.75rem; margin-top: 1.5rem; flex-wrap: wrap; }
    @media (max-width: 500px) { .form-row { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<h1>Edit Task</h1>
<p class="subtitle">Update the details for "{{ $task->title }}"</p>

<div class="card form-card">
    <form method="POST" action="{{ route('tasks.update', $task) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Task Title <span style="color:var(--red)">*</span></label>
            <input type="text" id="title" name="title"
                   value="{{ old('title', $task->title) }}"
                   autofocus>
            @error('title')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description <span style="color:var(--text-muted)">(optional)</span></label>
            <textarea id="description" name="description">{{ old('description', $task->description) }}</textarea>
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
                        <option value="{{ $cat->id }}"
                            @selected(old('category_id', $task->category_id) == $cat->id)>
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
                       value="{{ old('due_date', $task->due_date->toDateString()) }}">
                @error('due_date')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>

            {{-- Quick delete from edit page --}}
            <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                  style="margin-left:auto"
                  onsubmit="return confirm('Permanently delete this task?')">
                @csrf @method('DELETE')
                <button class="btn btn-danger">Delete Task</button>
            </form>
        </div>
    </form>
</div>
@endsection
