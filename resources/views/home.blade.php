@extends('layouts.app')

@section('title', 'Home - PetCare Veterinary Clinic')

@section('content')

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-75">

            <div class="col-lg-6 py-5">
                <span class="hero-badge">
                    <i class="bi bi-heart-fill me-2"></i>
                    Trusted Veterinary Care
                </span>

                <h1 class="hero-title mt-4">
                    Your Pets Deserve
                    <span>The Best Care.</span>
                </h1>

                <p class="hero-description mt-4">
                    Professional veterinary care with love and compassion.
                    We're here to keep your furry friends healthy and happy.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('booking.create') }}" class="btn btn-primary-custom btn-lg">
                        Book an Appointment
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>

                    <a href="{{ route('services.index') }}" class="btn btn-outline-custom btn-lg">
                        Our Services
                    </a>
                </div>

                <div class="hero-trust mt-5">
                    <div class="trust-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <strong>Care You Can Trust</strong>
                        <p>Your pet's health is our priority.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 py-5">
                <div class="hero-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1573865526739-10659fec78a5?w=900"
                         alt="Happy pet"
                         class="hero-image">

                    <div class="floating-card">
                        <i class="bi bi-heart-fill"></i>
                        <div>
                            <strong>Made With Love</strong>
                            <small>For Every Pet</small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Features -->
<section class="features-section py-4">
    <div class="container">
        <div class="row g-4 text-center">

            <div class="col-md-4">
                <i class="bi bi-heart-pulse feature-icon"></i>
                <h5>Professional Care</h5>
                <p>Quality veterinary services for your pets.</p>
            </div>

            <div class="col-md-4">
                <i class="bi bi-calendar-check feature-icon"></i>
                <h5>Easy Booking</h5>
                <p>Book your visit in just a few simple steps.</p>
            </div>

            <div class="col-md-4">
                <i class="bi bi-emoji-smile feature-icon"></i>
                <h5>Friendly Environment</h5>
                <p>A comfortable experience for every pet.</p>
            </div>

        </div>
    </div>
</section>

<!-- Services -->
<section class="section-padding">
    <div class="container">

        <div class="text-center mb-5">
            <span class="section-subtitle">What We Offer</span>
            <h2 class="section-title mt-2">Our Veterinary Services</h2>
            <p class="text-muted mt-3">
                Complete care to keep your beloved pets healthy.
            </p>
        </div>

        <div class="row g-4">
            @forelse($services as $service)

                <div class="col-md-6 col-lg-4">
                    <div class="service-card h-100">

                        @if($service->image)
                            <img src="{{ asset('storage/' . $service->image) }}"
                                 class="service-image"
                                 alt="{{ $service->name }}">
                        @else
                            <div class="service-placeholder">
                                <i class="bi bi-heart-pulse"></i>
                            </div>
                        @endif

                        <div class="p-4">
                            <h4>{{ $service->name }}</h4>

                            <p class="text-muted">
                            {{ Str::limit($service->description ?? 'Professional care for your beloved pets.', 100) }}
                            </p>

                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="service-price">
                                    {{ number_format($service->price, 2) }} EGP
                                </strong>

                                <a href="{{ route('booking.create') }}" class="service-link">
                                    Book Now <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Our services will be available soon.</p>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('services.index') }}" class="btn btn-primary-custom">
                View All Services
            </a>
        </div>

    </div>
</section>

<!-- About -->
<section class="about-section section-padding">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1628009368231-7bb7cfcb0def?w=900"
                     alt="Veterinary care"
                     class="about-image">
            </div>

            <div class="col-lg-6">
                <span class="section-subtitle">About PetCare</span>

                <h2 class="section-title mt-3">
                    Caring For Your Pets Like Family
                </h2>

                <p class="text-muted mt-4">
                    At PetCare, we believe every pet deserves attention,
                    kindness, and quality healthcare.
                </p>

                <div class="about-point">
                    <i class="bi bi-check-circle-fill"></i>
                    Compassionate Veterinary Care
                </div>

                <div class="about-point">
                    <i class="bi bi-check-circle-fill"></i>
                    Convenient Online Appointments
                </div>

                <div class="about-point">
                    <i class="bi bi-check-circle-fill"></i>
                    Personalized Attention
                </div>

                <a href="{{ route('booking.create') }}" class="btn btn-primary-custom mt-4">
                    Book Your Visit
                </a>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container text-center">
        <h2>Give Your Pet The Care They Deserve</h2>
        <p>Schedule your next veterinary appointment with us today.</p>

        <a href="{{ route('booking.create') }}" class="btn btn-light btn-lg mt-3">
            Book an Appointment
            <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
</section>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush