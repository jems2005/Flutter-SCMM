@extends('layouts.app')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header text-center py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 1rem 1rem 0 0 !important;">
                    <h2 class="text-white fw-bold mb-0">Add New Activity</h2>
                </div>
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('activities.store') }}" method="POST">
                        @csrf

                        <!-- Activity Name -->
                        <div class="mb-4">
                            <label for="title" class="form-label fw-semibold">
                                <i class="bi bi-pencil-square me-2 text-primary"></i>Activity Name
                            </label>
                            <input type="text"
                                   id="title"
                                   name="title"
                                   class="form-control form-control-lg rounded-3"
                                   placeholder="Enter activity name"
                                   required>
                        </div>

                        <!-- Event Date -->
                        <div class="mb-4">
                            <label for="event_date" class="form-label fw-semibold">
                                <i class="bi bi-calendar-event me-2 text-primary"></i>Event Date
                            </label>
                            <input type="date"
                                   id="event_date"
                                   name="event_date"
                                   class="form-control form-control-lg rounded-3"
                                   required>
                        </div>

                        <!-- Club Selection -->
                        <div class="mb-4">
                            <label for="club_id" class="form-label fw-semibold">
                                <i class="bi bi-people-fill me-2 text-primary"></i>Select Club
                            </label>
                            <select id="club_id"
                                    name="club_id"
                                    class="form-select form-select-lg rounded-3"
                                    required>
                                <option value="" disabled selected>Choose a club...</option>
                                @foreach($clubs as $club)
                                    <option value="{{ $club->id }}">{{ $club->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-lg text-white fw-semibold rounded-3 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="bi bi-check-circle me-2"></i>Save Activity
                            </button>
                            <a href="{{ route('activities.index') }}" class="btn btn-outline-secondary btn-lg rounded-3">
                                <i class="bi bi-x-circle me-2"></i>Cancel
                            </a>
                        </div>
                    </form>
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
        animation: fadeInUp 0.5s ease;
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

    .form-control:focus,
    .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    }

    .btn[type="submit"]:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4) !important;
        background: linear-gradient(135deg, #5568d3 0%, #6a3f8f 100%) !important;
        transition: all 0.3s ease;
    }

    .btn-outline-secondary:hover {
        transform: translateY(-1px);
        transition: all 0.2s ease;
    }
</style>
@endsection
