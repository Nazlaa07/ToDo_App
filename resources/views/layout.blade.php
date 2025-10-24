<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <title>Todo App</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <link rel="shortcut icon" href="{{ asset('assets/img/list.png') }}" type="image/x-icon">

    <style>
        body {
            background: #f5f6fa;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }

        nav.navbar {
            background: linear-gradient(90deg, #0d6efd, #00b4d8);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        nav.navbar a.navbar-brand {
            color: #fff !important;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        nav.navbar a.nav-link {
            color: #f1f1f1 !important;
            transition: 0.3s;
        }

        nav.navbar a.nav-link:hover {
            color: #fff;
            text-decoration: underline;
        }

        .content-container {
            margin-top: 40px;
            margin-bottom: 40px;
        }

        footer {
            background: #fff;
            border-top: 1px solid #ddd;
            text-align: center;
            padding: 15px 0;
            color: #777;
            font-size: 14px;
        }
    </style>
</head>

<body>
    {{-- ✅ Navbar hanya muncul jika user sudah login --}}
    @if (Auth::check())
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('todo.index') }}">
                <i class="fa-solid fa-list-check me-2"></i> Todo App
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <div class="navbar-nav">
                    <a class="nav-link" href="{{ route('todo.index') }}">
                        <i class="fa-solid fa-database me-1"></i> Data
                    </a>
                    <a class="nav-link" href="{{ route('todo.create') }}">
                        <i class="fa-solid fa-plus me-1"></i> Create
                    </a>
                    <a class="nav-link text-warning" href="/logout">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>
    @endif

    {{-- 📦 Konten utama --}}
    <div class="container content-container">
        @yield('content')
    </div>

    {{-- 🦶 Footer --}}
    <footer>
        &copy; {{ date('Y') }} Todo App | Nazla
    </footer>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
