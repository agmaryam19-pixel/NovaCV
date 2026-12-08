<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('messages.app_name'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bs-primary: #4f46e5;
            --bs-primary-rgb: 79, 70, 229;
            --bs-link-color: #4f46e5;
            --bs-link-hover-color: #4338ca;
            --bs-success: #22c55e;
            --bs-success-rgb: 34, 197, 94;
            --bs-body-bg: #f8fafc;
            --bs-body-color: #1f2937;
            --bs-border-color: #e5e7eb;
        }

        body {
            background: #f8fafc !important;
            color: #1f2937 !important;
            font-family: "Plus Jakarta Sans", "Segoe UI", "Helvetica Neue", Arial, sans-serif !important;
        }

        a { color: #4f46e5; }
        a:hover { color: #4338ca; }

        .bg-light-subtle { background-color: #f8fafc !important; }
        .card {
            background-color: #ffffff !important;
            border-color: #e5e7eb !important;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .border, hr { border-color: #e5e7eb !important; }
        .text-primary { color: #4f46e5 !important; }
        .text-secondary { color: #6c757d !important; }

        .navbar,
        .card-header,
        .bg-primary {
            background: #ffffff !important;
            color: #1f2937 !important;
            border-color: #e5e7eb !important;
        }

        .btn-primary {
            background-color: #4f46e5 !important;
            border-color: #4f46e5 !important;
            color: #ffffff !important;
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
            background-color: #4338ca !important;
            border-color: #4338ca !important;
        }

        .btn-outline-primary {
            color: #4f46e5 !important;
            border-color: #4f46e5 !important;
        }
        .btn-outline-primary:hover, .btn-outline-primary:focus, .btn-outline-primary:active {
            background-color: #4f46e5 !important;
            border-color: #4f46e5 !important;
            color: #ffffff !important;
        }

        .text-success { color: #22c55e !important; }
        .btn-success {
            background-color: #22c55e !important;
            border-color: #22c55e !important;
            color: #ffffff !important;
        }

        .brand-glow {
            font-weight: 800 !important;
            font-size: 2rem;
            line-height: 1;
            letter-spacing: 0.3px;
            background: linear-gradient(135deg, #7dd3fc, #5eead4, #60a5fa);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent !important;
            text-shadow: 0 0 10px rgba(125, 211, 252, 0.55), 0 0 18px rgba(94, 234, 212, 0.35);
        }

        @media (max-width: 768px) {
            .brand-glow {
                font-size: 1.6rem;
            }
        }

        .global-footer {
            border-top: 1px solid #e5e7eb;
            background: #ffffff;
            margin-top: 0 !important;
        }

        .global-footer .text-muted {
            color: #111827 !important;
            font-size: 0.82rem;
        }

        .minimal-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            text-align: center;
            font-size: 3.2rem;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: 0.2px;
            background: linear-gradient(135deg, #7dd3fc, #5eead4, #60a5fa);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent !important;
            text-shadow: 0 0 10px rgba(125, 211, 252, 0.55), 0 0 18px rgba(94, 234, 212, 0.35);
            text-decoration: none;
            margin-bottom: 1rem;
        }

        .minimal-brand .brand-emoji {
            font-size: 2.5rem;
            line-height: 1;
            background: none !important;
            color: #0f172a !important;
            -webkit-text-fill-color: #0f172a;
            text-shadow: none !important;
        }

        .site-header-fixed {
            position: sticky;
            top: 0;
            z-index: 1050;
            background: #f8fafc;
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-subtle d-flex flex-column min-vh-100">
    <div class="container-fluid px-0 pt-3 site-header-fixed">
        @include('layouts.navigation')
    </div>

    <div class="container-xl pt-2 pb-1 flex-grow-1">
        @if (isset($slot))
            {{ $slot }}
        @else
            @yield('content')
        @endif
    </div>
    @include('layouts.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


