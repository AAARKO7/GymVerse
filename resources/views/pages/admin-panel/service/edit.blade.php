@extends('layouts.dashboard')
@section('page_title', 'Edit Package')
@section('page_sub', 'Update an existing subscription package')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="panel-card p-4">
            <form action="{{ route('editService') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $service->id }}">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Package Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                           value="{{ old('title', $service->title) }}">
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Image URL <span class="text-danger">*</span></label>
                    <input type="text" name="image_url" class="form-control {{ $errors->has('image_url') ? 'is-invalid' : '' }}"
                           value="{{ old('image_url', $service->image_url) }}">
                    @error('image_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @if($service->image_url)
                        <div class="mt-2">
                            <img src="{{ $service->image_url }}" alt="Preview" style="height:80px;object-fit:cover;border-radius:8px;">
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Price ($) <span class="text-danger">*</span></label>
                    <input type="number" name="price" step="0.01" class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}"
                           value="{{ old('price', $service->price) }}">
                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                    <textarea name="short_description" rows="4"
                              class="form-control {{ $errors->has('short_description') ? 'is-invalid' : '' }}">{{ old('short_description', $service->description) }}</textarea>
                    @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="isActive" name="isActive"
                               {{ $service->isActive ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="isActive">
                            Active — show on website
                        </label>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-pencil-square me-1"></i> Update Package
                    </button>
                    <a href="{{ route('viewServiceList') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
