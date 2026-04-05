@extends('layouts.main')

@section('title', 'Tasks')


@section('main_content')
<div class="container-fluid bg-light min-vh-100 py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                
                <div class="card-header bg-primary text-white py-3 border-0">
                    <h4 class="mb-0 fw-bold">
                        <i class="fas fa-plus-circle me-2"></i>Create New Task
                    </h4>
                </div>

                <div class="card-body p-4 bg-white">
                    <form action="{{ route('tasks.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">Task Title</label>
                            <input type="text" name="title" class="form-control bg-light @error('title') is-invalid @enderror" 
                                   placeholder="What needs to be done?" required value="{{ old('title') }}">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">Category</label>
                            <select name="category_id" class="form-select bg-light @error('category_id') is-invalid @enderror" required>
                                <option value="" selected disabled>Choose a category...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-secondary small fw-bold">Description (Optional)</label>
                            <textarea name="description" class="form-control bg-light" rows="4" 
                                      placeholder="Add some details about this task...">{{ old('description') }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm">
                                <i class="fas fa-save me-2"></i>Save Task
                            </button>
                            <a href="{{ route('tasks.index') }}" class="btn btn-light border px-4 text-secondary shadow-sm">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection