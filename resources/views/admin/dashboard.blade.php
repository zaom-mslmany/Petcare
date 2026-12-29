@extends('layouts.app')

@section('title', 'Admin Dashboard - PetCare')

@section('content')

<section class="py-5">
    <div class="container">

        {{-- Dashboard Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-5">
            <div>
                <span class="text-success fw-bold">ADMIN PANEL</span>
                <h1 class="fw-bold mt-2">Dashboard</h1>
                <p class="text-muted mb-0">
                    Welcome back, {{ auth()->user()->name }}.
                    Here's an overview of your clinic.
                </p>
            </div>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-danger mt-3 mt-md-0">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    Logout
                </button>
            </form>
        </div>

        {{-- Statistics --}}
        <div class="row g-4">

            {{-- Total Appointments --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Total Appointments</p>
                            <h2 class="fw-bold mb-0">{{ $totalAppointments }}</h2>
                        </div>

                        <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                            <i class="bi bi-calendar-check fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Services --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Total Services</p>
                            <h2 class="fw-bold mb-0">{{ $totalServices }}</h2>
                        </div>

                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                            <i class="bi bi-heart-pulse fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pending Appointments --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Pending Appointments</p>
                            <h2 class="fw-bold mb-0">{{ $pendingAppointments }}</h2>
                        </div>

                        <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                            <i class="bi bi-clock-history fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Confirmed Appointments --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Confirmed Appointments</p>
                            <h2 class="fw-bold mb-0">{{ $confirmedAppointments }}</h2>
                        </div>

                        <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                            <i class="bi bi-check-circle fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Cancelled Appointments --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Cancelled Appointments</p>
                            <h2 class="fw-bold mb-0">{{ $cancelledAppointments }}</h2>
                        </div>

                        <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                            <i class="bi bi-x-circle fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Active Services --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Active Services</p>
                            <h2 class="fw-bold mb-0">{{ $activeServices }}</h2>
                        </div>

                        <div class="bg-info bg-opacity-10 text-info rounded-3 p-3">
                            <i class="bi bi-clipboard-check fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Inactive Services --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Inactive Services</p>
                            <h2 class="fw-bold mb-0">{{ $inactiveServices }}</h2>
                        </div>

                        <div class="bg-secondary bg-opacity-10 text-secondary rounded-3 p-3">
                            <i class="bi bi-clipboard-x fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Quick Actions --}}
        <div class="mt-5">
            <h4 class="fw-bold mb-3">Quick Actions</h4>

            <div class="row g-3">

                {{-- Manage Appointments --}}
                <div class="col-md-6">
                    <a href="{{ route('admin.appointments.index') }}"
                       class="text-decoration-none text-dark">

                        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-calendar2-week text-success fs-2 me-3"></i>

                                <div>
                                    <h5 class="fw-bold mb-1">Manage Appointments</h5>
                                    <p class="text-muted mb-0">
                                        View and manage customer bookings.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </a>
                </div>

                {{-- Manage Services --}}
                <div class="col-md-6">
                    <a href="{{ route('admin.services.index') }}"
                       class="text-decoration-none text-dark">

                        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-clipboard2-pulse text-primary fs-2 me-3"></i>

                                <div>
                                    <h5 class="fw-bold mb-1">Manage Services</h5>
                                    <p class="text-muted mb-0">
                                        Add, edit and manage veterinary services.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </a>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection