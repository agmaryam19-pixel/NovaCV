@extends('layouts.app')

@section('title', __('messages.cv_detail') . ' #' . $cv->id)

@section('content')
@php
 
    $levelMap = [
        'Debutant' => 25,
        'Intermediaire' => 50,
        'Avance' => 75,
        'Expert' => 100,
    ];

    $formatDate = function ($date) {
        if (empty($date)) {
            return '-';
        }

        try {
            
            return \Illuminate\Support\Carbon::parse($date)->format('d/m/Y');
        } catch (\Throwable $e) {
            
            return (string) $date;
        }
    };
  
    $photoSrc = null;
     
    if (!empty($cv->photo)) {
        
        $photoSrc = (str_starts_with($cv->photo, 'http://') || str_starts_with($cv->photo, 'https://'))
        
            ? $cv->photo
             
            : asset('storage/' . $cv->photo);
    }
@endphp

<style>
    :root {
        --cv-bg: #eef2f7;
        --cv-sheet: #ffffff;
        --cv-left: #f8fafc;
        --cv-header: #f3f6fb;
        --cv-accent: #4f46e5;
        --cv-title: #1f2937;
        --cv-text: #1f2937;
        --cv-muted: #64748b;
        --cv-line: #dbe1ea;
        --cv-border: #e5e7eb;
        --cv-chip-bg: #f3f4f6;
        --cv-chip-text: #1f2937;
        --cv-badge-bg: #e5e7eb;
        --cv-badge-text: #111827;
    }

    .cv-page {
        background: linear-gradient(135deg, #f8fafc, #eef2f7, #e5e7eb);
        padding: 1.4rem;
        border-radius: 16px;
        max-width: 1060px;
        margin: 0 auto;
    }
    .cv-sheet {
        background: var(--cv-sheet);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 18px 36px rgba(15, 23, 42, 0.12);
        border: 1px solid var(--cv-border);
    }
    .cv-header {
        background: var(--cv-header);
        color: var(--cv-text);
        padding: 2rem 2.1rem;
        display: flex;
        align-items: center;
        gap: 1.5rem;
        border-bottom: 1px solid var(--cv-border);
    }
    .cv-header-text {
        min-width: 0;
    }
    .cv-photo {
        width: 138px;
        height: 138px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #ffffff;
        background: #f8fafc;
        box-shadow: 0 14px 26px rgba(15, 23, 42, 0.18);
    }
    .cv-name {
        font-size: 2.25rem;
        font-weight: 800;
        line-height: 1.2;
        margin: 0;
        color: #0f172a;
        letter-spacing: 0.2px;
        text-shadow: 0 3px 12px rgba(79, 70, 229, 0.15);
    }
    .cv-job {
        display: inline-block;
        margin: 0.55rem 0 0;
        padding: 0.3rem 0.75rem;
        border-radius: 999px;
        background: #e5e7eb;
        color: var(--cv-badge-text);
        font-weight: 700;
        font-size: 0.9rem;
        border: 1px solid #bfdbfe;
    }
    .cv-body {
        display: flex;
    }
    .cv-left {
        width: 30%;
        background: var(--cv-left);
        border-right: 1px solid var(--cv-border);
        padding: 1.35rem;
    }
    .cv-right {
        width: 70%;
        padding: 1.35rem;
    }
    .cv-section {
        margin-bottom: 1.45rem;
        background: #ffffff;
        border: 1px solid var(--cv-border);
        border-radius: 12px;
        padding: 1.25rem;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
        position: relative;
    }
    .cv-section:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.1);
    }
    .cv-section::after {
        content: "";
        position: absolute;
        left: 1.25rem;
        right: 1.25rem;
        bottom: -0.75rem;
        height: 1px;
        background: linear-gradient(90deg, transparent, #e5e7eb, transparent);
    }
    .cv-left .cv-section:last-child::after,
    .cv-right .cv-section:last-child::after { display: none; }
    .cv-title {
        display: inline-block;
        font-size: 1.05rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--cv-accent);
        font-weight: 800;
        margin-bottom: 1rem;
        padding: 0.35rem 0.82rem;
        border-radius: 999px;
        background: #eef2ff;
        border: 1px solid #c7d2fe;
        box-shadow: inset 0 0 0 1px rgba(79, 70, 229, 0.07);
    }
    .cv-text {
        color: var(--cv-text);
        margin: 0;
        font-size: 0.94rem;
        line-height: 1.6;
    }
    .cv-item {
        margin-bottom: 1rem;
        padding-bottom: 0.9rem;
        border-bottom: 1px dashed var(--cv-line);
    }
    .cv-item:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: 0;
    }
    .cv-item-title {
        margin: 0;
        font-weight: 800;
        color: #111827;
        font-size: 1.01rem;
    }
    .cv-item-meta {
        margin: 0.27rem 0;
        color: var(--cv-muted);
        font-size: 0.92rem;
    }
    .cv-item-date {
        color: #94a3b8;
        font-size: 0.8rem;
        font-weight: 500;
        letter-spacing: 0.02em;
    }
    .cv-item-role {
        display: inline-block;
        background: #eef2ff;
        color: #4338ca;
        border: 1px solid #c7d2fe;
        border-radius: 999px;
        padding: 0.2rem 0.55rem;
        font-size: 0.79rem;
        font-weight: 700;
        margin-left: 0.45rem;
    }
    .cv-badge {
        display: inline-block;
        background: var(--cv-chip-bg);
        color: var(--cv-chip-text);
        border-radius: 10px;
        font-size: 0.82rem;
        padding: 0.25rem 0.55rem;
        margin: 0 0.35rem 0.35rem 0;
        border: 1px solid var(--cv-border);
    }
    .info-box {
        border: 1px solid var(--cv-border);
        border-radius: 11px;
        padding: 0.78rem 0.82rem;
        background: #f8fafc;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        margin-bottom: 0.65rem;
    }
    .info-box:last-child {
        margin-bottom: 0;
    }
    .info-top {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        margin-bottom: 0.2rem;
    }
    .info-icon {
        width: 14px;
        height: 14px;
        color: #6b7280;
        flex: 0 0 auto;
    }
    .info-label {
        display: block;
        color: #334155;
        font-size: 0.86rem;
        font-weight: 600;
        margin-bottom: 0.2rem;
    }
    .info-value {
        font-weight: 600;
        color: var(--cv-text);
        font-size: 0.92rem;
        word-break: break-word;
    }
    .simple-list {
        margin: 0;
        padding-left: 1.35rem;
        list-style-type: disc;
    }
    .simple-list li {
        margin-bottom: 0.55rem;
        color: var(--cv-text);
        font-size: 0.93rem;
    }
    .simple-list li::marker {
        color: #111827;
        font-size: 1rem;
    }
    .simple-list li:last-child {
        margin-bottom: 0;
    }
    .desc-para {
        margin-top: 0.45rem;
        line-height: 1.6;
    }
    .desc-list {
        margin-top: 0.45rem;
        margin-bottom: 0;
        padding-left: 1.2rem;
    }
    .desc-list li {
        margin-bottom: 0.3rem;
    }
    .desc-list li:last-child {
        margin-bottom: 0;
    }
    .cv-badge-list {
        display: flex;
        flex-wrap: wrap;
        gap: 0.46rem;
    }
    .cv-badge-list .cv-badge {
        margin: 0;
        border-radius: 999px;
        padding: 0.34rem 0.72rem;
        background: #eef2ff;
        border-color: #c7d2fe;
        color: #3730a3;
        font-weight: 700;
    }
    .timeline-list {
        position: relative;
        padding-left: 1rem;
    }
    .timeline-list::before {
        content: "";
        position: absolute;
        left: 0.22rem;
        top: 0.2rem;
        bottom: 0.2rem;
        width: 2px;
        background: #dbeafe;
    }
    .timeline-item {
        position: relative;
        padding-left: 0.75rem;
    }
    .timeline-item::before {
        content: "";
        position: absolute;
        left: -1.02rem;
        top: 0.35rem;
        width: 0.58rem;
        height: 0.58rem;
        border-radius: 50%;
        background: #4f46e5;
        box-shadow: 0 0 0 3px #eef2ff;
    }
    .action-bar {
        margin-bottom: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
    }
    .action-bar-left,
    .action-bar-right {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: center;
    }
    .action-bar .btn {
        border-radius: 999px;
        font-weight: 500;
    }
    .btn-back {
        background: #374151;
        border: 1px solid #374151;
        color: #ffffff;
        padding-left: 1rem;
        padding-right: 1rem;
    }
    .btn-back:hover,
    .btn-back:focus {
        background: #374151;
        border-color: #374151;
        color: #ffffff;
    }
    .action-bar .btn-primary {
        background: #111827 !important;
        border-color: #111827 !important;
        color: #ffffff !important;
    }
    .action-bar .btn-primary:hover,
    .action-bar .btn-primary:focus {
        background: #000000 !important;
        border-color: #000000 !important;
        color: #ffffff !important;
    }
    .action-bar .btn-outline-secondary {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #334155;
    }
    .action-bar .btn-outline-secondary:hover,
    .action-bar .btn-outline-secondary:focus {
        background: #e2e8f0;
        border-color: #94a3b8;
        color: #0f172a;
    }
    .action-bar .btn-outline-warning {
        background: #ecfeff;
        border-color: #67e8f9;
        color: #0e7490;
    }
    .action-bar .btn-outline-warning:hover,
    .action-bar .btn-outline-warning:focus {
        background: #cffafe;
        border-color: #22d3ee;
        color: #155e75;
    }
    .action-bar .btn-outline-danger {
        background: #7f1d1d;
        border-color: #7f1d1d;
        color: #ffffff;
    }
    .action-bar .btn-outline-danger:hover,
    .action-bar .btn-outline-danger:focus {
        background: #991b1b;
        border-color: #991b1b;
        color: #ffffff;
    }

    @media (max-width: 991px) {
        .cv-body {
            display: block;
        }
        .cv-left,
        .cv-right {
            width: 100%;
        }
        .cv-left {
            border-right: 0;
            border-bottom: 1px solid var(--cv-border);
        }
    }

    @media (max-width: 576px) {
        .cv-page {
            padding: 0.5rem;
        }
        .cv-header {
            flex-direction: column;
            text-align: center;
            padding: 1rem;
        }
        .cv-photo {
            width: 106px;
            height: 106px;
        }
        .cv-name {
            font-size: 1.45rem;
        }
        .cv-job {
            font-size: 0.95rem;
        }
        .cv-item-role {
            margin-left: 0;
            margin-top: 0.35rem;
        }
        .action-bar .btn {
            width: 100%;
        }
    }

    @media print {
        body {
            background: #ffffff !important;
        }
        .no-print,
        nav,
        .navbar,
        form,
        button {
            display: none !important;
        }
        .cv-page {
            background: #ffffff;
            padding: 0;
        }
        .cv-sheet {
            box-shadow: none;
            border: 1px solid #cbd5e1;
        }
        .cv-header {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .skill-fill {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<div class="no-print action-bar">
    <div class="action-bar-right">
        @auth
            <a href="{{ route('cvs.pdf', $cv->id) }}" class="btn btn-primary">{{ __('messages.download_pdf') }}</a>
        @endauth

        @if(auth()->check() && (auth()->user()->role === 'admin' || $cv->user_id === auth()->id()))
            <a href="{{ route('cvs.edit', $cv->id) }}" class="btn btn-outline-warning">{{ __('messages.edit') }}</a>
            <form action="{{ route('cvs.destroy', $cv->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger" onclick="return confirm('{{ __('messages.confirm_delete_cv') }}')">{{ __('messages.delete') }}</button>
            </form>
        @endif
    </div>
</div>

<div class="cv-page">
    <div class="cv-sheet">
        <div class="cv-header">
            @if($photoSrc)
                <img src="{{ $photoSrc }}" alt="{{ __('messages.cv_photo_alt') }}" class="cv-photo">
            @else
                <div class="cv-photo"></div>
            @endif

            <div class="cv-header-text">
                <h1 class="cv-name">{{ $cv->nom }} {{ $cv->prenom }}</h1>
                <p class="cv-job">{{ $cv->titre ?: '-' }}</p>
            </div>
        </div>

        <div class="cv-body">
            <aside class="cv-left">
                <section class="cv-section">
                    <h2 class="cv-title">{{ __('messages.informations') }}</h2>
                    <div class="info-box">
                        <div class="info-top">
                            <span class="info-label">
                                <svg class="info-icon" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16"><path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v.217L8 8.7.001 4.217V4z"/><path d="M0 4.697v7.104l5.803-3.558L0 4.697zM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144L9.239 8.83 8 9.586 6.761 8.83zM10.197 8.243 16 11.801V4.697l-5.803 3.546z"/></svg>
                                {{ __('messages.email') }}
                            </span>
                        </div>
                        <span class="info-value">{{ $cv->email ?: '-' }}</span>
                    </div>
                    <div class="info-box">
                        <div class="info-top">
                            <span class="info-label">
                                <svg class="info-icon" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16"><path d="M3.654 1.328a.678.678 0 0 1 .737-.157l2.522 1.01c.329.132.515.48.45.827l-.57 3.04a.678.678 0 0 1-.658.555H4.61a11.745 11.745 0 0 0 4.792 4.792v-1.525c0-.333.24-.616.565-.658l3.03-.57a.678.678 0 0 1 .828.45l1.01 2.523a.678.678 0 0 1-.158.737l-1.2 1.2a1.745 1.745 0 0 1-1.75.437c-2.01-.67-3.83-1.93-5.65-3.75-1.82-1.82-3.08-3.64-3.75-5.65a1.745 1.745 0 0 1 .437-1.75l1.2-1.2z"/></svg>
                                {{ __('messages.phone') }}
                            </span>
                        </div>
                        <span class="info-value">{{ $cv->telephone ?: '-' }}</span>
                    </div>
                    <div class="info-box">
                        <div class="info-top">
                            <span class="info-label">
                                <svg class="info-icon" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16"><path d="M8 16s6-5.686 6-10A6 6 0 1 0 2 6c0 4.314 6 10 6 10zm0-7.5A2.5 2.5 0 1 1 8 3a2.5 2.5 0 0 1 0 5.5z"/></svg>
                                {{ __('messages.address') }}
                            </span>
                        </div>
                        <span class="info-value">{{ $cv->adresse ?: '-' }}</span>
                    </div>
                    <div class="info-box">
                        <div class="info-top">
                            <span class="info-label">
                                <svg class="info-icon" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16"><path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h.5A2.5 2.5 0 0 1 16 3.5v10A2.5 2.5 0 0 1 13.5 16h-11A2.5 2.5 0 0 1 0 13.5v-10A2.5 2.5 0 0 1 2.5 1H3V.5a.5.5 0 0 1 .5-.5zM1 6v7.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5V6H1z"/></svg>
                                {{ __('messages.birth_date') }}
                            </span>
                        </div>
                        <span class="info-value">{{ $formatDate($cv->date_naissance) }}</span>
                    </div>
                </section>

                <section class="cv-section">
                    <h2 class="cv-title">{{ __('messages.competences') }}</h2>
                    @if($cv->competences->count())
                        <ul class="simple-list">
                            @foreach($cv->competences as $competence)
                                <li>{{ $competence->nom_competence }} : {{ $competence->niveau ?: 'Debutant' }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="cv-text">{{ __('messages.no_competence') }}</p>
                    @endif
                </section>

                <section class="cv-section">
                    <h2 class="cv-title">{{ __('messages.langues') }}</h2>
                    @if($cv->langues->count())
                        <ul class="simple-list">
                            @foreach($cv->langues as $langue)
                                <li>{{ $langue->nom_langue }} : {{ $langue->niveau ?: 'Debutant' }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="cv-text">{{ __('messages.no_langue') }}</p>
                    @endif
                </section>

                <section class="cv-section">
                    <h2 class="cv-title">{{ __('messages.loisirs') }}</h2>
                    @if($cv->loisirs->count())
                        <ul class="simple-list">
                            @foreach($cv->loisirs as $loisir)
                            <li>{{ $loisir->nom_loisir }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="cv-text">{{ __('messages.no_loisir') }}</p>
                    @endif
                </section>
            </aside>

            <main class="cv-right">
                <section class="cv-section">
                    <h2 class="cv-title">{{ __('messages.profile') }}</h2>
                    <p class="cv-text">{{ $cv->profil ?: '-' }}</p>
                </section>

                <section class="cv-section">
                    <h2 class="cv-title">{{ __('messages.formations') }}</h2>
                    <div class="timeline-list">
                    @forelse($cv->formations as $formation)
                        <div class="cv-item timeline-item">
                            <p class="cv-item-title">{{ $formation->diplome ?: '-' }}</p>
                            <p class="cv-item-meta">{{ $formation->etablissement ?: '-' }}</p>
                            <p class="cv-item-meta cv-item-date">{{ $formatDate($formation->date_debut) }} - {{ $formation->date_fin ? $formatDate($formation->date_fin) : __('messages.ongoing') }}</p>
                            @if(!empty($formation->description))
                                <p class="cv-text desc-para">{{ $formation->description }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="cv-text">{{ __('messages.no_formation') }}</p>
                    @endforelse
                    </div>
                </section>

                <section class="cv-section">
                    <h2 class="cv-title">{{ __('messages.experiences') }}</h2>
                    <div class="timeline-list">
                    @forelse($cv->experiences as $experience)
                        <div class="cv-item timeline-item">
                            <p class="cv-item-title">{{ $experience->poste ?: '-' }} <span class="cv-item-role">{{ __('messages.position') }}</span></p>
                            <p class="cv-item-meta">{{ $experience->entreprise ?: '-' }}</p>
                            <p class="cv-item-meta cv-item-date">{{ $formatDate($experience->date_debut) }} - {{ $experience->date_fin ? $formatDate($experience->date_fin) : __('messages.ongoing') }}</p>
                            @if(!empty($experience->description))
                                <ul class="desc-list">
                                    @foreach(preg_split('/\r\n|\r|\n|[.;]+/', $experience->description) as $line)
                                        @php $line = trim($line); @endphp
                                        @if($line !== '')
                                            <li class="cv-text">{{ $line }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            @else
                                <p class="cv-text">-</p>
                            @endif
                        </div>
                    @empty
                        <p class="cv-text">{{ __('messages.no_experience') }}</p>
                    @endforelse
                    </div>
                </section>
            </main>
        </div>
    </div>
</div>
<div class="no-print mt-3 text-start">
    <a href="{{ route('cvs.index') }}" class="btn btn-back">&larr; {{ __('messages.back_to_cvs') }}</a>
</div>
@endsection



