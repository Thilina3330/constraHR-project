@extends('layouts.app')

@section('content')
<div class="container-fluid py-3 px-4">
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-body p-4 p-md-5">
            <h4 class="fw-bold mb-4" style="color: #0B1F3A;">Add New user</h4>

            <div class="mx-auto" style="max-width: 440px;">
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold text-dark small mb-1">Full Name</label>
                        <input id="name" type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Enter full name" required autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold text-dark small mb-1">Email Address (for login)</label>
                        <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="user@constrahr.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold text-dark small mb-1">Password (optional for login)</label>
                        <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimum 8 characters">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold text-dark small mb-1">Phone Number</label>
                        <input id="phone" type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="07X XXX XXXX" pattern="(0[0-9]{2}[\s-]?[0-9]{3}[\s-]?[0-9]{4}|\+94[\s-]?[0-9]{2}[\s-]?[0-9]{3}[\s-]?[0-9]{4})" title="Enter a valid 10-digit phone number (e.g. 0771234567)" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="site_id" class="form-label fw-semibold text-dark small mb-1">Assigned Site</label>
                        <select id="site_id" name="site_id" class="form-select @error('site_id') is-invalid @enderror">
                            <option value="">Select site</option>
                            @foreach ($sites as $site)
                                <option value="{{ $site->Site_id }}" {{ old('site_id') == $site->Site_id ? 'selected' : '' }}>
                                    {{ $site->Site_name ?? $site->site_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('site_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nic" class="form-label fw-semibold text-dark small mb-1">NIC / Employee ID</label>
                        <input id="nic" type="text" name="nic" class="form-control @error('nic') is-invalid @enderror" value="{{ old('nic') }}" placeholder="e.g. 199512345678 or 951234567V" pattern="([0-9]{9}[vVxX]|[0-9]{12})" title="Enter a valid NIC (9 digits + V/X or 12 digits)" required>
                        @error('nic')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="job_role" class="form-label fw-semibold text-dark small mb-1">Job Role</label>
                        <select id="job_role" name="job_role" class="form-select @error('job_role') is-invalid @enderror" required>
                            <option value="" disabled {{ old('job_role') ? '' : 'selected' }}>Select role</option>
                            <option value="Site Supervisor" {{ old('job_role') == 'Site Supervisor' ? 'selected' : '' }}>Site Supervisor</option>
                            <option value="Site Engineer" {{ old('job_role') == 'Site Engineer' ? 'selected' : '' }}>Site Engineer</option>
                            <option value="Project Manager" {{ old('job_role') == 'Project Manager' ? 'selected' : '' }}>Project Manager</option>
                            <option value="Quantity Surveyor" {{ old('job_role') == 'Quantity Surveyor' ? 'selected' : '' }}>Quantity Surveyor</option>
                            <option value="HR Officer" {{ old('job_role') == 'HR Officer' ? 'selected' : '' }}>HR Officer</option>
                        </select>
                        @error('job_role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="joined_date" class="form-label fw-semibold text-dark small mb-1">Joined Date</label>
                        <input id="joined_date" type="date" name="joined_date" class="form-control @error('joined_date') is-invalid @enderror" value="{{ old('joined_date') }}" required>
                        @error('joined_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-center gap-3 pt-2">
                        <button type="submit" class="btn text-white fw-semibold px-4" style="background-color: #F59E0B; min-width: 120px;">
                            Register
                        </button>
                        <a href="{{ route('users.index') }}" class="btn fw-semibold px-4" style="border: 1px solid #F59E0B; color: #F59E0B; min-width: 120px;">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
