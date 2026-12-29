@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="card-title fw-bold mb-0">Edit Employee</h4>
                            <small class="text-muted">ID: <span class="font-monospace">{{ $employee->employee_id }}</span></small>
                        </div>
                        <a href="{{ route('employee.index') }}" class="btn btn-outline-secondary btn-sm">← Back to Employees</a>
                    </div>

                    @php
                        $designations = [
                            'Mason' => 'Mason (මේසන් බාස්)',
                            'Laborer' => 'Laborer (කම්කරු)',
                            'Carpenter' => 'Carpenter (වඩු බාස්)',
                            'Electrician' => 'Electrician (විදුලි කාර්මික)',
                            'Plumber' => 'Plumber (නල කාර්මික)',
                            'Painter' => 'Painter (පේන්ට් බාස්)',
                            'Site Supervisor' => 'Site Supervisor (අධීක්ෂක)',
                        ];
                        $currentDesignation = old('designation', $employee->designation ?? $employee->role);
                        $currentSite = old('site_id', $employee->site_id);
                        $currentStatus = old('status', $employee->status ?? 'active');
                    @endphp

                    <form action="{{ route('employee.update', $employee->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Full Name</label>
                            <input id="name" type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $employee->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold">Phone Number</label>
                            <input id="phone" type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="e.g. 0771234567" value="{{ old('phone', $employee->phone) }}" pattern="(0[0-9]{2}[\s-]?[0-9]{3}[\s-]?[0-9]{4}|\+94[\s-]?[0-9]{2}[\s-]?[0-9]{3}[\s-]?[0-9]{4})" title="Enter a valid 10-digit phone number (e.g. 0771234567 or 077 123 4567)" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="designation" class="form-label fw-semibold">Designation / Role</label>
                            <select id="designation" name="designation" class="form-select @error('designation') is-invalid @enderror" required>
                                <option value="" disabled {{ $currentDesignation ? '' : 'selected' }}>-- Select Designation --</option>
                                @foreach($designations as $value => $label)
                                    <option value="{{ $value }}" {{ $currentDesignation === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                                @if($currentDesignation && !array_key_exists($currentDesignation, $designations))
                                    <option value="{{ $currentDesignation }}" selected>{{ $currentDesignation }}</option>
                                @endif
                            </select>
                            @error('designation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="site_id" class="form-label fw-semibold">Assigned Construction Site</label>
                            <select id="site_id" class="form-select @error('site_id') is-invalid @enderror" name="site_id" required>
                                <option value="" disabled {{ $currentSite ? '' : 'selected' }}>-- Select Construction Site --</option>
                                @foreach($sites as $site)
                                    <option value="{{ $site->Site_id }}" {{ (string) $currentSite === (string) $site->Site_id ? 'selected' : '' }}>
                                        {{ $site->Site_name ?? $site->site_name }} ({{ $site->location }})
                                    </option>
                                @endforeach
                            </select>
                            @error('site_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold">Status</label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="active" {{ $currentStatus === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $currentStatus === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('employee.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn fw-semibold px-4 text-white" style="background-color: #F59E0B;">
                                Update Employee
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
