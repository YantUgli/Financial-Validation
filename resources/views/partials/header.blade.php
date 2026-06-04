<header>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm fixed-top"
        style="background: linear-gradient(90deg, #0A2FCC, #0D47FF); border-bottom: 3px solid #E10600;">
        <div class="container">

            <!-- Logo + Nama Perusahaan -->
            <a href="/" class="navbar-brand d-flex align-items-center gap-3">
                <img src="{{ asset('assets/image/pdm_logo.png') }}"
                    alt="PT. Prima Dwimitra"
                    style="height:45px;">

                <div class="d-flex flex-column lh-sm">
                    <span style="font-size:15px; font-weight:600; color:#ffffff;">
                        PT. Prima Dwimitra
                    </span>
                    <small style="font-size:11px; color:#FFD6D4;">
                        Project Financial Validation System
                    </small>
                </div>
            </a>

            <!-- Toggle -->
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">

                <!-- Left -->
                <ul class="navbar-nav me-auto gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link nav-hover {{ request()->is('/') ? 'active' : '' }}"
                            href="/">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-hover {{ request()->is('projects*') ? 'active' : '' }}" href="/projects">Project List</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link nav-hover {{ request()->is('management*') ? 'active' : '' }}"
                                href="/management">
                                Management
                            </a>
                        </li>
                        
                        @if(auth()->user()->role === 'superadmin')
                            <li class="nav-item">
                                <a class="nav-link nav-hover {{ request()->is('user') ? 'active' : '' }}"
                                    href="/user">
                                    User Management
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>
                <ul class="navbar-nav ms-auto gap-lg-3">
                    @auth
                        <li class="nav-item">
                            <span class="navbar-text text-white">{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-hover" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link nav-hover {{ request()->is('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
                        </li>
                        <!-- <li class="nav-item">
                            <a class="nav-link nav-hover {{ request()->is('register') ? 'active' : '' }}" href="{{ route('register') }}">Register</a>
                        </li> -->
                    @endauth
                </ul>
                @auth
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @endauth
            </div>
        </div>
    </nav>
</header>