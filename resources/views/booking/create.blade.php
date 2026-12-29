@extends('layouts.app')

@section('title', 'Book an Appointment - PetCare')

@section('content')

<!-- Page Header -->
<section class="booking-header">
    <div class="container text-center">
        <span class="section-subtitle">Book Your Visit</span>
        <h1>Make an Appointment</h1>
        <p>Schedule a visit for your lovely pet.</p>
    </div>
</section>

<!-- Booking Form -->
<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="booking-card">

                    <h3>Appointment Details</h3>

                    <p class="text-muted mb-4">
                        Fill in the information below to book your appointment.
                    </p>

                    <!-- Validation Errors -->
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('booking.store') }}" method="POST">
                        @csrf

                        <!-- Owner Information -->
                        <h5 class="mb-3">Owner Information</h5>

                        <div class="mb-3">
                            <label class="form-label">Your Name</label>
                            <input
                                type="text"
                                name="owner_name"
                                class="form-control"
                                value="{{ old('owner_name') }}"
                                placeholder="Enter your full name"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input
                                type="tel"
                                name="owner_phone"
                                class="form-control"
                                value="{{ old('owner_phone') }}"
                                placeholder="Enter your phone number"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Email Address (Optional)</label>
                            <input
                                type="email"
                                name="owner_email"
                                class="form-control"
                                value="{{ old('owner_email') }}"
                                placeholder="Enter your email"
                            >
                        </div>

                        <hr class="my-4">

                        <!-- Pet Information -->
                        <h5 class="mb-3">Pet Information</h5>

                        <div class="mb-3">
                            <label class="form-label">Pet Name</label>
                            <input
                                type="text"
                                name="pet_name"
                                class="form-control"
                                value="{{ old('pet_name') }}"
                                placeholder="Enter your pet's name"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pet Type</label>
                            <select name="pet_type" class="form-select" required>
                                <option value="">Select pet type</option>

                                <option value="Dog" {{ old('pet_type') == 'Dog' ? 'selected' : '' }}>
                                    Dog
                                </option>

                                <option value="Cat" {{ old('pet_type') == 'Cat' ? 'selected' : '' }}>
                                    Cat
                                </option>

                                <option value="Bird" {{ old('pet_type') == 'Bird' ? 'selected' : '' }}>
                                    Bird
                                </option>

                                <option value="Other" {{ old('pet_type') == 'Other' ? 'selected' : '' }}>
                                    Other
                                </option>
                            </select>
                        </div>

                        <hr class="my-4">

                        <!-- Appointment Information -->
                        <h5 class="mb-3">Appointment Information</h5>

                        <div class="mb-3">
                            <label class="form-label">Service</label>
                            <select name="service_id" class="form-select" required>
                                <option value="">Choose a service</option>

                                @foreach($services as $service)
                                    <option
                                        value="{{ $service->id }}"
                                        {{ old('service_id') == $service->id ? 'selected' : '' }}
                                    >
                                        {{ $service->name }} -
                                        {{ number_format($service->price, 2) }} EGP
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Appointment Date</label>
                                <input
                                    type="date"
                                    name="appointment_date"
                                    class="form-control"
                                    value="{{ old('appointment_date') }}"
                                    min="{{ date('Y-m-d') }}"
                                    required
                                >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Appointment Time</label>
                                <input
                                    type="time"
                                    name="appointment_time"
                                    class="form-control"
                                    value="{{ old('appointment_time') }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Additional Notes</label>
                            <textarea
                                name="notes"
                                class="form-control"
                                rows="4"
                                placeholder="Any additional information..."
                            >{{ old('notes') }}</textarea>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn-primary-custom w-100">
                            Confirm Appointment
                            <i class="bi bi-arrow-right ms-2"></i>
                        </button>

                    </form>

                </div>

            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/booking.css') }}">
@endpush