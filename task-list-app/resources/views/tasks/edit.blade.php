@extends('layouts.app')

@section('content')
    <h1>Edit Task</h1>

    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $task->title) }}" required>
            @error('title')
                <div class="alert-error" style="margin-top: 6px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4">{{ old('description', $task->description) }}</textarea>
            @error('description')
                <div class="alert-error" style="margin-top: 6px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label>
                <input type="checkbox" name="is_completed" value="1" @checked(old('is_completed', $task->is_completed))>
                Mark as completed
            </label>
            @error('is_completed')
                <div class="alert-error" style="margin-top: 6px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Update Task</button>
            <a href="{{ route('tasks.index') }}" class="btn">Cancel</a>
        </div>
    </form>
@endsection
