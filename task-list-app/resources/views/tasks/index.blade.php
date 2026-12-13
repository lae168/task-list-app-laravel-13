@extends('layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h1>Tasks</h1>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ New Task</a>
    </div>

    @if ($tasks->isEmpty())
        <p>No tasks yet. Click <strong>+ New Task</strong> to add your first one.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                    <tr>
                        <td>{{ $task->is_completed ? 'Done' : 'Pending' }}</td>
                        <td class="{{ $task->is_completed ? 'done' : '' }}">{{ $task->title }}</td>
                        <td>{{ $task->description ?? '—' }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary">Edit</a>

                                <form action="{{ route('tasks.delete', $task) }}" method="POST" onsubmit="return confirm('Delete this task?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
