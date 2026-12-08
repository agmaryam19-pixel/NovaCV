<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('messages.app_name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f8fafc;
            font-family: "Plus Jakarta Sans", "Segoe UI", "Helvetica Neue", Arial, sans-serif;
        }

        .guest-main {
            width: 100%;
            flex: 1 0 auto;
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
            font-family: "Plus Jakarta Sans", "Segoe UI", "Helvetica Neue", Arial, sans-serif;
            font-size: 3.2rem;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: 0.2px;
            background: linear-gradient(135deg, #7dd3fc, #5eead4, #60a5fa);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 0 10px rgba(125, 211, 252, 0.55), 0 0 18px rgba(94, 234, 212, 0.35);
            text-decoration: none;
            margin-bottom: 1.2rem;
        }

        .minimal-brand .brand-emoji {
            font-size: 2.5rem;
            line-height: 1;
            background: none !important;
            color: #0f172a !important;
            -webkit-text-fill-color: #0f172a;
            text-shadow: none !important;
        }

        .guest-main {
            background: #ffffff;
            border: 1px solid #e5e7eb !important;
            border-radius: 16px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="guest-body">
    <div class="container-fluid px-0 pt-3 site-header-fixed">
        @include('layouts.navigation')
    </div>
    <div class="guest-main">
        {{ $slot }}
    </div>
    @include('layouts.footer')
</body>
</html>
