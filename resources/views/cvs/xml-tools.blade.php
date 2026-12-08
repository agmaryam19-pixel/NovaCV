@extends('layouts.app')

@section('title', __('messages.xml_tools'))

@section('content')
<style>
    .xml-page {
        --cv-bg-start: #f0f9ff;
        --cv-bg-mid: #e0f2fe;
        --cv-bg-end: #ecfeff;
        --cv-surface: #ffffff;
        --cv-text: #1f2937;
        --cv-muted: #4b5563;
        --cv-border: #e5e7eb;
        --cv-primary: #111827;
        --cv-primary-hover: #000000;
        --cv-secondary: #0ea5e9;
        --cv-secondary-hover: #0284c7;
    }

    .xml-shell {
        background: linear-gradient(135deg, var(--cv-bg-start), var(--cv-bg-mid), var(--cv-bg-end));
        border-radius: 0;
        padding: 1.5rem clamp(1rem, 3vw, 2.5rem);
        color: var(--cv-text);
        width: 100vw;
        margin-left: calc(50% - 50vw);
        margin-right: calc(50% - 50vw);
        min-height: calc(100vh - 120px);
    }

    .xml-card {
        background: var(--cv-surface);
        border: 1px solid #dbeafe;
        border-radius: 16px;
        box-shadow: 0 10px 22px rgba(14, 116, 144, 0.08);
    }

    .xml-section + .xml-section {
        border-top: 1px solid var(--cv-border);
    }

    .xml-title {
        font-size: 1.35rem;
        font-weight: 700;
        margin-bottom: 0.35rem;
    }

    .xml-subtitle {
        color: var(--cv-muted);
        margin-bottom: 1rem;
    }

    .xml-page .head-center {
        text-align: center;
    }

    .xml-page .xml-section {
        border: 2px solid #bae6fd;
        border-radius: 14px;
        background: #ffffff;
        padding: 1rem !important;
        box-shadow: 0 8px 16px rgba(59, 130, 246, 0.1);
    }

    .xml-page .btn {
        border-radius: 12px;
        font-weight: 600;
        padding: 0.55rem 1rem;
    }

    .xml-page .btn-dark {
        background-color: var(--cv-primary);
        border-color: var(--cv-primary);
    }

    .xml-page .btn-dark:hover,
    .xml-page .btn-dark:focus {
        background-color: var(--cv-primary-hover);
        border-color: var(--cv-primary-hover);
    }

    .xml-page .btn-info {
        background-color: var(--cv-secondary);
        border-color: var(--cv-secondary);
        color: #ffffff;
    }

    .xml-page .btn-info:hover,
    .xml-page .btn-info:focus {
        background-color: var(--cv-secondary-hover);
        border-color: var(--cv-secondary-hover);
        color: #ffffff;
    }

    .xml-page .form-control {
        border: 1px solid var(--cv-border);
        border-radius: 12px;
    }

    .xml-page .form-control:focus {
        border-color: #111827;
        box-shadow: 0 0 0 0.2rem rgba(17, 24, 39, 0.2);
    }
</style>

<section class="xml-page py-4 py-md-5">
    <div class="xml-shell">
        <div class="xml-card p-4 p-md-5">
            <div class="mb-4 head-center">
                <h1 class="h3 fw-bold mb-2">{{ __('messages.xml_tools') }}</h1>
                <p class="text-secondary mb-0">{{ __('messages.xml_tools_subtitle') }}</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="xml-section py-3">
                <h2 class="xml-title">1. {{ __('messages.xml_export_title') }}</h2>
                <p class="xml-subtitle">{{ __('messages.xml_export_desc') }}</p>
                <a href="{{ route('cvs.export.xml') }}" class="btn btn-dark">{{ __('messages.xml_export_btn') }}</a>
            </div>

            <div class="xml-section py-3">
                <h2 class="xml-title">2. {{ __('messages.xml_import_title') }}</h2>
                <p class="xml-subtitle">{{ __('messages.xml_import_desc') }}</p>

                <form action="{{ route('cvs.import.xml') }}" method="POST" enctype="multipart/form-data" class="row g-3 align-items-center">
                    @csrf
                    <div class="col-12 col-md-8">
                        <input type="file" class="form-control" name="xml_file" accept=".xml" required>
                    </div>
                    <div class="col-12 col-md-4 d-grid">
                        <button type="submit" class="btn btn-info">{{ __('messages.xml_import_btn') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
