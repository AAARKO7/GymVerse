@extends('layouts.dashboard')
@section('page_title', 'Add Package')
@section('page_sub', 'Add a new subscription package to the website')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="panel-card p-4">
            <form action="{{ route('storeService') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Package Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                           placeholder="e.g. Morning Yoga, Weight Training..."
                           value="{{ old('title') }}">
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Image URL <span class="text-danger">*</span></label>
                    <input type="text" name="image_url" class="form-control {{ $errors->has('image_url') ? 'is-invalid' : '' }}"
                           placeholder="e.g. /site/img/yoga.jpg or https://..."
                           value="{{ old('image_url') }}">
                    @error('image_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">Enter a URL to an image. Use images from <code>/site/img/</code> or any external URL.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Price ($) <span class="text-danger">*</span></label>
                    <input type="number" name="price" step="0.01" class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}"
                           placeholder="e.g. 49.00"
                           value="{{ old('price') }}">
                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                    <textarea name="short_description" rows="4"
                              class="form-control {{ $errors->has('short_description') ? 'is-invalid' : '' }}"
                              placeholder="Describe this subscription package...">{{ old('short_description') }}</textarea>
                    @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-plus-circle me-1"></i> Add Package
                    </button>
                    <a href="{{ route('viewServiceList') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
