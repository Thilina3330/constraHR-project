@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                        <h4 class="fw-bold text-dark mb-0">Edit Employee</h4>
                        <a href="{{ route('employees.show', $employee->id) }}" class="btn btn-outline-secondary btn-sm">← Back</a>
                    </div>

                    <form action="{{ route('employees.update', $employee->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $employee->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $employee->phone) }}" required>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nic" class="form-label fw-semibold">NIC Number <span class="text-danger">*</span></label>
                                <input type="text" name="nic" id="nic" class="form-control @error('nic') is-invalid @enderror" value="{{ old('nic', $employee->nic) }}" required>
                                @error('nic') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="role" class="form-label fw-semibold">Role / Designation <span class="text-danger">*</span></label>
                                <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                                    @foreach(['Laborer', 'Mason', 'Carpenter', 'Electrician', 'Plumber', 'Supervisor', 'Site Engineer'] as $role)
                                        <option value="{{ $role }}" {{ old('role', $employee->role) == $role ? 'selected' : '' }}>{{ $role }}</option>
                                    @endforeach
                                </select>
                                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="daily_wage" class="form-label fw-semibold">Daily Wage (Rs.) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="daily_wage" id="daily_wage" class="form-control @error('daily_wage') is-invalid @enderror" value="{{ old('daily_wage', $employee->daily_wage) }}" required>
                                @error('daily_wage') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="site_id" class="form-label fw-semibold">Assign to Site</label>
                                <select name="site_id" id="site_id" class="form-select @error('site_id') is-invalid @enderror">
                                    <option value="">Select Site (Optional)</option>
                                    @foreach ($sites as $site)
                                        <option value="{{ $site->Site_id }}" {{ old('site_id', $employee->site_id) == $site->Site_id ? 'selected' : '' }}>
                                            {{ $site->Site_name ?? $site->site_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('site_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="joined_date" class="form-label fw-semibold">Joined Date <span class="text-danger">*</span></label>
                                <input type="date" name="joined_date" id="joined_date" class="form-control @error('joined_date') is-invalid @enderror" value="{{ old('joined_date', $employee->joined_date) }}" required>
                                @error('joined_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="emergency_contact" class="form-label fw-semibold">Emergency Contact</label>
                                <input type="text" name="emergency_contact" id="emergency_contact" class="form-control" value="{{ old('emergency_contact', $employee->emergency_contact) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="active" {{ old('status', $employee->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $employee->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label fw-semibold">Address</label>
                            <textarea name="address" id="address" rows="2" class="form-control">{{ old('address', $employee->address) }}</textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning text-dark fw-bold py-2">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
