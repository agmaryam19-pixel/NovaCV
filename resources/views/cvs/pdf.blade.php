<!DOCTYPE html>
<!-- السطر كيحدد اللغة الحالية ديال التطبيق -->
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('messages.cv_detail') }} #{{ $cv->id }}</title>
    <style>
        @page {
            size: A4;
            margin: 0mm;
        }

        html, body {
            width: 100%;
            height: auto;
        }

        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            background: #ffffff;
            margin: 0;
            padding: 0;
            color: #0f172a;
            font-size: 10.5px;
        }
        .cv-sheet {
            border: 0;
            width: 100%;
            margin: 0;
            box-sizing: border-box;
        }
        .cv-header {
            background: #f3f6fb;
            color: #0f172a;
            padding: 14px;
            border-bottom: 1px solid #e5e7eb;
            page-break-inside: avoid;
        }
        .cv-photo {
            width: 86px;
            height: 86px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #ffffff;
            background: #dbe4ef;
            display: inline-block;
            vertical-align: middle;
            margin-right: 14px;
        }
        .cv-head-text {
            display: inline-block;
            vertical-align: middle;
            width: 76%;
        }
        .cv-name {
            font-size: 23px;
            font-weight: 800;
            margin: 0;
            line-height: 1.15;
        }
        .cv-job {
            margin: 6px 0 0;
            font-size: 11px;
            display: inline-block;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            border-radius: 999px;
            padding: 4px 10px;
            color: #4338ca;
            font-weight: 700;
        }
        .cv-body {
            width: 100%;
            border-collapse: collapse;
        }
        .cv-left {
            width: 30%;
            vertical-align: top;
            background: #f8fafc;
            border-right: 1px solid #e5e7eb;
            padding: 10px;
        }
        .cv-right {
            width: 70%;
            vertical-align: top;
            padding: 10px;
        }
        .cv-section {
            margin-bottom: 9px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 7px;
            background: #ffffff;
            page-break-inside: auto;
        }
        .cv-title {
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #4f46e5;
            font-weight: 800;
            margin: 0 0 5px;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            border-radius: 999px;
            padding: 3px 8px;
            display: inline-block;
        }
        .cv-text {
            margin: 0;
            color: #334155;
            line-height: 1.3;
        }
        .cv-item {
            margin-bottom: 6px;
            padding-bottom: 5px;
            border-bottom: 1px dashed #dbe1ea;
            page-break-inside: auto;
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
        }
        .cv-item-meta {
            margin: 1px 0;
            color: #475569;
            font-size: 10px;
        }
        .cv-item-date {
            color: #94a3b8;
            font-size: 9px;
            font-weight: 500;
        }
        .cv-item-role {
            display: inline-block;
            margin-left: 5px;
            background: #eef2ff;
            color: #4338ca;
            border: 1px solid #c7d2fe;
            border-radius: 999px;
            padding: 2px 6px;
            font-size: 9px;
            font-weight: 700;
        }
        .cv-badge {
            display: inline-block;
            background: #eef2ff;
            color: #3730a3;
            border: 1px solid #c7d2fe;
            border-radius: 999px;
            font-size: 9px;
            padding: 2px 7px;
            margin: 0 3px 3px 0;
            font-weight: 700;
        }
        .info-grid {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 4px;
        }
        .info-box {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 5px;
            background: #f8fafc;
        }
        .info-label {
            display: block;
            color: #334155;
            font-size: 9px;
            font-weight: 700;
            margin-bottom: 2px;
        }
        .info-icon {
            width: 11px;
            height: 11px;
            color: #6b7280;
            vertical-align: -1px;
            margin-right: 4px;
        }
        .info-value {
            color: #0f172a;
            font-size: 10px;
            font-weight: 700;
            word-break: break-all;
        }
        .simple-list {
            margin: 4px 0 0;
            padding-left: 14px;
        }
        .simple-list li {
            margin-bottom: 4px;
            color: #334155;
        }
        .timeline-list {
            border-left: 2px solid #dbeafe;
            padding-left: 10px;
        }
        .timeline-item {
            position: relative;
        }
        .timeline-item:before {
            content: "";
            position: absolute;
            left: -14px;
            top: 4px;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #4f46e5;
        }
        .desc-para {
            margin-top: 3px;
            line-height: 1.35;
        }
        .desc-list {
            margin: 3px 0 0;
            padding-left: 14px;
        }
        .desc-list li {
            margin-bottom: 2px;
            color: #334155;
        }
    </style>
