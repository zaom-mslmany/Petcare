@extends('layouts.app')

@section('title', 'Appointment Details - PetCare')

@section('content')

<section class="py-5">
    <div class="container">

        {{-- Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <span class="text-success fw-bold">ADMIN PANEL</span>
                <h1 class="fw-bold mt-2">Appointment Details</h1>
                <p class="text-muted mb-0">
                    View complete information about this booking.
                </p>
            </div>

            <a href="{{ route('admin.appointments.index') }}"
               class="btn btn-outline-success mt-3 mt-md-0">
                <i class="bi bi-arrow-left me-1"></i>
                Back to Appointments
            </a>
        </div>

        {{-- Status --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <h5 class="fw-bold mb-1">
                        Appointment #{{ $appointment->id }}
                    </h5>

                    <p class="text-muted mb-0">
                        Booking Date: {{ $appointment->created_at->format('M d, Y - h:i A') }}
                    </p>
                </div>

                <div>
                    @if ($appointment->status === 'pending')
                        <span class="badge bg-warning text-dark fs-6">Pending</span>
                    @elseif ($appointment->status === 'confirmed')
                        <span class="badge bg-success fs-6">Confirmed</span>
                    @elseif ($appointment->status === 'cancelled')
                        <span class="badge bg-danger fs-6">Cancelled</span>
                    @else
                        <span class="badge bg-secondary fs-6">
                            {{ ucfirst($appointment->status) }}
                        </span>
                    @endif
                </div>

            </div>
        </div>

        <div class="row g-4">

            {{-- Owner Information --}}
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-4">
                            <i class="bi bi-person text-success me-2"></i>
                            Owner Information
                        </h5>

                        <div class="mb-3">
                            <small class="text-muted d-block">Full Name</small>
                            <span class="fw-semibold">
                                {{ $appointment->owner_name }}
                            </span>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block">Phone Number</small>
                            <span class="fw-semibold">
                                {{ $appointment->owner_phone }}
                            </span>
                        </div>

                        <div>
                            <small class="text-muted d-block">Email Address</small>
                            <span class="fw-semibold">
                                {{ $appointment->owner_email ?: 'Not provided' }}
                            </span>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Pet Information --}}
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-4">
                            <i class="bi bi-heart text-success me-2"></i>
                            Pet Information
                        </h5>

                        <div class="mb-3">
                            <small class="text-muted d-block">Pet Name</small>
                            <span class="fw-semibold">
                                {{ $appointment->pet->name ?? 'N/A' }}
                            </span>
                        </div>

                        <div>
                            <small class="text-muted d-block">Pet Type</small>
                            <span class="fw-semibold">
                                {{ $appointment->pet->type ?? 'N/A' }}
                            </span>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Service Information --}}
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-4">
                            <i class="bi bi-clipboard2-pulse text-success me-2"></i>
                            Service Information
                        </h5>

                        <div class="mb-3">
                            <small class="text-muted d-block">Service Name</small>
                            <span class="fw-semibold">
                                {{ $appointment->service->name ?? 'N/A' }}
                            </span>
                        </div>

                        <div>
                            <small class="text-muted d-block">Service Price</small>
                            <span class="fw-semibold">
                                @if ($appointment->service)
                                    {{ number_format($appointment->service->price, 2) }}
                                @else
                                    N/A
                                @endif
                            </span>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Appointment Information --}}
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-4">
                            <i class="bi bi-calendar-check text-success me-2"></i>
                            Appointment Information
                        </h5>

                        <div class="mb-3">
                            <small class="text-muted d-block">Appointment Date</small>
                            <span class="fw-semibold">
                                {{ $appointment->appointment_date->format('M d, Y') }}
                            </span>
                        </div>

                        <div>
                            <small class="text-muted d-block">Appointment Time</small>
                            <span class="fw-semibold">
                                {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                            </span>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Notes --}}
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-chat-left-text text-success me-2"></i>
                            Additional Notes
                        </h5>

                        <p class="text-muted mb-0">
                            {{ $appointment->notes ?: 'No additional notes provided.' }}
                        </p>

                    </div>
                </div>
            </div>

            {{-- Actions --}}
            @if ($appointment->status === 'pending' || $appointment->status === 'confirmed')
                <div class="col-12">
                    <div class="d-flex gap-2 flex-wrap">

                        @if ($appointment->status === 'pending')
                            <form action="{{ route('admin.appointments.updateStatus', $appointment) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="confirmed">

                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-lg me-1"></i>
                                    Confirm Appointment
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('admin.appointments.updateStatus', $appointment) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to cancel this appointment?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="cancelled">

                            <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-x-lg me-1"></i>
                                Cancel Appointment
                            </button>
                        </form>

                    </div>
                </div>
            @endif

        </div>

    </div>
</section>

@endsection