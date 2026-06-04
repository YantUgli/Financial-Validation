@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-5 text-center fw-bold display-5" style="color: #0D47FF;">Management List</h2>

    @php
        $role = auth()->user()->role ?? null;
        $canAccessAdmin = in_array($role, ['admin', 'superadmin'], true);
        $canAccessDirektor = in_array($role, ['direktur', 'superadmin'], true);
        $canAccessReport = $role === 'superadmin';
    @endphp

    @if (! $role)
        <div class="alert alert-warning">Anda tidak memiliki hak akses yang valid.</div>
    @else
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <!-- Form Proyek Card -->
            <div class="col">
                <div class="card h-100 border rounded-3 product-card {{ !$canAccessAdmin ? 'opacity-75' : '' }}">
                    <div style="position: relative;">
                        <img src="{{ asset('assets/image/admin.jpg') }}" alt="Admin" class="card-img-top card-img-full">
                        @if (!$canAccessAdmin)
                            <div class="badge bg-danger position-absolute top-0 end-0 m-2">Admin Only</div>
                        @endif
                    </div>
                    <div class="card-body text-center">
                        <h4 class="card-title fw-bold" style="color: #1B3A2F;">Form Proyek</h4>
                        <p class="text-muted mb-3">Halaman Formulir Proyek</p>
                        @if ($canAccessAdmin)
                            <a href="{{ route('superadmin.admin-index') }}" class="btn btn-primary w-100 product-btn">Masuk</a>
                        @else
                            <button type="button" class="btn btn-secondary w-100" onclick="showAccessWarning('Admin')">Masuk</button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Persetujuan Direktur Card -->
            <div class="col">
                <div class="card h-100 border rounded-3 product-card {{ !$canAccessDirektor ? 'opacity-75' : '' }}">
                    <div style="position: relative;">
                        <img src="{{ asset('assets/image/direktur.jpg') }}" alt="Direktur" class="card-img-top card-img-full">
                        @if (!$canAccessDirektor)
                            <div class="badge bg-danger position-absolute top-0 end-0 m-2">Direktur Only</div>
                        @endif
                    </div>
                    <div class="card-body text-center">
                        <h4 class="card-title fw-bold" style="color: #1B3A2F;">Persetujuan Direktur</h4>
                        <p class="text-muted mb-3">Halaman Direktur</p>
                        @if ($canAccessDirektor)
                            <a href="{{ route('superadmin.direktur-index') }}" class="btn btn-primary w-100 product-btn">Masuk</a>
                        @else
                            <button type="button" class="btn btn-secondary w-100" onclick="showAccessWarning('Direktur')">Masuk</button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Laporan Card -->
            <div class="col">
                <div class="card h-100 border rounded-3 product-card {{ !$canAccessReport ? 'opacity-75' : '' }}">
                    <div style="position: relative;">
                        <img src="{{ asset('assets/image/superadmin.jpg') }}" alt="Super Admin" class="card-img-top card-img-full">
                        @if (!$canAccessReport)
                            <div class="badge bg-danger position-absolute top-0 end-0 m-2">Super Admin Only</div>
                        @endif
                    </div>
                    <div class="card-body text-center">
                        <h4 class="card-title fw-bold" style="color: #1B3A2F;">Laporan</h4>
                        <p class="text-muted mb-3">Halaman Laporan</p>
                        @if ($canAccessReport)
                            <a href="{{ route('superadmin.report') }}" class="btn btn-primary w-100 product-btn">Masuk</a>
                        @else
                            <button type="button" class="btn btn-secondary w-100" onclick="showAccessWarning('Super Admin')">Masuk</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
    }

    .card-img-full {
        width: 100%;
        height: 250px;
        object-fit: cover;
        object-position: top;
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
    }

    .product-btn {
        background-color: #0D47FF;
        color: #fff;
        border: none;
        transition: all 0.2s ease;
    }

    .product-btn:hover {
        background-color: #0752B8;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .card-img-full {
            height: 200px;
        }
    }
</style>
@endsection