@extends('layouts.dashboard')
@section('page_title', 'Edit Trainer')
@section('page_sub', 'Modify details for an existing trainer')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="panel-card p-4">
            <form action="{{ route('editTrainer') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $trainer->id }}">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Trainer Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                           value="{{ old('name', $trainer->name) }}">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Photo URL / Path <span class="text-danger">*</span></label>
                    <input type="text" name="image_url" class="form-control {{ $errors->has('image_url') ? 'is-invalid' : '' }}"
                           value="{{ old('image_url', $trainer->image_url) }}">
                    @error('image_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @if($trainer->image_url)
                        <div class="mt-2">
                            <img src="{{ $trainer->image_url }}" alt="Preview" style="height:80px;width:80px;object-fit:cover;border-radius:50%;border: 1px solid rgba(255,255,255,.1);">
                        </div>
                    @endif
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Bio / Description <span class="text-danger">*</span></label>
                    <textarea name="description" rows="4"
                              class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}">{{ old('description', $trainer->description) }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-pencil-square me-1"></i> Update Trainer
                    </button>
                    <a href="{{ route('viewTrainerList') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
