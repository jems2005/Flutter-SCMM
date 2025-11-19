@extends('layouts.app')
@section('content')
<div class="container py-5">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold" style="color: #667eea;">
                <i class="bi bi-people-fill me-2"></i>Members List
            </h1>
            <p class="text-muted">Manage all club members</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('members.create') }}" class="btn btn-lg text-white fw-semibold rounded-3 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <i class="bi bi-person-plus-fill me-2"></i>Add New Member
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
                            <th class="text-white fw-semibold py-3">Member Name</th>
                            <th class="text-white fw-semibold py-3">Email</th>
                            <th class="text-white fw-semibold py-3">Club</th>
                            <th class="text-white fw-semibold py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $member)
                            <tr>
                                <td class="align-middle ps-4 fw-semibold text-muted">{{ $member->id }}</td>
                                <td class="align-middle">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-3">
                                            {{ strtoupper(substr($member->name, 0, 1)) }}
                                        </div>
                                        <span class="fw-semibold">{{ $member->name }}</span>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <i class="bi bi-envelope me-2 text-muted"></i>
                                    <span class="text-muted">{{ $member->email ?? 'N/A' }}</span>
                                </td>
                                <td class="align-middle">
                                    <span class="badge bg-primary px-3 py-2">
                                        <i class="bi bi-building me-1"></i>
                                        {{ $member->club->name }}
                                    </span>
                                </td>
                                <td class="align-middle text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('members.edit', $member->id) }}"
                                           class="btn btn-warning btn-sm rounded-start"
                                           data-bs-toggle="tooltip"
                                           title="Edit Member">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <form action="{{ route('members.destroy', $member->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this member?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-danger btn-sm rounded-end"
                                                    data-bs-toggle="tooltip"
                                                    title="Delete Member">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-person-x display-1 text-muted d-block mb-3"></i>
                                    <h5 class="text-muted">No members found</h5>
                                    <p class="text-muted">Start by adding your first member!</p>
                                    <a href="{{ route('members.create') }}" class="btn btn-primary mt-2">
                                        <i class="bi bi-person-plus-fill me-2"></i>Add Member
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

    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.1rem;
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
