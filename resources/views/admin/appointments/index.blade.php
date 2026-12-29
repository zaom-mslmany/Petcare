@extends('layouts.app')

@section('title', 'Manage Appointments - PetCare')

@section('content')

<section class="py-5">
    <div class="container">

        {{-- Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <span class="text-success fw-bold">ADMIN PANEL</span>
                <h1 class="fw-bold mt-2">Appointments</h1>
                <p class="text-muted mb-0">
                    View and manage all customer bookings.
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="btn btn-outline-success mt-3 mt-md-0">
                <i class="bi bi-arrow-left me-1"></i>
                Back to Dashboard
            </a>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Appointments Table --}}
        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-header bg-white border-0 p-4">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-calendar-check text-success me-2"></i>
                    All Appointments
                </h5>
            </div>

            <div class="card-body p-0">

                @if ($appointments->count() > 0)

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th class="px-4">#</th>
                                    <th>Owner</th>
                                    <th>Pet</th>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($appointments as $appointment)

                                    <tr>
                                        <td class="px-4">
                                            {{ $appointment->id }}
                                        </td>

                                        <td>
                                            <div class="fw-bold">
                                                {{ $appointment->owner_name }}
                                            </div>

                                            <small class="text-muted">
                                                {{ $appointment->owner_phone }}
                                            </small>
                                        </td>

                                        <td>
                                            <div class="fw-bold">
                                                {{ $appointment->pet->name ?? 'N/A' }}
                                            </div>

                                            <small class="text-muted">
                                                {{ $appointment->pet->type ?? 'N/A' }}
                                            </small>
                                        </td>

                                        <td>
                                            {{ $appointment->service->name ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $appointment->appointment_date->format('M d, Y') }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                                        </td>

                                        {{-- Status --}}
                                        <td>
                                            @if ($appointment->status === 'pending')
                                                <span class="badge bg-warning text-dark">
                                                    Pending
                                                </span>

                                            @elseif ($appointment->status === 'confirmed')
                                                <span class="badge bg-success">
                                                    Confirmed
                                                </span>

                                            @elseif ($appointment->status === 'cancelled')
                                                <span class="badge bg-danger">
                                                    Cancelled
                                                </span>

                                            @else
                                                <span class="badge bg-secondary">
                                                    {{ ucfirst($appointment->status) }}
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Actions --}}
                                        <td>
                                            <div class="d-flex gap-2 flex-wrap">

                                                {{-- Details --}}
                                                <a href="{{ route('admin.appointments.show', $appointment) }}"
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i>
                                                    Details
                                                </a>

                                                @if ($appointment->status === 'pending')

                                                    {{-- Confirm --}}
                                                    <form action="{{ route('admin.appointments.updateStatus', $appointment) }}"
                                                          method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        <input type="hidden"
                                                               name="status"
                                                               value="confirmed">

                                                        <button type="submit"
                                                                class="btn btn-sm btn-success">
                                                            <i class="bi bi-check-lg"></i>
                                                            Confirm
                                                        </button>
                                                    </form>

                                                    {{-- Cancel --}}
                                                    <form action="{{ route('admin.appointments.updateStatus', $appointment) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Are you sure you want to cancel this appointment?')">
                                                        @csrf
                                                        @method('PATCH')

                                                        <input type="hidden"
                                                               name="status"
                                                               value="cancelled">

                                                        <button type="submit"
                                                                class="btn btn-sm btn-outline-danger">
                                                            <i class="bi bi-x-lg"></i>
                                                            Cancel
                                                        </button>
                                                    </form>

                                                @elseif ($appointment->status === 'confirmed')

                                                    {{-- Cancel Confirmed Appointment --}}
                                                    <form action="{{ route('admin.appointments.updateStatus', $appointment) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Are you sure you want to cancel this appointment?')">
                                                        @csrf
                                                        @method('PATCH')

                                                        <input type="hidden"
                                                               name="status"
                                                               value="cancelled">

                                                        <button type="submit"
                                                                class="btn btn-sm btn-outline-danger">
                                                            <i class="bi bi-x-lg"></i>
                                                            Cancel
                                                        </button>
                                                    </form>

                                                @endif

                                            </div>
                                        </td>

                                    </tr>

                                @endforeach
                            </tbody>

                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="p-4">
                        {{ $appointments->links() }}
                    </div>

                @else

                    {{-- Empty State --}}
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x text-muted"
                           style="font-size: 50px;"></i>

                        <h5 class="fw-bold mt-3">
                            No Appointments Found
                        </h5>

                        <p class="text-muted mb-0">
                            Customer bookings will appear here.
                        </p>
                    </div>

                @endif

            </div>
        </div>

    </div>
</section>

@endsection