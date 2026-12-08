@extends('layouts.app')

@section('title', __('messages.cv_list'))

@section('content')
<style>
    .cv-index-page {
        --cv-bg-start: #c7e9f1;
        --cv-bg-mid: #7dd3fc;
        --cv-bg-end: #5eead4;
        --cv-surface: #ffffff;
        --cv-text: #1f2937;
        --cv-muted: #4b5563;
        --cv-border: #e5e7eb;
        --cv-primary: #111827;
        --cv-primary-hover: #000000;
        --cv-info: #38bdf8;
        --cv-info-hover: #0ea5e9;
        --cv-danger-soft: #ef4444;
        color: #1f2937 !important;
    }

    .cv-index-shell {
        background: linear-gradient(135deg, var(--cv-bg-start), var(--cv-bg-mid), var(--cv-bg-end)) !important;
        border-radius: 0 !important;
        width: 100vw;
        margin-left: calc(50% - 50vw) !important;
        margin-right: calc(50% - 50vw) !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        padding: 1.25rem clamp(1rem, 3vw, 2.5rem) !important;
        min-height: calc(100vh - 120px);
        box-shadow: 0 18px 34px rgba(2, 132, 199, 0.22) !important;
    }

    .bg-light-subtle { background-color: var(--cv-surface) !important; }
    .text-secondary { color: var(--cv-muted) !important; }
    .text-primary { color: #0f766e !important; }
    .bg-primary-subtle { background-color: #ecfeff !important; }
    .border-primary-subtle { border-color: var(--cv-border) !important; }

    .cv-index-page .soft-card,
    .cv-index-page .card {
        background-color: var(--cv-surface) !important;
        border: 1px solid var(--cv-border) !important;
        border-radius: 16px !important;
        box-shadow: 0 14px 26px rgba(15, 23, 42, 0.08) !important;
    }

    .cv-index-page .section-plain {
        background: linear-gradient(135deg, rgba(236, 254, 255, 0.92), rgba(207, 250, 254, 0.88));
        border: 1px solid #bae6fd;
        border-radius: 14px;
        padding: 1rem;
    }

    .cv-index-page .soft-card:first-child {
        background: linear-gradient(150deg, #ffffff 0%, #f0fdfa 45%, #ecfeff 100%) !important;
        border-color: #bae6fd !important;
    }

    .cv-index-page .section-plain .text-primary {
        color: #0e7490 !important;
    }

    .cv-index-page .btn {
        border-radius: 12px !important;
        font-weight: 600;
    }

    .cv-index-page .btn-primary {
        background-color: var(--cv-primary) !important;
        border-color: var(--cv-primary) !important;
        color: #ffffff !important;
    }

    .cv-index-page .btn-primary:hover,
    .cv-index-page .btn-primary:focus {
        background-color: var(--cv-primary-hover) !important;
        border-color: var(--cv-primary-hover) !important;
        color: #ffffff !important;
    }

    .cv-index-page .btn-outline-primary {
        border-color: var(--cv-info) !important;
        color: var(--cv-info-hover) !important;
        background-color: #ffffff !important;
    }

    .cv-index-page .btn-outline-primary:hover,
    .cv-index-page .btn-outline-primary:focus {
        border-color: var(--cv-info-hover) !important;
        background-color: var(--cv-info-hover) !important;
        color: #ffffff !important;
    }

    .cv-index-page .btn-outline-secondary {
        border-color: var(--cv-border) !important;
        color: var(--cv-text) !important;
        background-color: #f8fafc !important;
    }

    .cv-index-page .btn-outline-secondary:hover,
    .cv-index-page .btn-outline-secondary:focus {
        border-color: #cbd5e1 !important;
        background-color: #eef2f7 !important;
        color: var(--cv-text) !important;
    }
    .cv-index-page .btn-return-cvs {
        border-color: #374151 !important;
        color: #ffffff !important;
        background: #374151 !important;
        font-weight: 700;
    }

    .cv-index-page .btn-outline-danger {
        border-color: #fecaca !important;
        color: #b91c1c !important;
        background-color: #fff1f2 !important;
    }

    .cv-index-page .btn-outline-danger:hover,
    .cv-index-page .btn-outline-danger:focus {
        border-color: var(--cv-danger-soft) !important;
        background-color: var(--cv-danger-soft) !important;
        color: #ffffff !important;
    }

    .badge.text-bg-primary {
        background-color: var(--cv-primary) !important;
        color: #ffffff !important;
    }

    .badge.text-bg-secondary,
    .badge.text-bg-dark {
        background-color: #f0fdfa !important;
        color: #0f766e !important;
        border: 1px solid var(--cv-border) !important;
    }

    .cv-card {
        border-radius: 16px !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .cv-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 18px 32px rgba(15, 23, 42, 0.12) !important;
    }

    .cv-index-page .form-control {
        border: 1px solid var(--cv-border) !important;
        border-radius: 12px !important;
        color: var(--cv-text) !important;
    }

    .cv-index-page .form-control:focus {
        border-color: var(--cv-primary) !important;
        box-shadow: 0 0 0 0.2rem rgba(17, 24, 39, 0.2) !important;
    }

    .cv-avatar {
        width: 96px;
        height: 96px;
        object-fit: cover;
        border: 3px solid #ffffff;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.14);
    }

    .cv-avatar-fallback {
        width: 96px;
        height: 96px;
        border: 3px solid #ffffff !important;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.14);
        font-size: 1.05rem;
    }
</style>

<section class="cv-index-shell">
    <div class="cv-index-page">
        <div class="p-4 p-md-5 rounded-4 bg-white border shadow-sm soft-card">
            @if(($isMyCvs ?? false) === true)
                <div class="section-plain mb-3">
                    <div class="text-center">
                        <h1 class="h3 fw-bold mb-0 text-center">{{ __('messages.my_cvs') }}</h1>
                    </div>
                    <div class="mt-2 text-start">
                        <a href="{{ route('cvs.index') }}" class="btn btn-return-cvs">&larr; {{ __('messages.back_to_cvs') }}</a>
                    </div>
                </div>
            @endif

            @if(($isMyCvs ?? false) !== true)
            <div class="cv-list-heading d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
                <div>
                    <span class="text-primary fw-bold small text-uppercase">{{ __('messages.browse_cvs') }}</span>
                    <h1 class="h2 fw-bold mt-2 mb-2">{{ __('messages.cv_list') }}</h1>
                    <p class="text-secondary mb-0">{{ __('messages.cv_list_description') }}</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @auth
                        <a href="{{ route('cvs.create') }}" class="btn btn-primary">{{ __('messages.add_new_cv') }}</a>
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">{{ __('messages.admin_space') }}</a>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary">{{ __('messages.start_now') }}</a>
                    @endauth
                </div>
            </div>
            @endif

            @if(($isMyCvs ?? false) !== true)
                <div class="section-plain mt-3">
                    <h4 class="fw-bold mb-3">{{ __('messages.search_cv') }}</h4>
                    <form action="{{ $listRoute ?? route('cvs.index') }}" method="GET" class="row g-2">
                        <div class="col-md-8">
                            <input type="text" class="form-control form-control-lg" name="q" value="{{ $q ?? '' }}" placeholder="{{ __('messages.search_placeholder') }}">
                        </div>
                        <div class="col-md-4 d-grid d-md-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg w-100">{{ __('messages.search') }}</button>
                            <a href="{{ $listRoute ?? route('cvs.index') }}" class="btn btn-outline-secondary btn-lg w-100">{{ __('messages.clear') }}</a>
                        </div>
                    </form>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger mt-3">{{ session('error') }}</div>
            @endif

            <div class="card border rounded-4 shadow-sm soft-card mt-3">
                <div class="card-body p-0">
                    @if($cvs->count() == 0)
                        <div class="p-4">
                            <p class="mb-3">{{ __('messages.no_cv') }}</p>
                            @auth
                                @if(($isMyCvs ?? false) === true)
                                    <a href="{{ route('cvs.create') }}" class="btn btn-primary">{{ __('messages.add_new_cv') }}</a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary">{{ __('messages.login') }}</a>
                            @endauth
                        </div>
                    @else
                        <div class="p-4">
                            <div class="row g-3">
                                @foreach($cvs as $cv)
                                    <div class="col-12 col-md-4">
                                        <div class="card cv-card border shadow-sm h-100">
                                            <div class="card-body d-flex flex-column">
                                                <div class="mb-3 text-start">
                                                    @php
                                                        $photoSrc = null;
                                                        if (!empty($cv->photo)) {
                                                            $photoSrc = (str_starts_with($cv->photo, 'http://') || str_starts_with($cv->photo, 'https://'))
                                                                ? $cv->photo
                                                                : asset('storage/' . $cv->photo);
                                                        }
                                                    @endphp
                                                    @if(!empty($photoSrc))
                                                        <img
                                                            src="{{ $photoSrc }}"
                                                            alt="{{ __('messages.cv_photo_alt') }}"
                                                            class="rounded-circle border cv-avatar"
                                                        >
                                                    @else
                                                        <div
                                                            class="rounded-circle border d-inline-flex align-items-center justify-content-center bg-light text-secondary fw-semibold cv-avatar-fallback"
                                                        >
                                                            {{ strtoupper(substr($cv->nom ?? 'C', 0, 1)) }}{{ strtoupper(substr($cv->prenom ?? 'V', 0, 1)) }}
                                                        </div>
                                                    @endif
                                                </div>

                                                <h5 class="card-title fw-bold mb-2">{{ $cv->nom }} {{ $cv->prenom }}</h5>
                                                <p class="mb-3 text-secondary"><span class="fw-semibold text-dark">{{ __('messages.title') }}:</span> {{ $cv->titre ?: '-' }}</p>

                                                <div class="mt-auto d-flex flex-wrap gap-2">
                                                    @guest
                                                        <a href="{{ route('cvs.show', $cv->id) }}" class="btn btn-sm btn-outline-primary">{{ __('messages.view_cv_detail') }}</a>
                                                    @endguest

                                                    @auth
                                                        <a href="{{ route('cvs.show', $cv->id) }}" class="btn btn-sm btn-outline-primary">{{ __('messages.view_cv_detail') }}</a>

                                                        @if(auth()->user()->role === 'admin' || $cv->user_id === auth()->id())
                                                            <a href="{{ route('cvs.pdf', $cv->id) }}" class="btn btn-sm btn-outline-primary">{{ __('messages.download_pdf') }}</a>
                                                            <form action="{{ route('cvs.destroy', $cv->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('{{ __('messages.confirm_delete_cv') }}')">
                                                                    {{ __('messages.delete') }}
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endauth
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
