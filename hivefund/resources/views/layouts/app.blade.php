<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @stack('styles')

        <!-- Scripts -->
        <script src="{{ asset('js/app.js') }}" defer></script>
        @stack('scripts')
    </head>
    <body class="d-flex flex-column min-vh-100">
        <main class="flex-grow-1">
            <header class="py-3 px-3 border-bottom">
                <div class="container-fluid">
                    <div class="row align-items-center gy-3">
                        <section class="col-auto order-1">
                            <h2 class="mb-0"><a href="{{ route('index') }}" class="text-decoration-none text-white fw-bold" style="font-size: 1.8rem;">HiveFund</a></h2>
                        </section>

                        <section class="col-auto order-2 order-md-3 ms-auto d-flex align-items-center gap-3">
                            
                            <div class="d-none d-md-block">
                                @admin
                                <a href="/admin" class="btn-login">Admin</a>
                                @endadmin
                                @org
                                <a href="/organizations/{{ Auth::user()->id }}/dashboard" class="btn-login">Org Dashboard</a>
                                @endorg
                            </div>
                            
                            <div>     
                                @auth
                                <div class="dropdown">
                                    <a href="#" class="d-flex align-items-center link-dark text-decoration-none dropdown-toggle"
                                    id="dropdownUser2" data-bs-toggle="dropdown" aria-expanded="false">
                                        <img src="{{ Auth::user()->profile_picture_url }}" alt="avatar" width="38" height="38" class="rounded-circle object-fit-cover"> 
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownUser2">
                                        @user
                                        <li><a class="dropdown-item" href="#">My Campaigns</a></li>
                                        <li><a class="dropdown-item" href="{{ route('users.show', ['id' => Auth::id()]) }}">Profile</a></li>
                                        @enduser
                                        
                                        @org
                                        <li class="d-md-none"><a class="dropdown-item" href="/organizations/{{ Auth::user()->id }}/dashboard">Dashboard</a></li>
                                        <li><a class="dropdown-item" href="{{ route('organizations.show', ['id' => Auth::id()]) }}">Profile</a></li>
                                        @endorg
                                        @admin
                                        <li class="d-md-none"><a class="dropdown-item" href="/admin">Admin Dashboard</a></li>
                                        @endadmin

                                        <li><a class="dropdown-item" href="{{ route('notifications.index') }}">Notifications</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="{{ url('/logout') }}">Logout</a></li>
                                    </ul>
                                </div>
                                @endauth

                                @guest
                                    <a class="btn-login" href="{{ url('/login') }}">Login</a> 
                                @endguest
                            </div>
                        </section>

                        <section class="col-12 col-md order-3 order-md-2">
                            <form id="search-form" class="w-100 mx-auto" style="max-width: 700px;">
                                <div class="input-group">
                                    <input type="search" id="search-bar" name="q" class="form-control" placeholder="Search..." aria-label="Search">
                                </div>
                            </form>
                        </section>

                    </div>
                </div>
            </header>           
            <nav class="border-top overflow-scroll">
                <div class="container-fluid">
                    <ul class="px-0 my-2 d-flex gap-5 justify-content-center list-unstyled">
                        @foreach ($categories as $category)
                            <li><a class="link-dark text-nowrap" href="/discovery/{{ $category->id }}">{{ $category->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </nav>

            <div style="position: fixed; top: 100px; right: 20px; z-index: 1050; max-width: 400px;">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-lg mb-3" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show shadow-lg" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>

            <section id="content">
                @yield('content')
            </section>
        </main>

        <footer class="mt-5 py-4 flex-shrink-0" style="background-color: #1b3161; color: #f0f4f8;">
            <div class="container">
                <div class="row align-items-center">

                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <h5 class="fw-bold mb-1" style="color: #6a89cc;">HiveFund</h5>
                        <p class="mb-0 small" style="color: #cdd6e0;">
                            &copy; {{ date('Y') }} HiveFund. All rights reserved.
                        </p>
                    </div>

                    <div class="col-md-6 text-center text-md-end">
                        <ul class="list-unstyled d-flex flex-wrap justify-content-center justify-content-md-end gap-3 mb-0 small fw-bold">
                            <li><a href="/about-us" class="text-decoration-none" style="color: #f0f4f8;">About Us</a></li>
                            <li style="color: #f0f4f8;">|</li>
                            <li><a href="/contact-us" class="text-decoration-none" style="color: #f0f4f8;">Contact Us</a></li>
                            <li style="color: #f0f4f8;">|</li>
                            <li><a href="/faq" class="text-decoration-none" style="color: #f0f4f8;">FAQ</a></li>
                            <li style="color: #f0f4f8;">|</li>
                            <li><a href="/main-features" class="text-decoration-none" style="color: #f0f4f8;">Main Features</a></li>
                        </ul>
                    </div>

                </div>
            </div>
        </footer>




    </body>
</html>