</head>
<body>
@php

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
@endphp

<div class="cv-sheet">
    <div class="cv-header">
        @if(!empty($photoDataUri))
            <img src="{{ $photoDataUri }}" alt="{{ __('messages.cv_photo_alt') }}" class="cv-photo">
        @else
            <span class="cv-photo"></span>
        @endif

        <div class="cv-head-text">
            <h1 class="cv-name">{{ $cv->nom }} {{ $cv->prenom }}</h1>
            <p class="cv-job">{{ $cv->titre ?: '-' }}</p>
        </div>
    </div>

    <table class="cv-body" cellspacing="0" cellpadding="0" border="0">
        <tr>
            <td class="cv-left">
                <div class="cv-section">
                    <h2 class="cv-title">{{ __('messages.informations') }}</h2>
                    <table class="info-grid" cellspacing="0" cellpadding="0" border="0" width="100%">
                        <tr>
                            <td width="100%">
                                <div class="info-box">
                                    <span class="info-label"><svg class="info-icon" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16"><path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v.217L8 8.7.001 4.217V4z"/><path d="M0 4.697v7.104l5.803-3.558L0 4.697zM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144L9.239 8.83 8 9.586 6.761 8.83zM10.197 8.243 16 11.801V4.697l-5.803 3.546z"/></svg>{{ __('messages.email') }}</span>
                                    <span class="info-value">{{ $cv->email ?: '-' }}</span>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td width="100%">
                                <div class="info-box">
                                    <span class="info-label"><svg class="info-icon" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16"><path d="M3.654 1.328a.678.678 0 0 1 .737-.157l2.522 1.01c.329.132.515.48.45.827l-.57 3.04a.678.678 0 0 1-.658.555H4.61a11.745 11.745 0 0 0 4.792 4.792v-1.525c0-.333.24-.616.565-.658l3.03-.57a.678.678 0 0 1 .828.45l1.01 2.523a.678.678 0 0 1-.158.737l-1.2 1.2a1.745 1.745 0 0 1-1.75.437c-2.01-.67-3.83-1.93-5.65-3.75-1.82-1.82-3.08-3.64-3.75-5.65a1.745 1.745 0 0 1 .437-1.75l1.2-1.2z"/></svg>{{ __('messages.phone') }}</span>
                                    <span class="info-value">{{ $cv->telephone ?: '-' }}</span>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td width="100%">
                                <div class="info-box">
                                    <span class="info-label"><svg class="info-icon" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16"><path d="M8 16s6-5.686 6-10A6 6 0 1 0 2 6c0 4.314 6 10 6 10zm0-7.5A2.5 2.5 0 1 1 8 3a2.5 2.5 0 0 1 0 5.5z"/></svg>{{ __('messages.address') }}</span>
                                    <span class="info-value">{{ $cv->adresse ?: '-' }}</span>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td width="100%">
                                <div class="info-box">
                                    <span class="info-label"><svg class="info-icon" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16"><path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h.5A2.5 2.5 0 0 1 16 3.5v10A2.5 2.5 0 0 1 13.5 16h-11A2.5 2.5 0 0 1 0 13.5v-10A2.5 2.5 0 0 1 2.5 1H3V.5a.5.5 0 0 1 .5-.5zM1 6v7.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5V6H1z"/></svg>{{ __('messages.birth_date') }}</span>
                                    <span class="info-value">{{ $formatDate($cv->date_naissance) }}</span>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="cv-section">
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
                </div>

                <div class="cv-section">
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
                </div>

                <div class="cv-section">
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
                </div>
            </td>

            <td class="cv-right">
                <div class="cv-section">
                    <h2 class="cv-title">{{ __('messages.profile') }}</h2>
                    <p class="cv-text">{{ $cv->profil ?: '-' }}</p>
                </div>

                <div class="cv-section">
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
                </div>

                <div class="cv-section">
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
                                            <li>{{ $line }}</li>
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
                </div>
            </td>
        </tr>
    </table>
</div>
</body>
</html>




