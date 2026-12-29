<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PetCare - Veterinary Clinic')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
          @stack('styles')
 
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">

            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-heart-pulse-fill"></i>
                Pet<span>Care.</span>
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav mx-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('services.index') }}">Services</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('booking.create') }}">Book Appointment</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>

                </ul>

                <a href="{{ route('booking.create') }}" class="btn btn-primary-custom">
                    Book a Visit <i class="bi bi-arrow-right ms-1"></i>
                </a>

            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="site-footer" id="contact">

        <div class="container">

            <div class="row g-4">

                <div class="col-lg-4">
                    <h5>
                        <i class="bi bi-heart-pulse-fill"></i>
                        PetCare.
                    </h5>

                    <p>
                        Caring for your pets with love, compassion,
                        and professional veterinary services.
                    </p>
                </div>

                <div class="col-lg-2 col-md-4">
                    <h5>Quick Links</h5>
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('services.index') }}">Services</a>
                    <a href="{{ route('booking.create') }}">Appointments</a>
                </div>

                <div class="col-lg-3 col-md-4">
                    <h5>Contact Us</h5>
                    <p><i class="bi bi-telephone me-2"></i> +20 100 000 0000</p>
                    <p><i class="bi bi-envelope me-2"></i> info@petcare.com</p>
                    <p><i class="bi bi-geo-alt me-2"></i> Egypt</p>
                </div>

                <div class="col-lg-3 col-md-4">
                    <h5>Working Hours</h5>
                    <p>Saturday - Thursday</p>
                    <p>10:00 AM - 10:00 PM</p>
                    <p>Friday: Closed</p>
                </div>

            </div>

            <div class="footer-bottom text-center">
                <p class="mb-0">
                    &copy; {{ date('Y') }} PetCare. All Rights Reserved.
                </p>
            </div>

        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>