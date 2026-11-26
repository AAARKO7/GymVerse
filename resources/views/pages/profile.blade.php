@extends('layouts.dashboard')
@section('page_title', 'My Profile')
@section('page_sub', 'Manage your personal details and account security')

@section('content')
<style>
    .profile-card h4, .profile-card h5 {
        color: #e63946 !important;
    }
</style>

{{-- TAB 1: VIEW PROFILE --}}
<div class="profile-card active" id="tab-view-content">
    <h4 style="font-weight:700; margin-bottom:24px;"><i class="bi bi-card-heading text-danger me-2"></i>My Fitness Profile</h4>
    
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="metric-tile">
                <div class="metric-icon"><i class="bi bi-calendar-event"></i></div>
                <div class="metric-value">{{ Auth::user()->age ?? '—' }}</div>
                <div class="metric-label">Age</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="metric-tile">
                <div class="metric-icon"><i class="bi bi-gender-ambiguous"></i></div>
                <div class="metric-value">{{ Auth::user()->gender ?? '—' }}</div>
                <div class="metric-label">Gender</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="metric-tile">
                <div class="metric-icon"><i class="bi bi-ruler"></i></div>
                <div class="metric-value">{{ Auth::user()->height ? Auth::user()->height . ' cm' : '—' }}</div>
                <div class="metric-label">Height</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="metric-tile">
                <div class="metric-icon"><i class="bi bi-speedometer2"></i></div>
                <div class="metric-value">{{ Auth::user()->weight ? Auth::user()->weight . ' kg' : '—' }}</div>
                <div class="metric-label">Weight</div>
            </div>
        </div>
    </div>

    <h5 style="font-weight:700; margin-top:30px; margin-bottom:16px;">Personal Details</h5>
    <div class="info-row">
        <span class="info-label">Full Name</span>
        <span class="info-val">{{ Auth::user()->name }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Email Address</span>
        <span class="info-val">{{ Auth::user()->email }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Phone Number</span>
        <span class="info-val">{{ Auth::user()->phone ?? 'Not provided' }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Registered Since</span>
        <span class="info-val">{{ Auth::user()->created_at->format('F d, Y') }}</span>
    </div>
</div>

{{-- TAB 3: MY PACKAGES --}}
<div class="profile-card" id="tab-packages-content" style="display: none;">
    <h4 style="font-weight:700; margin-bottom:24px;"><i class="bi bi-box-seam text-danger me-2"></i>My Packages</h4>
    
    @if($bookings->isEmpty())
        <div class="text-center py-5" style="color:rgba(255,255,255,.35)">
            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
            You haven't subscribed to any packages yet.
            <div class="mt-3">
                <a href="{{ route('home') }}#services" class="btn-red" style="font-size:.85rem;padding:8px 20px;text-decoration:none;">Explore Packages</a>
            </div>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Package</th>
                        <th>Price</th>
                        <th>Subscribed Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if($booking->service && $booking->service->image_url)
                                        <img src="{{ $booking->service->image_url }}" alt="{{ $booking->service->title }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid rgba(255,255,255,.1);">
                                    @endif
                                    <div>
                                        <div class="fw-bold text-white">{{ $booking->service->title ?? 'N/A' }}</div>
                                        <div class="text-muted small">ID: #{{ $booking->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="fw-semibold text-danger">${{ number_format($booking->service->price ?? 0, 2) }}</span>
                            </td>
                            <td>
                                <span class="text-white-50">{{ $booking->created_at->format('M d, Y') }}</span>
                            </td>
                            <td>
                                @if($booking->status == 'pending')
                                    <span class="badge badge-pending">Pending Review</span>
                                @elseif($booking->status == 'approved')
                                    <span class="badge badge-approved">Approved</span>
                                @else
                                    <span class="badge badge-rejected">Rejected</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- TAB 2: EDIT PROFILE --}}
<div class="profile-card" id="tab-edit-content" style="display: none;">
    <h4 style="font-weight:700; margin-bottom:24px;"><i class="bi bi-sliders text-danger me-2"></i>Edit My Details</h4>
    
    <form action="{{ route('profile.update') }}" method="POST" class="mb-4">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" 
                       value="{{ old('name', Auth::user()->name) }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}" 
                       value="{{ old('phone', Auth::user()->phone) }}" required>
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Age</label>
                <input type="number" name="age" class="form-control {{ $errors->has('age') ? 'is-invalid' : '' }}" 
                       value="{{ old('age', Auth::user()->age) }}" placeholder="e.g. 25">
                @error('age') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select {{ $errors->has('gender') ? 'is-invalid' : '' }}">
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender', Auth::user()->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', Auth::user()->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
                @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Height (cm)</label>
                <input type="number" name="height" class="form-control {{ $errors->has('height') ? 'is-invalid' : '' }}" 
                       value="{{ old('height', Auth::user()->height) }}" placeholder="e.g. 175">
                @error('height') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Weight (kg)</label>
                <input type="number" step="0.1" name="weight" class="form-control {{ $errors->has('weight') ? 'is-invalid' : '' }}" 
                       value="{{ old('weight', Auth::user()->weight) }}" placeholder="e.g. 70.5">
                @error('weight') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <button type="submit" class="btn-red px-4 py-2 mt-2" style="font-size:.9rem;">
            <i class="bi bi-save me-1"></i> Save Profile Details
        </button>
    </form>

    <div class="section-divider"></div>

    <h4 style="font-weight:700; margin-bottom:20px;"><i class="bi bi-shield-lock text-danger me-2"></i>Change Password</h4>
    
    <form action="{{ route('profile.password') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Current Password</label>
            <div class="position-relative">
                <input type="password" name="current_password" id="profile_current_password" class="form-control pe-5 {{ $errors->has('current_password') ? 'is-invalid' : '' }}" 
                       placeholder="Enter your current password" required>
                <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('profile_current_password', this)">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            @error('current_password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">New Password</label>
                <div class="position-relative">
                    <input type="password" name="password" id="profile_password" class="form-control pe-5 {{ $errors->has('password') ? 'is-invalid' : '' }}" 
                           placeholder="At least 6 characters" required>
                    <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('profile_password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Confirm New Password</label>
                <div class="position-relative">
                    <input type="password" name="password_confirmation" id="profile_password_confirmation" class="form-control pe-5 {{ $errors->has('password') ? 'is-invalid' : '' }}" 
                           placeholder="Confirm your new password" required>
                    <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('profile_password_confirmation', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
        </div>

        <button type="submit" class="btn-red px-4 py-2 mt-2" style="font-size:.9rem;">
            <i class="bi bi-key me-1"></i> Update Password
        </button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    function switchTab(tab) {
        // Remove active classes
        document.getElementById('btn-view').classList.remove('active');
        document.getElementById('btn-packages').classList.remove('active');
        document.getElementById('btn-edit').classList.remove('active');
        document.getElementById('tab-view-content').style.display = 'none';
        document.getElementById('tab-packages-content').style.display = 'none';
        document.getElementById('tab-edit-content').style.display = 'none';

        // Add active class to selected tab
        if (tab === 'view') {
            document.getElementById('btn-view').classList.add('active');
            document.getElementById('tab-view-content').style.display = 'block';
        } else if (tab === 'packages') {
            document.getElementById('btn-packages').classList.add('active');
            document.getElementById('tab-packages-content').style.display = 'block';
        } else {
            document.getElementById('btn-edit').classList.add('active');
            document.getElementById('tab-edit-content').style.display = 'block';
        }
    }

    // Auto-switch to edit or packages tab if requested in URL or if there are errors
    @if (request('tab') === 'edit' || $errors->any())
        switchTab('edit');
    @elseif (request('tab') === 'packages')
        switchTab('packages');
    @else
        switchTab('view');
    @endif

    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>
@endsection
