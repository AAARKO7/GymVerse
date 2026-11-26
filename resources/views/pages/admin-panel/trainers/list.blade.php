@extends('layouts.dashboard')
@section('page_title', 'Trainer List')
@section('page_sub', 'Manage all expert gym trainers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">{{ $data->count() }} trainer(s) total</span>
    <a href="{{ route('viewTrainerAddForm') }}" class="btn btn-danger btn-sm">
        <i class="bi bi-person-plus me-1"></i> Add New
    </a>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Bio/Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $trainer)
                <tr>
                    <td class="text-muted small">{{ $loop->iteration }}</td>
                    <td>
                        <img src="{{ $trainer->image_url }}" alt="{{ $trainer->name }}"
                             style="width:52px;height:52px;object-fit:cover;border-radius:8px;border: 1px solid rgba(255,255,255,.1);">
                    </td>
                    <td class="fw-semibold">{{ $trainer->name }}</td>
                    <td class="text-muted small" style="max-width:300px">
                        {{ Str::limit($trainer->description, 100) }}
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('viewTrainerEditForm', $trainer->id) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="{{ route('deleteTrainer', $trainer->id) }}"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete trainer \'{{ $trainer->name }}\'? This cannot be undone.')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="bi bi-people fs-1 d-block mb-2"></i>
                        No trainers registered yet. <a href="{{ route('viewTrainerAddForm') }}">Add the first trainer!</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
