@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <!-- Greeting Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #0B1F3A;">Good Morning, {{ Auth::user()->name }}</h3>
            <p class="text-muted mb-0">Here's an overview of your sites and today's activities.</p>
        </div>
        <div class="text-end text-muted small">
            <div class="fw-semibold">{{ now()->format('l, d M Y') }}</div>
            <div>{{ now()->format('h:i A') }}</div>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Workers Assigned</div>
                    <h3 class="fw-bold mb-1" style="color: #0B1F3A;">{{ $totalWorkers }}</h3>
                    <small class="text-muted">Across {{ $totalSites }} Sites</small>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Present Today</div>
                    <h3 class="fw-bold text-success mb-1">{{ $presentToday }}</h3>
                    <small class="text-success">
                        {{ $totalWorkers > 0 ? round(($presentToday / $totalWorkers) * 100, 1) : 0 }}% of assigned
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Absent Today</div>
                    <h3 class="fw-bold text-danger mb-1">{{ $absentToday }}</h3>
                    <small class="text-danger">
                        {{ $totalWorkers > 0 ? round(($absentToday / $totalWorkers) * 100, 1) : 0 }}% of assigned
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Task Progress</div>
                    <h3 class="fw-bold text-primary mb-1">{{ $avgProgress }}%</h3>
                    <small class="text-muted">Overall Progress</small>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Expenses (This Month)</div>
                    <h3 class="fw-bold text-warning mb-1">Rs. {{ number_format($monthlyExpenses, 0) }}</h3>
                    <small class="text-muted">Recorded this month</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Middle Row: Attendance Overview & Today's Schedule -->
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3" style="color: #0B1F3A;">Attendance Overview (Today)</h5>
                    <div class="row align-items-center">
                        <div class="col-sm-5 text-center mb-3 mb-sm-0">
                            <div class="d-inline-flex flex-column justify-content-center align-items-center rounded-circle border border-5 border-success" style="width: 140px; height: 140px;">
                                <span class="fs-3 fw-bold" style="color: #0B1F3A;">{{ $presentToday }}</span>
                                <span class="small text-muted">Present</span>
                            </div>
                        </div>
                        <div class="col-sm-7">
                            <div class="mb-2 d-flex justify-content-between">
                                <span><span class="badge bg-success me-2">&nbsp;</span> Present</span>
                                <strong>{{ $presentToday }}</strong>
                            </div>
                            <div class="mb-2 d-flex justify-content-between">
                                <span><span class="badge bg-danger me-2">&nbsp;</span> Absent</span>
                                <strong>{{ $absentToday }}</strong>
                            </div>
                            <div class="mb-3 d-flex justify-content-between">
                                <span><span class="badge bg-warning me-2">&nbsp;</span> Late</span>
                                <strong>{{ $lateToday }}</strong>
                            </div>
                            <a href="{{ route('attendance.index') }}" class="btn btn-sm btn-warning fw-semibold">Open QR Attendance</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3" style="color: #0B1F3A;">Today's Schedule</h5>
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">08:00 AM</span>
                            <span class="fw-semibold">Site Briefing</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">09:00 AM</span>
                            <span class="fw-semibold">Work Progress Inspection</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">11:00 AM</span>
                            <span class="fw-semibold">Material Delivery Check</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-muted">03:00 PM</span>
                            <span class="fw-semibold">Safety Inspection</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Daily Progress Overview & Recent Activities -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0" style="color: #0B1F3A;">Daily Progress Overview</h5>
                        <a href="{{ Route::has('progress.index') ? route('progress.index') : route('site.view') }}" class="btn btn-sm btn-outline-primary">
                            {{ Route::has('progress.index') ? 'Update Progress' : 'View Sites' }}
                        </a>
                    </div>
                    @forelse($sites as $site)
                        @php
                            $siteProgress = $site->progress ?? $site->progress_percentage ?? 0;
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-semibold">{{ $site->Site_name ?? $site->site_name ?? $site->name ?? 'Site' }}</span>
                                <span>{{ $siteProgress }}%</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $siteProgress }}%;"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">No construction sites found yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0" style="color: #0B1F3A;">Recent Activities</h5>
                        @if (Route::has('notifications.index'))
                            <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-outline-secondary">View All Activities</a>
                        @endif
                    </div>
                    <ul class="list-group list-group-flush small">
                        @forelse($recentActivities as $activity)
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-semibold">{{ $activity->title ?? $activity->action ?? 'Activity' }}</div>
                                    <div class="text-muted">{{ $activity->description ?? '' }}</div>
                                </div>
                                <span class="text-muted">{{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}</span>
                            </li>
                        @empty
                            <li class="list-group-item px-0 text-muted">No recent activities recorded yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Back Navigation Logout Confirmation Modal -->
<button type="button" id="backLogoutModalTrigger" class="d-none" data-bs-toggle="modal" data-bs-target="#backLogoutModal"></button>
<div class="modal fade" id="backLogoutModal" tabindex="-1" aria-labelledby="backLogoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #0B1F3A;">
                <h5 class="modal-title fw-bold" id="backLogoutModalLabel">Confirm Logout</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <p class="mb-0 fs-6">Are you sure you want to log out?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="cancelBackLogoutBtn">Cancel</button>
                <button type="button" class="btn btn-danger fw-semibold" id="confirmBackLogoutBtn">Yes, Log Out</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const DASHBOARD_FLAG = 'constrahr_on_dashboard';
    const SHOW_CONFIRM_FLAG = 'constrahr_show_logout_confirm';

    const modalEl = document.getElementById('backLogoutModal');
    const modalTrigger = document.getElementById('backLogoutModalTrigger');
    const confirmBtn = document.getElementById('confirmBackLogoutBtn');
    const logoutForm = document.getElementById('logout-form');

    let isModalOpen = false;
    let isLoggingOut = false;

    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function () {
            isModalOpen = true;
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            isModalOpen = false;
            if (!isLoggingOut && (!history.state || history.state.dashboardBackGuard !== 'active')) {
                history.pushState({ dashboardBackGuard: 'active' }, '', window.location.href);
            }
        });
    }

    function submitLogout() {
        isLoggingOut = true;
        sessionStorage.removeItem(DASHBOARD_FLAG);
        sessionStorage.removeItem(SHOW_CONFIRM_FLAG);
        if (logoutForm) {
            logoutForm.submit();
        }
    }

    function showLogoutConfirm() {
        if (isLoggingOut || isModalOpen) {
            return;
        }

        let openedViaBootstrap = false;
        if (modalEl && modalTrigger) {
            const onShow = function () {
                openedViaBootstrap = true;
            };
            modalEl.addEventListener('show.bs.modal', onShow, { once: true });
            modalTrigger.click();
        }

        if (!openedViaBootstrap) {
            if (window.confirm('Are you sure you want to log out?')) {
                submitLogout();
            } else if (!history.state || history.state.dashboardBackGuard !== 'active') {
                history.pushState({ dashboardBackGuard: 'active' }, '', window.location.href);
            }
        }
    }

    if (confirmBtn) {
        confirmBtn.addEventListener('click', submitLogout);
    }

    document.addEventListener('click', function (event) {
        const link = event.target.closest('a[href]');
        if (!link) return;

        const href = link.getAttribute('href') || '';
        if (
            href === '' ||
            href.startsWith('#') ||
            href.startsWith('javascript:') ||
            href.startsWith('mailto:') ||
            link.hasAttribute('data-bs-toggle') ||
            link.target === '_blank' ||
            event.ctrlKey ||
            event.metaKey ||
            event.shiftKey ||
            event.button === 1
        ) {
            return;
        }

        sessionStorage.removeItem(DASHBOARD_FLAG);
    });

    document.addEventListener('submit', function (event) {
        if (event.target && event.target.id === 'logout-form') {
            isLoggingOut = true;
        }
        sessionStorage.removeItem(DASHBOARD_FLAG);
        sessionStorage.removeItem(SHOW_CONFIRM_FLAG);
    });

    const navEntries = performance.getEntriesByType ? performance.getEntriesByType('navigation') : [];
    const navType = navEntries.length > 0 ? navEntries[0].type : '';
    const hadNoGuardState = !history.state || !history.state.dashboardBackGuard;
    const shouldPromptOnLoad =
        sessionStorage.getItem(SHOW_CONFIRM_FLAG) === '1' ||
        (navType === 'back_forward' && hadNoGuardState && sessionStorage.getItem(DASHBOARD_FLAG) === '1');

    sessionStorage.removeItem(SHOW_CONFIRM_FLAG);
    sessionStorage.setItem(DASHBOARD_FLAG, '1');

    if (!history.state || !history.state.dashboardBackGuard) {
        history.replaceState({ dashboardBackGuard: 'base' }, '', window.location.href);
        history.pushState({ dashboardBackGuard: 'guard' }, '', window.location.href);
    }

    function armActiveGuard() {
        if (!isLoggingOut && (!history.state || history.state.dashboardBackGuard !== 'active')) {
            history.pushState({ dashboardBackGuard: 'active' }, '', window.location.href);
        }
    }
    window.addEventListener('pointerdown', armActiveGuard, { once: true });
    window.addEventListener('keydown', armActiveGuard, { once: true });

    window.addEventListener('popstate', function () {
        if (isLoggingOut) {
            return;
        }
        history.pushState({ dashboardBackGuard: 'guard' }, '', window.location.href);
        showLogoutConfirm();
    });

    if (shouldPromptOnLoad) {
        showLogoutConfirm();
    }
});
</script>
@endsection
