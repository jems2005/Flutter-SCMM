@extends('layouts.app')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Hero Section -->
            <div class="card border-0 shadow-lg rounded-4 mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-center py-5 px-4">
                    <i class="bi bi-stars display-1 text-white mb-3 d-block"></i>
                    <h1 class="display-4 fw-bold text-white mb-3">School Club Membership Manager</h1>
                    <p class="lead text-white mb-0">Your Complete Solution for Club Management</p>
                </div>
            </div>

            <!-- About Section -->
            <div class="card border-0 shadow-lg rounded-4 mb-4">
                <div class="card-body p-5">
                    <h2 class="fw-bold mb-4" style="color: #667eea;">
                        <i class="bi bi-info-circle me-2"></i>About SCMM
                    </h2>
                    <p class="lead text-muted mb-4">
                        The School Club Membership Manager (SCMM) is a comprehensive platform designed to streamline the management of school clubs, their members, and activities through an intuitive and modern interface.
                    </p>

                    <div class="row g-4 mt-3">
                        <!-- Feature 1 -->
                        <div class="col-md-4">
                            <div class="feature-box text-center p-4 rounded-3">
                                <div class="feature-icon mb-3">
                                    <i class="bi bi-building"></i>
                                </div>
                                <h5 class="fw-bold">Club Management</h5>
                                <p class="text-muted mb-0">Create and organize clubs with categories and descriptions</p>
                            </div>
                        </div>

                        <!-- Feature 2 -->
                        <div class="col-md-4">
                            <div class="feature-box text-center p-4 rounded-3">
                                <div class="feature-icon mb-3">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                                <h5 class="fw-bold">Member Tracking</h5>
                                <p class="text-muted mb-0">Manage member information and club associations</p>
                            </div>
                        </div>

                        <!-- Feature 3 -->
                        <div class="col-md-4">
                            <div class="feature-box text-center p-4 rounded-3">
                                <div class="feature-icon mb-3">
                                    <i class="bi bi-calendar-event"></i>
                                </div>
                                <h5 class="fw-bold">Activity Planning</h5>
                                <p class="text-muted mb-0">Schedule and track club activities and events</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Key Features -->
            <div class="card border-0 shadow-lg rounded-4 mb-4">
                <div class="card-body p-5">
                    <h2 class="fw-bold mb-4" style="color: #667eea;">
                        <i class="bi bi-lightning-charge me-2"></i>Key Features
                    </h2>

                    <div class="row">
                        <div class="col-md-6">
                            <ul class="feature-list">
                                <li>
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <span>Intuitive dashboard for quick overview</span>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <span>Real-time data updates</span>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <span>Easy member enrollment</span>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <span>Activity scheduling and tracking</span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="feature-list">
                                <li>
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <span>Responsive design for all devices</span>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <span>Modern, sleek interface</span>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <span>Club categorization</span>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    <span>Comprehensive reporting</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Call to Action -->
            <div class="card border-0 shadow-lg rounded-4" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
                <div class="card-body text-center py-5">
                    <h3 class="fw-bold mb-3" style="color: #667eea;">Ready to Get Started?</h3>
                    <p class="text-muted mb-4">Explore the features and start managing your clubs today!</p>
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <a href="{{ route('clubs.index') }}" class="btn btn-lg text-white fw-semibold rounded-3 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="bi bi-building me-2"></i>View Clubs
                        </a>
                        <a href="{{ route('members.index') }}" class="btn btn-lg btn-outline-primary fw-semibold rounded-3">
                            <i class="bi bi-people-fill me-2"></i>View Members
                        </a>
                        <a href="{{ route('activities.index') }}" class="btn btn-lg btn-outline-secondary fw-semibold rounded-3">
                            <i class="bi bi-calendar-event me-2"></i>View Activities
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }

    .card {
        animation: fadeInUp 0.6s ease;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .feature-box {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        transition: all 0.3s ease;
        height: 100%;
    }

    .feature-box:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
    }

    .feature-icon {
        width: 70px;
        height: 70px;
        margin: 0 auto;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
    }

    .feature-list {
        list-style: none;
        padding: 0;
    }

    .feature-list li {
        padding: 12px 0;
        border-bottom: 1px solid #e9ecef;
        display: flex;
        align-items: center;
    }

    .feature-list li:last-child {
        border-bottom: none;
    }

    .btn {
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }
</style>
@endsection
