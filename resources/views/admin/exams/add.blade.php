@extends('layouts.admin')

@section('title','Add Exam')
@section('page-title','Add Exam')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Add Exam</h3>
        <small class="text-muted">Dashboard / Exams / Add</small>
    </div>

    <a href="{{ route('admin.exams') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('admin.exams.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">Exam Title</label>
                <input type="text"
                       name="title"
                       value="{{ old('title') }}"
                       class="form-control @error('title') is-invalid @enderror"
                       placeholder="Enter exam title">

                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description"
                          rows="3"
                          class="form-control"
                          placeholder="Enter description">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Duration (Minutes)</label>
                <input type="number"
                       name="duration"
                       value="{{ old('duration') }}"
                       class="form-control @error('duration') is-invalid @enderror"
                       placeholder="Enter duration in minutes">

                @error('duration')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="">Select Status</option>
                    <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                </select>

                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-success">
                <i class="fa-solid fa-floppy-disk"></i> Save Exam
            </button>

        </form>

    </div>
</div>

@endsection