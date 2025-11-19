@extends('layouts.app')
@section('content')
<div class="container py-5">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold" style="color: #667eea;">
                <i class="bi bi-building me-2"></i>Clubs List
            </h1>
            <p class="text-muted">Manage all registered clubs</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('clubs.create') }}" class="btn btn-lg text-white fw-semibold rounded-3 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <i class="bi bi-building-add me-2"></i>Add New Club
            </a>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-lg rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <tr>
                            <th class="text-white fw-semibold py-3 ps-4">ID</th>
                            <th class="text-white fw-semibold py-3">Club Name</th>
                            <th class="text-white fw-semibold py-3">Category</th>
                            <th class="text-white fw-semibold py-3">Description</th>
                            <th class="text-white fw-semibold py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clubs as $club)
                            <tr>
                                <td class="align-middle ps-4 fw-semibold text-muted">{{ $club->id }}</td>
                                <td class="align-middle">
                                    <div class="d-flex align-items-center">
                                        <div class="club-icon me-3">
                                            <i class="bi bi-building"></i>
                                        </div>
                                        <span class="fw-semibold">{{ $club->name }}</span>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <span class="badge bg-info text-dark px-3 py-2">
                                        <i class="bi bi-tag me-1"></i>
                                        {{ $club->category }}
                                    </span>
                                </td>
                                <td class="align-middle">
                                    <div class="description-text">
                                        {{ Str::limit($club->description, 80) }}
                                    </div>
                                </td>
                                <td class="align-middle text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('clubs.edit', $club->id) }}"
                                           class="btn btn-warning btn-sm rounded-start"
                                           data-bs-toggle="tooltip"
                                           title="Edit Club">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <form action="{{ route('clubs.destroy', $club->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this club?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-danger btn-sm rounded-end"
                                                    data-bs-toggle="tooltip"
                                                    title="Delete Club">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-building-x display-1 text-muted d-block mb-3"></i>
                                    <h5 class="text-muted">No clubs found</h5>
                                    <p class="text-muted">Start by adding your first club!</p>
                                    <a href="{{ route('clubs.create') }}" class="btn btn-primary mt-2">
                                        <i class="bi bi-building-add me-2"></i>Add Club
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }

    .club-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .description-text {
        color: #6c757d;
        font-size: 0.9rem;
        line-height: 1.4;
    }

    .table tbody tr {
        transition: all 0.3s ease;
    }

    .table tbody tr:hover {
        background-color: #f8f9fa;
        transform: scale(1.01);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .btn-group .btn {
        transition: all 0.2s ease;
    }

    .btn-group .btn:hover {
        transform: translateY(-2px);
    }

    .card {
        animation: fadeInUp 0.5s ease;
        overflow: hidden;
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

    .badge {
        font-weight: 500;
        font-size: 0.85rem;
    }

    thead tr th:first-child {
        border-radius: 0.5rem 0 0 0;
    }

    thead tr th:last-child {
        border-radius: 0 0.5rem 0 0;
    }
</style>

<script>
    // Initialize Bootstrap tooltips
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>
@endsection
