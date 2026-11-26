@extends('layouts.dashboard')
@section('page_title', 'Add Trainer')
@section('page_sub', 'Add a new certified expert trainer to the team')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="panel-card p-4">
            <form action="{{ route('storeTrainer') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Trainer Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                           placeholder="e.g. John Doe, Sarah Smith..."
                           value="{{ old('name') }}">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Photo URL / Path <span class="text-danger">*</span></label>
                    <input type="text" name="image_url" class="form-control {{ $errors->has('image_url') ? 'is-invalid' : '' }}"
                           placeholder="e.g. /site/img/kabir.jpg or /site/img/Riya.jpg..."
                           value="{{ old('image_url') }}">
                    @error('image_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">Enter the local image path (like <code>/site/img/Riya.jpg</code>) or an external image URL.</div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Bio / Description <span class="text-danger">*</span></label>
                    <textarea name="description" rows="4"
                              class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                              placeholder="Describe this trainer's bio, specialties, or coaching background...">{{ old('description') }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-person-plus me-1"></i> Add Trainer
                    </button>
                    <a href="{{ route('viewTrainerList') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
