@extends('layouts.dashboard')
@section('page_title', 'Dashboard')
@section('page_sub', 'Overview of live gym metrics')

@section('content')
{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl">
        <div class="stat-card h-100">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <div class="stat-label">Total Members</div>
                    <div class="stat-value">{{ $totalUsers }}</div>
                </div>
                <div class="stat-icon" style="background:rgba(230,57,70,.12);color:var(--gym-red)">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <div class="stat-trend text-success"><i class="bi bi-arrow-up-right"></i> Registered users</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="stat-card h-100">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <div class="stat-label">Active Packages</div>
                    <div class="stat-value">{{ $activeServices }}</div>
                </div>
                <div class="stat-icon" style="background:rgba(25,135,84,.12);color:#198754">
                    <i class="bi bi-gear-fill"></i>
                </div>
            </div>
            <div class="stat-trend text-success"><i class="bi bi-check-circle"></i> Live on website</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="stat-card h-100">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <div class="stat-label">Total Trainers</div>
                    <div class="stat-value">{{ $totalTrainers }}</div>
                </div>
                <div class="stat-icon" style="background:rgba(13,110,253,.12);color:#0d6efd">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
            </div>
            <div class="stat-trend text-success"><i class="bi bi-award"></i> Active team</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="stat-card h-100">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <div class="stat-label">Total Subscriptions</div>
                    <div class="stat-value">{{ $totalBookings }}</div>
                </div>
                <div class="stat-icon" style="background:rgba(102,16,242,.12);color:#6610f2">
                    <i class="bi bi-calendar2-check-fill"></i>
                </div>
            </div>
            <div class="stat-trend text-muted"><i class="bi bi-calendar3"></i> All time</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="stat-card h-100">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <div class="stat-label">Pending Subscriptions</div>
                    <div class="stat-value">{{ $pendingBookings }}</div>
                </div>
                <div class="stat-icon" style="background:rgba(255,193,7,.15);color:#ffc107">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <div class="stat-trend {{ $pendingBookings > 0 ? 'text-warning' : 'text-success' }}">
                @if($pendingBookings > 0)
                    <i class="bi bi-exclamation-circle"></i> Awaiting review
                @else
                    <i class="bi bi-check2-all"></i> All clear!
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Recent Subscriptions & Recent Users --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-xl-7">
        <div class="panel-card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-calendar2-check me-2" style="color:var(--gym-red)"></i>Recent Subscriptions</span>
                <a href="{{ route('viewBookingList') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Name</th><th>Package</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                        @forelse ($recentBookings as $booking)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $booking->name }}</div>
                                <small class="text-muted">{{ $booking->email }}</small>
                            </td>
                            <td>{{ $booking->service?->title ?? 'N/A' }}</td>
                            <td>
                                @if($booking->status == 'approved')
                                    <span class="badge badge-approved">Approved</span>
                                @elseif($booking->status == 'rejected')
                                    <span class="badge badge-rejected">Rejected</span>
                                @else
                                    <span class="badge badge-pending">Pending</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $booking->created_at->format('M d') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No subscriptions yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-5">
        <div class="panel-card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-people me-2" style="color:var(--gym-red)"></i>Recent Members</span>
                <a href="{{ route('viewUserList') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Name</th><th>Joined</th></tr></thead>
                    <tbody>
                        @forelse ($recentUsers as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                         style="width:34px;height:34px;background:var(--gym-red);font-size:.8rem;flex-shrink:0;">
                                        {{ strtoupper(substr($user->name,0,1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold" style="font-size:.9rem">{{ $user->name }}</div>
                                        <small class="text-muted">{{ $user->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted small">{{ $user->created_at->format('M d') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="text-center text-muted py-4">No members yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="panel-card p-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-lightning-charge-fill me-2" style="color:var(--gym-red)"></i>Quick Actions</h6>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('viewServiceAddForm') }}" class="btn btn-sm btn-dark">
            <i class="bi bi-plus-circle me-1"></i> Add Package
        </a>
        <a href="{{ route('viewTrainerAddForm') }}" class="btn btn-sm btn-dark">
            <i class="bi bi-person-plus me-1"></i> Add Trainer
        </a>
        <a href="{{ route('viewTrainerList') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-people-fill me-1"></i> Manage Trainers
        </a>
        <a href="{{ route('viewBookingList') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-calendar2-check me-1"></i> Manage Subscriptions
        </a>
        <a href="{{ route('viewUserList') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-people me-1"></i> View Members
        </a>
        <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-box-arrow-up-right me-1"></i> View Website
        </a>
    </div>
</div>
@endsection
