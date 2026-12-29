@extends('layouts.app')

@section('title', 'Edit Service - PetCare')

@section('content')

<section class="py-5">
    <div class="container">

        <div class="mb-4">
            <span class="text-success fw-bold">ADMIN PANEL</span>
            <h1 class="fw-bold mt-2">Edit Service</h1>
            <p class="text-muted">Update veterinary service information.</p>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">

                <form action="{{ route('admin.services.update', $service) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Service Name --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Service Name</label>

                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $service->name) }}"
                               required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Description <span class="text-muted">(Optional)</span>
                        </label>

                        <textarea name="description"
                                  rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Describe the veterinary service...">{{ old('description', $service->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Price --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Price</label>

                        <input type="number"
                               name="price"
                               class="form-control @error('price') is-invalid @enderror"
                               value="{{ old('price', $service->price) }}"
                               min="0"
                               step="0.01"
                               required>

                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Current Image --}}
                    @if ($service->image)
                        <div class="mb-3">
                            <label class="form-label fw-semibold d-block">
                                Current Image
                            </label>

                            <img src="{{ asset('storage/' . $service->image) }}"
                                 alt="{{ $service->name }}"
                                 width="150"
                                 height="120"
                                 class="rounded-3"
                                 style="object-fit: cover;">
                        </div>
                    @endif

                    {{-- New Image --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Change Image (Optional)
                        </label>

                        <input type="file"
                               name="image"
                               class="form-control @error('image') is-invalid @enderror"
                               accept="image/png,image/jpeg,image/webp">

                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Leave empty to keep the current image.
                            JPG, PNG or WEBP. Maximum size: 2MB.
                        </small>
                    </div>

                    {{-- Active Status --}}
                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input"
                               type="checkbox"
                               name="is_active"
                               value="1"
                               id="is_active"
                               @checked(old('is_active', $service->is_active))>

                        <label class="form-check-label fw-semibold" for="is_active">
                            Active Service
                        </label>
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-check-lg me-1"></i>
                            Update Service
                        </button>

                        <a href="{{ route('admin.services.index') }}"
                           class="btn btn-outline-secondary px-4">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</section>

@endsection