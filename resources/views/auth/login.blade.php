@extends('layouts.app')

@section('title', 'Login')

@section('content')
<style>
    .login-page {
        min-height: calc(100vh - 120px);
        background: linear-gradient(180deg, #edf2fb 0%, #e7f1ff 55%, #ffffff 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 0;
    }

    .login-card {
        border: none;
        border-radius: 1.5rem;
        box-shadow: 0 24px 70px rgba(20, 47, 105, 0.12);
    }

    .login-card .card-body {
        padding: 2rem;
    }

    .login-header {
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .login-subtitle {
        color: #6c757d;
    }

    .form-control:focus {
        box-shadow: 0 0 0 0.2rem rgba(34, 100, 255, 0.16);
        border-color: #2264ff;
    }

    .login-footer {
        font-size: 0.9rem;
    }
</style>

<div class="login-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="card login-card overflow-hidden">
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <div class="avatar bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 72px; height: 72px;">
                                <i class="bi bi-shield-lock fs-2"></i>
                            </div>
                            <h3 class="login-header mb-1">Masuk ke PDM</h3>
                            <p class="login-subtitle mb-0">Masukkan email dan password untuk melanjutkan</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form id="loginForm" method="POST" action="{{ route('login.submit') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-group bg-white rounded-pill overflow-hidden">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control border-start-0" id="email" name="email" value="{{ old('email') }}" required placeholder="name@example.com">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group bg-white rounded-pill overflow-hidden">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control border-start-0" id="password" name="password" required placeholder="Masukkan password Anda">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill">Masuk</button>
                        </form>

                        <div id="loginError" class="alert alert-danger mt-3 d-none"></div>

                        <div class="text-center login-footer mt-4">
                            <p class="mb-0">Lupa password? Hubungi administrator jika perlu bantuan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('loginForm').addEventListener('submit', async function (event) {
        event.preventDefault();

        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const errorElement = document.getElementById('loginError');

        errorElement.classList.add('d-none');

        const response = await fetch('/api/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ email, password }),
            credentials: 'same-origin',
        });

        const data = await response.json();

        if (!response.ok) {
            errorElement.textContent = data.message || 'Login gagal. Silakan coba lagi.';
            errorElement.classList.remove('d-none');
            return;
        }

        window.location.href = '/management';
    });
</script>
@endsection
