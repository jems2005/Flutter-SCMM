@extends('layouts.app')
@section('content')
<div class="welcome-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Main Welcome Section -->
                <div class="text-center welcome-content">
                    <div class="icon-wrapper mb-4">
                        <i class="bi bi-award-fill"></i>
                    </div>
                    <h1 class="display-1 fw-bold gradient-text mb-4 animate-title">
                        Welcome to SCMM
                    </h1>
                    <p class="lead mb-5 text-muted animate-subtitle">
                        Manage your school clubs, members, and activities with a modern, powerful platform designed for efficiency and ease.
                    </p>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-3 justify-content-center flex-wrap mb-5 animate-buttons">
                        <a href="{{ route('clubs.index') }}" class="btn btn-primary btn-lg rounded-pill px-5 py-3 shadow-lg">
                            <i class="bi bi-building me-2"></i>Explore Clubs
                        </a>
                        <a href="{{ route('about') }}" class="btn btn-outline-primary btn-lg rounded-pill px-5 py-3">
                            <i class="bi bi-info-circle me-2"></i>Learn More
                        </a>
                    </div>
                </div>

                <!-- Feature Cards -->
                <div class="row g-4 mt-5">
                    <!-- Card 1 -->
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-card-icon">
                                <i class="bi bi-building-check"></i>
                            </div>
                            <h4 class="fw-bold mb-3">Club Management</h4>
                            <p class="text-muted mb-4">Organize and manage all your school clubs in one centralized platform.</p>
                            <a href="{{ route('clubs.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                View Clubs <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-card-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <h4 class="fw-bold mb-3">Member Tracking</h4>
                            <p class="text-muted mb-4">Keep track of all members and their club affiliations effortlessly.</p>
                            <a href="{{ route('members.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                View Members <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-card-icon">
                                <i class="bi bi-calendar-event"></i>
                            </div>
                            <h4 class="fw-bold mb-3">Activity Planning</h4>
                            <p class="text-muted mb-4">Schedule and monitor club activities and events with ease.</p>
                            <a href="{{ route('activities.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                View Activities <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Stats Section -->
                <div class="row mt-5 pt-5">
                    <div class="col-md-12">
                        <div class="stats-container">
                            <div class="row text-center">
                                <div class="col-md-4 mb-4">
                                    <div class="stat-item">
                                        <i class="bi bi-building display-4 text-primary mb-3"></i>
                                        <h2 class="display-4 fw-bold gradient-text">{{ \App\Models\Club::count() }}</h2>
                                        <p class="text-muted">Active Clubs</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <div class="stat-item">
                                        <i class="bi bi-people-fill display-4 text-primary mb-3"></i>
                                        <h2 class="display-4 fw-bold gradient-text">{{ \App\Models\Member::count() }}</h2>
                                        <p class="text-muted">Total Members</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <div class="stat-item">
                                        <i class="bi bi-calendar-check display-4 text-primary mb-3"></i>
                                        <h2 class="display-4 fw-bold gradient-text">{{ \App\Models\Activity::count() }}</h2>
                                        <p class="text-muted">Scheduled Activities</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        position: relative;
        overflow-x: hidden;
    }

    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background:
            radial-gradient(circle at 20% 50%, rgba(102, 126, 234, 0.3) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(118, 75, 162, 0.3) 0%, transparent 50%);
        pointer-events: none;
        z-index: 0;
    }

    .welcome-container {
        position: relative;
        z-index: 1;
        padding: 100px 0;
    }

    .icon-wrapper {
        animation: float 3s ease-in-out infinite;
    }

    .icon-wrapper i {
        font-size: 5rem;
        background: linear-gradient(135deg, #ffd89b 0%, #19547b 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        filter: drop-shadow(0 0 20px rgba(255, 216, 155, 0.5));
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }

    .gradient-text {
        background: linear-gradient(135deg, #fff 0%, #e0e7ff 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-shadow: none;
    }

    .animate-title {
        animation: fadeInUp 0.8s ease;
    }

    .animate-subtitle {
        animation: fadeInUp 1s ease;
        color: rgba(255, 255, 255, 0.9) !important;
    }

    .animate-buttons {
        animation: fadeInUp 1.2s ease;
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

    .btn-primary {
        background: linear-gradient(135deg, #ffd89b 0%, #19547b 100%);
        border: none;
        transition: all 0.3s ease;
        font-weight: 600;
    }

    .btn-primary:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(255, 216, 155, 0.4);
        background: linear-gradient(135deg, #19547b 0%, #ffd89b 100%);
    }

    .btn-outline-primary {
        border: 2px solid rgba(255, 255, 255, 0.8);
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-outline-primary:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: white;
        color: white;
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(255, 255, 255, 0.2);
    }

    .feature-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 40px 30px;
        text-align: center;
        transition: all 0.4s ease;
        height: 100%;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        animation: fadeInUp 1.4s ease;
    }

    .feature-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 20px 60px rgba(102, 126, 234, 0.3);
    }

    .feature-card-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 25px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .feature-card:hover .feature-card-icon {
        transform: rotate(360deg) scale(1.1);
    }

    .feature-card-icon i {
        font-size: 2.5rem;
        color: white;
    }

    .stats-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 60px 40px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        animation: fadeInUp 1.6s ease;
    }

    .stat-item {
        transition: all 0.3s ease;
    }

    .stat-item:hover {
        transform: scale(1.1);
    }

    .stat-item .gradient-text {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>
@endsection
