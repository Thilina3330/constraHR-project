@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #0B1F3A;">Add Leave Request</h3>
            <p class="text-muted mb-0">Submit a new leave request for an employee.</p>
        </div>
        <a href="{{ route('leaves.index') }}" class="btn btn-outline-secondary btn-sm">
            ← View Leave Table
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('leaves.store') }}" method="POST">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label for="leave_person_type" class="form-label fw-semibold">Person Type</label>
                        <select id="leave_person_type" class="form-select">
                            <option value="all" selected>All (EMP / USR)</option>
                            <option value="employee">Employee</option>
                            <option value="user">User</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="person_id_search" class="form-label fw-semibold">Search Employee / User ID</label>
                        <input type="text"
                               id="person_id_search"
                               class="form-control"
                               list="personIdList"
                               placeholder="e.g. EMP-0001 or USR-0001"
                               autocomplete="off"
                               required>
                        <datalist id="personIdList"></datalist>
                        <input type="hidden" name="employee_id" id="selected_employee_id" value="{{ old('employee_id') }}">
                        <input type="hidden" name="user_id" id="selected_user_id" value="{{ old('user_id') }}">
                        <div id="person_search_feedback" class="form-text text-danger d-none">No matching Employee or User found for this ID.</div>
                    </div>
                    <div class="col-md-5">
                        <label for="person_name_display" class="form-label fw-semibold">Name</label>
                        <input type="text"
                               id="person_name_display"
                               class="form-control bg-light"
                               placeholder="Auto-filled when ID matched"
                               readonly>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Leave Type</label>
                        <select name="leave_type" class="form-select" required>
                            <option value="casual" {{ old('leave_type') == 'casual' ? 'selected' : '' }}>Casual</option>
                            <option value="sick" {{ old('leave_type') == 'sick' ? 'selected' : '' }}>Sick</option>
                            <option value="annual" {{ old('leave_type') == 'annual' ? 'selected' : '' }}>Annual</option>
                            <option value="unpaid" {{ old('leave_type') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Start Date</label>
                        <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">End Date</label>
                        <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Reason</label>
                    <textarea name="reason" class="form-control" rows="3" placeholder="Enter reason (optional)">{{ old('reason') }}</textarea>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-warning fw-semibold">Submit Leave Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

@php
    $employeeLookup = $employees->map(fn ($emp) => [
        'type' => 'employee',
        'id' => (int) $emp->id,
        'code' => (string) ($emp->employee_id ?: ('EMP-' . str_pad((string) $emp->id, 4, '0', STR_PAD_LEFT))),
        'name' => (string) $emp->name,
        'role' => (string) ($emp->designation ?? $emp->role ?? 'Worker'),
    ])->values();

    $userLookup = ($users ?? collect())->map(fn ($usr) => [
        'type' => 'user',
        'id' => (int) $usr->id,
        'code' => (string) $usr->userCode(),
        'name' => (string) $usr->name,
        'role' => (string) $usr->roleName(),
    ])->values();

    $peopleLookup = $employeeLookup->concat($userLookup)->values();
@endphp

<script>
document.addEventListener('DOMContentLoaded', function () {
    const people = @json($peopleLookup);
    const typeSelect = document.getElementById('leave_person_type');
    const searchInput = document.getElementById('person_id_search');
    const datalistEl = document.getElementById('personIdList');
    const hiddenEmployeeId = document.getElementById('selected_employee_id');
    const hiddenUserId = document.getElementById('selected_user_id');
    const nameDisplay = document.getElementById('person_name_display');
    const feedbackEl = document.getElementById('person_search_feedback');

    function getFilteredPeople() {
        const selectedType = typeSelect.value;
        if (selectedType === 'all') {
            return people;
        }
        return people.filter(p => p.type === selectedType);
    }

    function refreshDatalist() {
        datalistEl.innerHTML = '';
        getFilteredPeople().forEach(p => {
            const option = document.createElement('option');
            option.value = p.code;
            option.textContent = p.name + ' — ' + (p.type === 'user' ? 'User' : 'Employee') + ' (' + p.role + ')';
            datalistEl.appendChild(option);
        });
    }

    function findPersonByQuery(rawQuery) {
        const q = rawQuery.trim().toLowerCase();
        if (!q) {
            return null;
        }

        const list = getFilteredPeople();

        let match = list.find(p => p.code.toLowerCase() === q);
        if (match) {
            return match;
        }

        if (typeSelect.value !== 'all') {
            match = list.find(p => String(p.id) === q);
            if (match) {
                return match;
            }

            if (/^\d+$/.test(q)) {
                const prefix = typeSelect.value === 'user' ? 'usr-' : 'emp-';
                const padded = prefix + q.padStart(4, '0');
                match = list.find(p => p.code.toLowerCase() === padded);
                if (match) {
                    return match;
                }
            }
        } else if (/^\d+$/.test(q)) {
            const empMatch = list.find(p => p.type === 'employee' && (String(p.id) === q || p.code.toLowerCase() === 'emp-' + q.padStart(4, '0')));
            const usrMatch = list.find(p => p.type === 'user' && (String(p.id) === q || p.code.toLowerCase() === 'usr-' + q.padStart(4, '0')));
            if (empMatch && !usrMatch) {
                return empMatch;
            }
            if (usrMatch && !empMatch) {
                return usrMatch;
            }
        }

        return null;
    }

    function applyMatch(person, hasInput) {
        if (person) {
            hiddenEmployeeId.value = person.type === 'employee' ? person.id : '';
            hiddenUserId.value = person.type === 'user' ? person.id : '';
            const typeLabel = person.type === 'user' ? 'User' : 'Employee';
            nameDisplay.value = person.name + ' (' + typeLabel + ' - ' + person.role + ')';
            searchInput.setCustomValidity('');
            feedbackEl.classList.add('d-none');
        } else {
            hiddenEmployeeId.value = '';
            hiddenUserId.value = '';
            nameDisplay.value = '';
            if (hasInput) {
                searchInput.setCustomValidity('Please enter a valid Employee ID or User ID.');
                feedbackEl.classList.remove('d-none');
            } else {
                searchInput.setCustomValidity('');
                feedbackEl.classList.add('d-none');
            }
        }
    }

    function handleSearchChange() {
        const val = searchInput.value;
        const person = findPersonByQuery(val);
        applyMatch(person, val.trim().length > 0);
    }

    typeSelect.addEventListener('change', function () {
        refreshDatalist();
        handleSearchChange();
    });
    searchInput.addEventListener('input', handleSearchChange);
    searchInput.addEventListener('change', handleSearchChange);

    refreshDatalist();

    if (hiddenEmployeeId.value) {
        const initialEmp = people.find(p => p.type === 'employee' && String(p.id) === String(hiddenEmployeeId.value));
        if (initialEmp) {
            typeSelect.value = 'employee';
            refreshDatalist();
            searchInput.value = initialEmp.code;
            applyMatch(initialEmp, true);
        }
    } else if (hiddenUserId.value) {
        const initialUser = people.find(p => p.type === 'user' && String(p.id) === String(hiddenUserId.value));
        if (initialUser) {
            typeSelect.value = 'user';
            refreshDatalist();
            searchInput.value = initialUser.code;
            applyMatch(initialUser, true);
        }
    }
});
</script>
@endsection
