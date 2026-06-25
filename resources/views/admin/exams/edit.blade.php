@extends('layouts.admin')

@section('title','Edit Exam')
@section('page-title','Edit Exam')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Edit Exam</h3>
        <small class="text-muted">Dashboard / Exams / Edit</small>
    </div>

    <a href="{{ route('admin.exams') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('admin.exams.update', $exam->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">Exam Title</label>
                <input type="text"
                       name="title"
                       value="{{ old('title', $exam->title) }}"
                       class="form-control @error('title') is-invalid @enderror">

                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description"
                          rows="3"
                          class="form-control">{{ old('description', $exam->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Duration (Minutes)</label>
                <input type="number"
                       name="duration"
                       value="{{ old('duration', $exam->duration) }}"
                       class="form-control @error('duration') is-invalid @enderror">

                @error('duration')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="1" {{ old('status', $exam->status) == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('status', $exam->status) == 0 ? 'selected' : '' }}>Inactive</option>
                </select>

                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-warning">
                <i class="fa-solid fa-pen"></i> Update Exam
            </button>

        </form>

    </div>
</div>

@endsection