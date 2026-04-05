@extends('layouts.main')

@section('title', 'Tasks')


@section('main_content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fas fa-list-check text-primary"></i> My Tasks</h2>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus"></i> Add New Task
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Task Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tasks as $task)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $task->title }}</div>
                            <small class="text-muted">{{ Str::limit($task->description, 50) }}</small>
                        </td>
                        <td>
                            
                            <span class="badge rounded-pill" style="background-color: {{ $task->category->color }}; color: #fff;">
                                {{ $task->category->name }}
                            </span>
                        </td>
                        <td>
                            @if($task->status == 'completed')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Completed</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Pending</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group shadow-sm">
                                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                 
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Archive this task?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <br>
    {{ $tasks->links() }}
</div>
@endsection