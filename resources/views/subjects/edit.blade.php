@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Subject</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('subjects.update', $subject) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="subject_code" class="form-label">Subject Code</label>
                    <input type="text" class="form-control @error('subject_code') is-invalid @enderror" 
                           id="subject_code" name="subject_code" value="{{ old('subject_code', $subject->subject_code) }}" required>
                    @error('subject_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="subject_name" class="form-label">Subject Name</label>
                    <input type="text" class="form-control @error('subject_name') is-invalid @enderror" 
                           id="subject_name" name="subject_name" value="{{ old('subject_name', $subject->subject_name) }}" required>
                    @error('subject_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="3">{{ old('description', $subject->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="units" class="form-label">Units</label>
                    <input type="number" class="form-control @error('units') is-invalid @enderror" 
                           id="units" name="units" value="{{ old('units', $subject->units) }}" min="1" max="10" required>
                    @error('units')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="professor_id" class="form-label">Professor</label>
                    <select class="form-control @error('professor_id') is-invalid @enderror" 
                            id="professor_id" name="professor_id" required>
                        <option value="">Select Professor</option>
                        @foreach($professors as $professor)
                            <option value="{{ $professor->id }}" 
                                {{ old('professor_id', $subject->professor_id) == $professor->id ? 'selected' : '' }}>
                                {{ $professor->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('professor_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Subject</button>
                    <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection