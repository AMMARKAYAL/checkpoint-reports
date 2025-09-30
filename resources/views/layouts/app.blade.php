<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            direction: rtl;
            text-align: right;
            font-family: 'Tahoma', sans-serif;
            background-color: #f8f9fa;
        }

        /* النافبار */
        nav.navbar-custom {
            background: linear-gradient(90deg, #013c38, #02665f);
            color: #fff;
            border-radius: 0 0 15px 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        nav.navbar-custom img {
            height: 40px;
            border-radius: 8px;
        }
        nav.navbar-custom .btn-link {
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            padding: 6px 10px;
            transition: 0.3s;
        }
        nav.navbar-custom .btn-link:hover {
            background-color: rgba(255,255,255,0.15);
        }

        /* أيقونة المستخدم */
        .user-icon {
            width: 38px;
            height: 38px;
            background-color: #e5e7eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #374151;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* زر تسجيل الخروج */
        .logout-btn {
            color: #ef4444 !important;
            font-weight: bold;
            border-radius: 8px;
            transition: 0.3s;
        }
        .logout-btn:hover {
            background-color: #fee2e2 !important;
            color: #b91c1c !important;
        }

        /* السايدبار */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #ffffff, #f0fdfa);
            border-left: 2px solid #e5e7eb;
            border-radius: 15px 0 0 15px;
            box-shadow: -2px 0 8px rgba(0,0,0,0.1);
            padding: 20px 15px;
        }
        .sidebar .nav-link {
            color: #374151;
            font-weight: 600;
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: all 0.3s ease-in-out;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: linear-gradient(90deg, #013e39, #02796f);
            color: #fff !important;
            box-shadow: 0 3px 6px rgba(0,0,0,0.15);
            transform: translateX(-3px);
        }

        /* المحتوى */
        .content-card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            background-color: #fff;
            padding: 20px;
        }
    </style>
</head>
<body>
    <!-- النافبار -->
    <nav x-data="{ open: false }" class="navbar-custom shadow-sm mb-3">
        <div class="container-fluid px-4">
            <div class="d-flex justify-content-between align-items-center" style="height: 65px;">

                <!-- يسار: اسم المستخدم + تسجيل الخروج -->
                <div class="d-flex align-items-center gap-3">
                    <div class="user-icon">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="btn btn-link text-white fw-semibold dropdown-toggle p-0">
                                {{ Auth::user()->name }}
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        class="logout-btn"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                    <i class="bi bi-box-arrow-right me-1 text-danger"></i> {{ __('تسجيل الخروج') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>

                <!-- يمين: Logo -->
                <div>
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('photo.png') }}" alt="Logo">
                    </a>
                    
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- سايدبار -->
            <div class="col-md-2 sidebar py-3 order-md-first">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                            التقاريرالجمركية
                        </a>
                    </li>
                    @if(auth()->user()->hasRole('admin'))
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            المستخدمون
                        </a>
                    </li>
                    @endif
                </ul>
            </div>

            <!-- المحتوى -->
            <div class="col-md-10 py-4">
                <div class="content-card">
                    @if (isset($header))
                        <div class="mb-4">
                            {{ $header }}
                        </div>
                    @endif

                    <main>
                        {{ $slot }}
                    </main>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
