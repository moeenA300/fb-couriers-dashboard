@extends('layouts.app')

@section('content')
<style>
    /* Page background */
    body {
        background: linear-gradient(180deg, #f4f7fb 0%, #eef4fb 100%) !important;
    }

    /* Navbar brand */
    .brand {
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    /* Central card */
    .auth-card {
        border: 0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(20, 40, 80, 0.08);
    }

    /* Left hero panel */
    .auth-hero {
        background: linear-gradient(135deg, #072146 0%, #0b3b6f 100%);
        color: #fff;
        padding: 40px;
        min-height: 360px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        text-align: center;
    }
    .auth-hero h2 {
        font-weight: 700;
        margin-bottom: 8px;
        letter-spacing: 0.6px;
    }
    .auth-hero p {
        opacity: 0.95;
        line-height: 1.45;
    }

    /* Right form area */
    .auth-body {
        padding: 30px;
        background: #fff;
    }

    /* Tabs styling */
    .nav-tabs .nav-link {
        border: 0;
        color: #556B8A;
        padding: 10px 14px;
        font-weight: 600;
        border-radius: 8px;
    }
    .nav-tabs .nav-link.active {
        background: #072146;
        color: #fff;
        box-shadow: 0 6px 18px rgba(7,33,70,0.12);
    }

    /* Nice form inputs */
    .form-control {
        border-radius: 10px;
        padding: 12px 14px;
        border: 1px solid #e6eef8;
        box-shadow: none;
    }

    .btn-primary.custom {
        background: #0b3b6f;
        border: none;
        border-radius: 10px;
        padding: 10px 18px;
        font-weight: 600;
    }
    .btn-outline-custom {
        color: #0b3b6f;
        border-color: #d7e6fb;
        background: transparent;
        border-radius: 10px;
        padding: 8px 14px;
        font-weight: 600;
    }

    /* Smaller screens adjustments */
    @media (max-width: 767.98px) {
        .auth-hero { display: none; }
        .auth-body { padding: 20px; }
    }

    /* Footer subtle text */
    .auth-footer {
        font-size: 0.9rem;
        color: #6b7a90;
        margin-top: 18px;
        text-align: center;
    }
</style>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light mb-4" style="background: transparent;">
    <div class="container">
        <a class="navbar-brand brand text-dark" href="{{ route('landing') }}">
            <img src="{{ asset('img/logofb.png') }}" alt="Company Logo" width="200">

            <!-- Simple logo text -->
            {{-- <span style="display:inline-block ;width: auto;padding-top:2px;padding-left:9px;padding-right:9px;padding-bottom:1px; background:#0b3b6f; color:#fff; text-align:center; line-height:36px; border-radius:6px; margin-right:8px; font-weight:700;">
                F &amp; B Couriers
            </span>
            Employee's Portal --}}
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item me-2">
                    <a class="nav-link text-muted" href="javascript:void(0)">Created By: HypeIT Solutions</a>
                </li>
                {{-- <li class="nav-item">
                    <a class="nav-link text-muted" href="javascript:void(0)">Support</a>
                </li> --}}
            </ul>
        </div>
    </div>
</nav>

<!-- Main center -->
<!-- Main center -->
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-12"> <!-- changed from col-lg-10 -->
            <div class="card auth-card mx-auto" style="max-width: 1200px;"> <!-- wider box -->
                <div class="row g-0">
                    <!-- Left hero (hidden on small screens) -->
                    <div class="col-md-6 d-none d-md-flex align-items-stretch">
                        <div class="auth-hero w-100">
                            <div style="max-width:360px;"> <!-- slightly wider text block -->
                                <h2>Welcome to F &amp; B Couriers</h2>
                                <p class="mb-3">Fast, reliable parcel reporting for drivers. Login or register below — admin can manage everything from the dashboard.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right form area -->
                    <div class="col-md-6">
                        <div class="auth-body" style="padding: 40px;"> <!-- more spacious padding -->
                            <h4 class="mb-4">Sign in / Register</h4>

                            <ul class="nav nav-tabs mb-4" id="authTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="driver-login-tab" data-bs-toggle="tab" data-bs-target="#driver-login" type="button" role="tab">Driver Login</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="driver-register-tab" data-bs-toggle="tab" data-bs-target="#driver-register" type="button" role="tab">Driver Register</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="admin-login-tab" data-bs-toggle="tab" data-bs-target="#admin-login" type="button" role="tab">Admin Login</button>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="driver-login" role="tabpanel">
                                    @include('auth.driver-login')
                                </div>

                                <div class="tab-pane fade" id="driver-register" role="tabpanel">
                                    @include('auth.driver-register')
                                </div>

                                <div class="tab-pane fade" id="admin-login" role="tabpanel">
                                    @include('auth.admin-login')
                                </div>
                            </div>

                            <div class="auth-footer">
                                <small>By continuing you agree to our <a href="javascript:void(0)">Terms &amp; Privacy</a>.</small>
                            </div>
                        </div>
                    </div> <!-- /right -->
                </div> <!-- /row -->
            </div> <!-- /card -->
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Restore tab by hash
    const hash = window.location.hash;
    if (hash) {
        const tabTrigger = document.querySelector('#authTabs button[data-bs-target="' + hash + '"]');
        if (tabTrigger) {
            const tab = new bootstrap.Tab(tabTrigger);
            tab.show();
        }
    }

    // Update hash on tab change and focus first input
    const tabButtons = document.querySelectorAll('#authTabs button[data-bs-target]');
    tabButtons.forEach(btn => {
        btn.addEventListener('shown.bs.tab', function (e) {
            const target = e.target.getAttribute('data-bs-target');
            if (history.replaceState) {
                history.replaceState(null, null, target);
            } else {
                window.location.hash = target;
            }

            // focus the first visible input in the shown tab (nice UX)
            setTimeout(() => {
                const pane = document.querySelector(target);
                if (!pane) return;
                const firstInput = pane.querySelector('input, select, textarea, button');
                if (firstInput) firstInput.focus();
            }, 50);
        });
    });
});

// helper for hero quick buttons
function showTabByHash(hash) {
    const btn = document.querySelector('#authTabs button[data-bs-target="' + hash + '"]');
    if (btn) {
        const tab = new bootstrap.Tab(btn);
        tab.show();
    }
}
</script>
@endpush

@endsection
