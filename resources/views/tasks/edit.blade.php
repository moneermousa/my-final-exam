@extends('layouts.main')

@section('title', 'Edit Task')


@section('main_content')
<div class="container-fluid bg-light min-vh-100 py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            
            <div class="mb-3">
                <a href="{{ route('tasks.index') }}" class="text-decoration-none text-secondary small fw-bold">
                    <i class="fas fa-chevron-left me-1"></i> Back to List
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                <div class="card-header bg-warning text-dark py-3 border-0 d-flex align-items-center">
                    <i class="fas fa-edit fs-4 me-2"></i>
                    <h4 class="mb-0 fw-bold">Edit Task</h4>
                </div>

                <div class="card-body p-4 bg-white">
                    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">Task Title</label>
                            <input type="text" name="title" class="form-control bg-light @error('title') is-invalid @enderror" 
                                   value="{{ old('title', $task->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">Category</label>
                            <select name="category_id" class="form-select bg-light @error('category_id') is-invalid @enderror" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ (old('category_id', $task->category_id) == $category->id) ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">Status</label>
                            <select name="status" class="form-select bg-light">
                                <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-secondary small fw-bold">Description</label>
                            <textarea name="description" class="form-control bg-light" rows="4">{{ old('description', $task->description) }}</textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-warning px-4 fw-bold shadow-sm">
                                <i class="fas fa-sync-alt me-1"></i> Update Task
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection