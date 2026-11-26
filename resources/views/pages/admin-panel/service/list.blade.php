@extends('layouts.dashboard')
@section('page_title', 'Package List')
@section('page_sub', 'Manage all subscription packages')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">{{ $data->count() }} package(s) total</span>
    <a href="{{ route('viewServiceAddForm') }}" class="btn btn-danger btn-sm">
        <i class="bi bi-plus-circle me-1"></i> Add New
    </a>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $service)
                <tr>
                    <td class="text-muted small">{{ $loop->iteration }}</td>
                    <td>
                        <img src="{{ $service->image_url }}" alt="{{ $service->title }}"
                             style="width:52px;height:52px;object-fit:cover;border-radius:8px;">
                    </td>
                    <td class="fw-semibold">{{ $service->title }}</td>
                    <td class="fw-bold text-danger">${{ number_format($service->price, 2) }}</td>
                    <td class="text-muted small" style="max-width:200px">
                        {{ Str::limit($service->description, 60) }}
                    </td>
                    <td>
                        @if($service->isActive)
                            <span class="badge badge-approved">Active</span>
                        @else
                            <span class="badge badge-rejected">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('viewServiceEditForm', $service->id) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="{{ route('deleteService', $service->id) }}"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete \'{{ $service->title }}\'? This cannot be undone.')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        No packages yet. <a href="{{ route('viewServiceAddForm') }}">Add the first one!</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
