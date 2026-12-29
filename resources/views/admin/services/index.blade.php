@extends('layouts.app')

@section('title', 'Manage Services - PetCare')

@section('content')

<section class="py-5">
    <div class="container">

        {{-- Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <span class="text-success fw-bold">ADMIN PANEL</span>
                <h1 class="fw-bold mt-2">Manage Services</h1>
                <p class="text-muted mb-0">
                    Add, edit and manage veterinary services.
                </p>
            </div>

            <div class="d-flex gap-2 mt-3 mt-md-0">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Dashboard
                </a>

                <a href="{{ route('admin.services.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-lg me-1"></i>
                    Add Service
                </a>
            </div>
        </div>

        {{-- Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
      @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Services Table --}}
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-heart-pulse text-success me-2"></i>
                    All Services
                </h5>
            </div>

            <div class="card-body p-0">

                @if ($services->count() > 0)

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th class="px-4">#</th>
                                    <th>Service</th>
                                    <th>Description</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($services as $service)
                                    <tr>
                                        <td class="px-4">{{ $service->id }}</td>

                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                @if ($service->image)
                                                    <img
                                                        src="{{ asset('storage/' . $service->image) }}"
                                                        alt="{{ $service->name }}"
                                                        width="55"
                                                        height="55"
                                                        class="rounded-3"
                                                        style="object-fit: cover;"
                                                    >
                                                @else
                                                    <div class="bg-light rounded-3 p-3">
                                                        <i class="bi bi-heart-pulse text-success"></i>
                                                    </div>
                                                @endif

                                                <span class="fw-bold">
                                                    {{ $service->name }}
                                                </span>
                                            </div>
                                        </td>

                                        <td style="min-width: 200px;">
                                            {{ Str::limit($service->description, 70) }}
                                        </td>

                                        <td class="fw-bold">
                                            {{ number_format($service->price, 2) }}
                                        </td>

                                        <td>
                                            @if ($service->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex gap-2">

                                                <a href="{{ route('admin.services.edit', $service) }}"
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-pencil"></i>
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.services.destroy', $service) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this service?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-trash"></i>
                                                        Delete
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                    <div class="p-4">
                        {{ $services->links() }}
                    </div>

                @else

                    <div class="text-center py-5">
                        <i class="bi bi-clipboard2-x text-muted" style="font-size: 50px;"></i>
                        <h5 class="fw-bold mt-3">No Services Found</h5>
                        <p class="text-muted mb-3">
                            Start by adding your first veterinary service.
                        </p>

                        <a href="{{ route('admin.services.create') }}" class="btn btn-success">
                            Add First Service
                        </a>
                    </div>

                @endif

            </div>
        </div>

    </div>
</section>

@endsection