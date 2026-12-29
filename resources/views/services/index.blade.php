@extends('layouts.app')

@section('title', 'Our Services - PetCare')

@section('content')

<!-- Page Header -->
<section class="services-header">
    <div class="container text-center">
        <span class="section-subtitle">What We Offer</span>
        <h1>Our Veterinary Services</h1>
        <p>
            Professional care and attention for your beloved pets.
        </p>
    </div>
</section>

<!-- Services List -->
<section class="section-padding">
    <div class="container">

        <div class="row g-4">

            @forelse($services as $service)

                <div class="col-md-6 col-lg-4">
                    <div class="service-card h-100">

                        @if($service->image)
                            <img
                                src="{{ asset('storage/' . $service->image) }}"
                                alt="{{ $service->name }}"
                                class="service-image">
                        @else
                            <div class="service-placeholder">
                                <i class="bi bi-heart-pulse"></i>
                            </div>
                        @endif

                        <div class="p-4">
                            <h4>{{ $service->name }}</h4>

                            <p class="text-muted">
                             {{ $service->description ?? 'Professional care for your beloved pets.' }}
                            </p>

                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="service-price">
                                    {{ number_format($service->price, 2) }} EGP
                                </strong>

                                <a href="{{ route('booking.create') }}" class="service-link">
                                    Book Now
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            @empty

                <div class="col-12 text-center py-5">
                    <i class="bi bi-heart-pulse display-3 text-muted"></i>
                    <h4 class="mt-3">No Services Available Yet</h4>
                    <p class="text-muted">
                        Our services will be available soon.
                    </p>
                </div>

            @endforelse

        </div>

    </div>
</section>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/services.css') }}">
@endpush