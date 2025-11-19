@extends('layouts.app')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <h1 class="card-title text-center mb-4 fw-bold">Edit Activity</h1>

                    <form action="{{ route('activities.update', $activity->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Activity Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold">Activity Title</label>
                            <input type="text"
                                   class="form-control form-control-lg"
                                   id="title"
                                   name="title"
                                   value="{{ $activity->title }}"
                                   required>
                        </div>

                        <!-- Event Date -->
                        <div class="mb-3">
                            <label for="event_date" class="form-label fw-semibold">Event Date</label>
                            <input type="date"
                                   class="form-control form-control-lg"
                                   id="event_date"
                                   name="event_date"
                                   value="{{ $activity->event_date }}"
                                   required>
                        </div>

                        <!-- Club Selection -->
                        <div class="mb-4">
                            <label for="club_id" class="form-label fw-semibold">Club</label>
                            <select class="form-select form-select-lg"
                                    id="club_id"
                                    name="club_id"
                                    required>
                                @foreach($clubs as $club)
                                    <option value="{{ $club->id }}"
                                            @if($activity->club_id == $club->id) selected @endif>
                                        {{ $club->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle me-2"></i>Update Activity
                            </button>
                            <a href="{{ route('activities.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Cancel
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
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
    }

    .card {
        border-radius: 1rem;
        backdrop-filter: blur(10px);
        background-color: rgba(255, 255, 255, 0.95);
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5568d3 0%, #6a3f8f 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }

    .card-title {
        color: #667eea;
    }
</style>
@endsection
