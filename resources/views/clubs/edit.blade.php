@extends('layouts.app')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header text-center py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 1rem 1rem 0 0 !important;">
                    <h2 class="text-white fw-bold mb-0">
                        <i class="bi bi-pencil-square me-2"></i>Edit Club
                    </h2>
                </div>
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('clubs.update', $club->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Club Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold">
                                <i class="bi bi-building me-2 text-primary"></i>Club Name
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ $club->name }}"
                                   class="form-control form-control-lg rounded-3"
                                   placeholder="Enter club name"
                                   required>
                        </div>

                        <!-- Category -->
                        <div class="mb-4">
                            <label for="category" class="form-label fw-semibold">
                                <i class="bi bi-tag me-2 text-primary"></i>Category
                            </label>
                            <input type="text"
                                   id="category"
                                   name="category"
                                   value="{{ $club->category }}"
                                   class="form-control form-control-lg rounded-3"
                                   placeholder="e.g., Sports, Academic, Arts"
                                   required>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold">
                                <i class="bi bi-card-text me-2 text-primary"></i>Description
                            </label>
                            <textarea id="description"
                                      name="description"
                                      class="form-control form-control-lg rounded-3"
                                      rows="5"
                                      placeholder="Describe the club's purpose and activities..."
                                      required>{{ $club->description }}</textarea>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-lg text-white fw-semibold rounded-3 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="bi bi-check-circle me-2"></i>Update Club
                            </button>
                            <a href="{{ route('clubs.index') }}" class="btn btn-outline-secondary btn-lg rounded-3">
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

    textarea.form-control {
        resize: vertical;
        min-height: 120px;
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
