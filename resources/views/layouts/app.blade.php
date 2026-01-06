<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ env('APP_NAME') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />

    {{-- DataTables CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.bootstrap5.css">

    {{-- Boxicons --}}
    <link href="https://cdn.boxicons.com/fonts/basic/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.boxicons.com/fonts/brands/boxicons-brands.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <style>
        :root {
            --body-color: #E4E9F7;
            --sidebar-color: #FFF;
            --primary-color: #0d6efd;
            --secondary-color: #00b4d8;
            --primary-color-light: #F6F5FF;
            --toggle-color: #DDD;
            --text-color: #707070;
            --tran-02: all 0.2s ease;
            --tran-03: all 0.3s ease;
            --tran-04: all 0.4s ease;
            --tran-05: all 0.5s ease;
        }

        body {
            height: 100vh;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: var(--body-color);
        }

        /* Navbar */
        .navbar {
            margin-left: 250px;
            transition: var(--tran-03);
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }

        .navbar.expanded {
            margin-left: 70px;
        }

        .navbar-brand {
            transition: 0.3s ease-in-out;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
            text-shadow: 0 3px 10px rgba(0, 0, 0, 0.25);
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 250px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: #fff;
            padding: 1rem;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.15);
            z-index: 999;
            transition: var(--tran-03);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-top-right-radius: 20px;
        }

        .sidebar.collapsed {
            width: 70px;
        }

        .sidebar.collapsed .text {
            display: none;
        }

        /* Sidebar Header */
        .sidebar header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .sidebar .image-text {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar .image-text img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 2px solid #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        .header-text .name {
            font-weight: 600;
            font-size: 1rem;
            color: #fff;
        }

        .header-text .profession {
            font-size: 0.8rem;
            color: #e0e0e0;
        }

        /* Toggle Button */
        .toggle-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            font-size: 22px;
            cursor: pointer;
            color: #fff;
            padding: 5px 8px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .toggle-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(180deg);
        }

        /* Menu Links */
        .sidebar .menu-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar .menu-links li {
            margin-bottom: 12px;
        }

        .sidebar .menu-links li a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.6rem 0.9rem;
            color: #f1f1f1;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .sidebar .menu-links li a i {
            font-size: 20px;
            transition: 0.3s;
        }

        .sidebar .menu-links li a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }

        .sidebar .menu-links li a:hover i {
            transform: scale(1.2);
            color: #fff;
        }

        .sidebar .menu-links li.active a {
            background: rgba(255, 255, 255, 0.4);
            color: #fff;
            font-weight: 600;
        }

        /* Logout Button */
        .logout-box button {
            border-radius: 12px;
            font-weight: 500;
            transition: 0.3s;
        }

        .logout-box button:hover {
            background-color: #dc3545 !important;
            transform: scale(1.05);
        }

        /* Main Content */
        main {
            margin-left: 250px;
            padding: 1rem;
            transition: var(--tran-03);
        }

        main.expanded {
            margin-left: 70px;
        }
    </style>
</head>

<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg shadow-sm px-3">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold fs-4 text-white" href="#">
                <i class="fas fa-clipboard-list"></i>
                <span>rapat.id</span>
            </a>

            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-3 text-white">
                    <i class="fas fa-user-circle"></i> {{ auth('admin')->user()->name }}
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" id="profileDropdown" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-cog"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.profile') }}">
                                <i class="fas fa-user me-2"></i> Profil
                            </a>
                        </li>
                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>


    {{-- Sidebar --}}
    <nav class="sidebar" id="sidebar">
        <div>
            {{-- Header dengan avatar --}}
            <header>
                <div class="image-text">
                    <span class="image">
                        <img src="{{ asset('images/logo.png') }}" alt="logo">
                    </span>
                    <div class="text header-text">
                        <span class="name">{{ auth('admin')->user()->name }}</span>
                        <span class="profession">Administrator</span>
                    </div>
                </div>
                <button class="toggle-btn" id="toggleSidebar">
                    <i class='bx bx-menu'></i>
                </button>
            </header>

            {{-- Menu --}}
            <ul class="menu-links">
                <li class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}"><i class='bx bx-home'></i><span class="text">Dashboard</span></a>
                </li>
                <li class="nav-link {{ request()->routeIs('presence.*') ? 'active' : '' }}">
                    <a href="{{ route('presence.index') }}"><i class='bx bx-calendar'></i><span class="text">Daftar Rapat</span></a>
                </li>
                <li class="nav-link {{ request()->routeIs('documentation.*') ? 'active' : '' }}">
                    <a href="{{ route('documentation.index') }}">
                        <i class='bx bx-folder'></i>
                        <span class="text">Dokumentasi</span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- Logout --}}
        <div class="logout-box">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="text">Logout</span>
                </button>
            </form>
        </div>
    </nav>

    {{-- Main Content --}}
    <main id="mainContent">
        @yield('content')
    </main>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.bootstrap5.js"></script>

    <script>
        $(document).ready(function () {
            $('#myTable').DataTable({ responsive: true });

            // Toggle sidebar
            $('#toggleSidebar').on('click', function () {
                $('#sidebar').toggleClass('collapsed');
                $('#mainContent').toggleClass('expanded');
                $('.navbar').toggleClass('expanded');

                // Ganti icon tombol
                if ($('#sidebar').hasClass('collapsed')) {
                    $(this).html("<i class='bx bx-chevron-right'></i>");
                } else {
                    $(this).html("<i class='bx bx-chevron-left'></i>");
                }
            });
        });
    </script>

    @stack('js')
</body>
</html>
