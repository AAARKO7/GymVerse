@extends('layouts.dashboard')
@section('page_title', 'Subscription Management')
@section('page_sub', 'Review and manage all member subscriptions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">{{ $bookings->count() }} subscription(s) total</span>
    <div class="d-flex gap-2">
        @php
            $pending  = $bookings->where('status','pending')->count();
            $approved = $bookings->where('status','approved')->count();
            $rejected = $bookings->where('status','rejected')->count();
        @endphp
        <span class="badge badge-pending py-2 px-3">{{ $pending }} Pending</span>
        <span class="badge badge-approved py-2 px-3">{{ $approved }} Approved</span>
        <span class="badge badge-rejected py-2 px-3">{{ $rejected }} Rejected</span>
    </div>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Member</th>
                    <th>Package</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                <tr>
                    <td class="text-muted small">{{ $loop->iteration }}</td>
                    <td>
                        <div class="fw-semibold">{{ $booking->name }}</div>
                        <small class="text-muted">{{ $booking->email }}</small>
                        @if($booking->phone)
                            <br><small class="text-muted"><i class="bi bi-telephone"></i> {{ $booking->phone }}</small>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border">
                            {{ $booking->service?->title ?? 'N/A' }}
                        </span>
                    </td>
                    <td class="text-muted small" style="max-width:150px">
                        {{ Str::limit($booking->message, 50) ?? '—' }}
                    </td>
                    <td>
                        @if($booking->status == 'approved')
                            <span class="badge badge-approved">✅ Approved</span>
                        @elseif($booking->status == 'rejected')
                            <span class="badge badge-rejected">❌ Rejected</span>
                        @else
                            <span class="badge badge-pending">⏳ Pending</span>
                        @endif
                    </td>
                    <td class="text-muted small">{{ $booking->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="d-flex gap-1 align-items-center">
                            @if($booking->status != 'approved')
                                <form action="{{ route('updateBookingStatus', $booking->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="btn btn-sm btn-success text-white px-2 py-1" style="font-size: 0.8rem;" title="Approve Subscription">
                                        <i class="bi bi-check-circle-fill"></i> Approve
                                    </button>
                                </form>
                            @endif

                            @if($booking->status != 'rejected')
                                <form action="{{ route('updateBookingStatus', $booking->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="btn btn-sm btn-danger text-white px-2 py-1" style="font-size: 0.8rem;" title="Reject Subscription">
                                        <i class="bi bi-x-circle-fill"></i> Reject
                                    </button>
                                </form>
                            @endif

                            @if($booking->status != 'pending')
                                <form action="{{ route('updateBookingStatus', $booking->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="status" value="pending">
                                    <button type="submit" class="btn btn-sm btn-warning text-dark px-2 py-1" style="font-size: 0.8rem;" title="Mark as Pending">
                                        <i class="bi bi-hourglass-split"></i> Pending
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('deleteBooking', $booking->id) }}" 
                               class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 0.8rem;"
                               onclick="return confirm('Delete this subscription request for \'{{ $booking->name }}\'? This action cannot be undone.')"
                               title="Delete Request">
                                <i class="bi bi-trash-fill"></i> Delete
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                        No subscriptions yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
