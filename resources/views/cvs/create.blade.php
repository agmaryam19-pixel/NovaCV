@extends('layouts.app')

@section('title', __('messages.add_cv_complete'))

@section('content')
@php
    $formations = old('formations', [[]]);
    $experiences = old('experiences', [[]]);
    $competences = old('competences', [[]]);
    $langues = old('langues', [[]]);
    $loisirs = old('loisirs', [[]]);
@endphp

<style>
    .cv-builder {
        --cv-bg-soft: #f3f6fb;
        --cv-bg-card: #ffffff;
        --cv-border: #d5deea;
        --cv-text: #1f2a37;
        --cv-primary: #0f4c81;
        --cv-primary-dark: #0c3b64;
        --cv-accent: #1d9a8a;
    }

    .cv-builder .cv-shell {
        background:
            radial-gradient(circle at 5% 0%, rgba(29, 154, 138, 0.14), transparent 30%),
            radial-gradient(circle at 95% 100%, rgba(15, 76, 129, 0.16), transparent 34%),
            var(--cv-bg-soft);
        border-radius: 24px;
        padding: 1.25rem;
    }

    .cv-builder .cv-card {
        background: var(--cv-bg-card);
        border: 1px solid rgba(213, 222, 234, 0.65);
        border-radius: 20px;
        overflow: hidden;
    }

    .cv-builder .cv-header {
        background: linear-gradient(125deg, var(--cv-primary), #126a72);
        color: #fff;
        padding: 1.1rem 1.4rem;
    }

    .cv-builder .cv-form-section {
        border: 1px solid var(--cv-border);
        border-radius: 14px;
        padding: 1rem;
        background: #fbfcff;
    }

    .cv-builder .cv-item {
        border: 1px solid #e3e9f2;
        border-radius: 12px;
        padding: 1rem;
        background: #fff;
    }

    .cv-builder .section-title {
        color: var(--cv-primary);
        letter-spacing: 0.2px;
    }

    .cv-builder .form-label {
        color: var(--cv-text);
        font-weight: 600;
    }

    .cv-builder .form-control,
    .cv-builder .form-select {
        border: 1px solid #c9d5e4;
        border-radius: 10px;
        padding-top: 0.6rem;
        padding-bottom: 0.6rem;
    }

    .cv-builder .form-check-input {
        border: 1px solid #8ea2bb;
    }

    .cv-builder .form-control:focus,
    .cv-builder .form-select:focus,
    .cv-builder .form-check-input:focus {
        border-color: var(--cv-accent) !important;
        box-shadow: 0 0 0 0.2rem rgba(29, 154, 138, 0.16) !important;
    }

    .cv-builder .btn-outline-primary {
        color: var(--cv-primary);
        border-color: var(--cv-primary);
    }

    .cv-builder .btn-outline-primary:hover {
        background: var(--cv-primary);
        border-color: var(--cv-primary);
    }

    .cv-builder .btn-primary {
        background: linear-gradient(120deg, var(--cv-primary), var(--cv-primary-dark));
        border: 0;
    }

    .cv-builder .btn-primary:hover {
        filter: brightness(0.96);
    }

    .cv-builder .btn-return-cvs {
        border-color: #374151;
        color: #ffffff;
        background: #374151;
        font-weight: 700;
    }
</style>

<div class="row justify-content-center cv-builder">
    <div class="col-12 col-lg-10">
        <div class="cv-shell">
            <div class="card border-0 shadow-sm cv-card">
                <div class="card-header cv-header border-0">
                    <h2 class="h4 mb-0">{{ __('messages.add_cv_complete') }}</h2>
                </div>

                <div class="card-body p-4 p-md-5 bg-white">
                    <form action="{{ route('cvs.store') }}" method="POST" enctype="multipart/form-data" class="vstack gap-4 cv-form" novalidate>
                        @csrf

                    <section class="pb-3 border-bottom cv-form-section">
                        <h3 class="h5 section-title mb-3">👤 {{ __('messages.personal_info') }}</h3>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="photo" class="form-label">{{ __('messages.photo_help') }}</label>
                                <input id="photo" type="file" name="photo" accept=".jpg,.jpeg,.png" class="form-control @error('photo') is-invalid @enderror">
                                @error('photo') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="nom" class="form-label">{{ __('messages.last_name') }}</label>
                                <input id="nom" type="text" name="nom" value="{{ old('nom') }}" class="form-control @error('nom') is-invalid @enderror" pattern="[A-Za-zÀ-ÿ' -]+" title="{{ __('messages.letters_only_hint') }}">
                                @error('nom') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="prenom" class="form-label">{{ __('messages.first_name') }}</label>
                                <input id="prenom" type="text" name="prenom" value="{{ old('prenom') }}" class="form-control @error('prenom') is-invalid @enderror" pattern="[A-Za-zÀ-ÿ' -]+" title="{{ __('messages.letters_only_hint') }}">
                                @error('prenom') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="titre" class="form-label">{{ __('messages.title') }}</label>
                                <input id="titre" type="text" name="titre" value="{{ old('titre') }}" class="form-control @error('titre') is-invalid @enderror">
                                @error('titre') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="date_naissance" class="form-label">{{ __('messages.birth_date') }}</label>
                                <input id="date_naissance" type="date" name="date_naissance" value="{{ old('date_naissance') }}" class="form-control @error('date_naissance') is-invalid @enderror">
                                @error('date_naissance') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="email" class="form-label">{{ __('messages.email') }}</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">
                                @error('email') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="telephone" class="form-label">{{ __('messages.phone') }}</label>
                                <input id="telephone" type="text" name="telephone" value="{{ old('telephone') }}" class="form-control @error('telephone') is-invalid @enderror">
                                @error('telephone') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="adresse" class="form-label">{{ __('messages.address') }}</label>
                                <input id="adresse" type="text" name="adresse" value="{{ old('adresse') }}" class="form-control @error('adresse') is-invalid @enderror">
                                @error('adresse') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </section>

                    <section class="pb-3 border-bottom cv-form-section">
                        <h3 class="h5 section-title mb-3">🧾 {{ __('messages.profile') }}</h3>
                        <label for="profil" class="form-label">{{ __('messages.profile') }}</label>
                        <textarea id="profil" name="profil" rows="4" class="form-control @error('profil') is-invalid @enderror">{{ old('profil') }}</textarea>
                        @error('profil') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </section>

                    <section class="pb-3 border-bottom cv-form-section">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="h5 section-title mb-0">🎓 {{ __('messages.formations') }}</h3>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addFormation()">{{ __('messages.add_formation') }}</button>
                        </div>
                        <div id="formations-container" class="vstack gap-3">
                            @foreach($formations as $i => $formation)
                                <div class="formation-item cv-item">
                                    <div class="row g-3">
                                        <div class="col-12 col-md-6">
                                            <label class="form-label">{{ __('messages.diploma') }}</label>
                                            <input type="text" name="formations[{{ $i }}][diplome]" value="{{ $formation['diplome'] ?? '' }}" class="form-control">
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <label class="form-label">{{ __('messages.school') }}</label>
                                            <input type="text" name="formations[{{ $i }}][etablissement]" value="{{ $formation['etablissement'] ?? '' }}" class="form-control">
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <label class="form-label">{{ __('messages.start_date') }}</label>
                                            <input type="date" name="formations[{{ $i }}][date_debut]" value="{{ $formation['date_debut'] ?? '' }}" class="form-control">
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <label class="form-label">{{ __('messages.end_date') }}</label>
                                            <input type="date" name="formations[{{ $i }}][date_fin]" value="{{ $formation['date_fin'] ?? '' }}" class="form-control">
                                        </div>
                                        <div class="col-12 col-md-4 d-flex align-items-end">
                                            <div class="form-check mt-2">
                                                <input type="checkbox" name="formations[{{ $i }}][en_cours]" value="1" class="form-check-input" {{ !empty($formation['en_cours']) ? 'checked' : '' }}>
                                                <label class="form-check-label">{{ __('messages.in_progress') }}</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">{{ __('messages.description') }}</label>
                                            <textarea name="formations[{{ $i }}][description]" rows="3" class="form-control">{{ $formation['description'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                    <div class="mt-3 text-end">
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.formation-item').remove()">{{ __('messages.remove') }}</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="pb-3 border-bottom cv-form-section">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="h5 section-title mb-0">💼 {{ __('messages.experiences') }}</h3>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addExperience()">{{ __('messages.add_experience') }}</button>
                        </div>
                        <div id="experiences-container" class="vstack gap-3">
                            @foreach($experiences as $i => $experience)
                                <div class="experience-item cv-item">
                                    <div class="row g-3">
                                        <div class="col-12 col-md-6">
                                            <label class="form-label">{{ __('messages.position') }}</label>
                                            <input type="text" name="experiences[{{ $i }}][poste]" value="{{ $experience['poste'] ?? '' }}" class="form-control">
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <label class="form-label">{{ __('messages.company') }}</label>
                                            <input type="text" name="experiences[{{ $i }}][entreprise]" value="{{ $experience['entreprise'] ?? '' }}" class="form-control">
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <label class="form-label">{{ __('messages.start_date') }}</label>
           
                                            <input type="date" name="experiences[{{ $i }}][date_debut]" value="{{ $experience['date_debut'] ?? '' }}" class="form-control">
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <label class="form-label">{{ __('messages.end_date') }}</label>
                                            <input type="date" name="experiences[{{ $i }}][date_fin]" value="{{ $experience['date_fin'] ?? '' }}" class="form-control">
                                        </div>
                                        <div class="col-12 col-md-4 d-flex align-items-end">
                                            <div class="form-check mt-2">
                                                <input type="checkbox" name="experiences[{{ $i }}][en_cours]" value="1" class="form-check-input" {{ !empty($experience['en_cours']) ? 'checked' : '' }}>
                                                <label class="form-check-label">{{ __('messages.in_progress') }}</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">{{ __('messages.description') }}</label>
                                            <textarea name="experiences[{{ $i }}][description]" rows="3" class="form-control">{{ $experience['description'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                    <div class="mt-3 text-end">
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.experience-item').remove()">{{ __('messages.remove') }}</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="pb-3 border-bottom cv-form-section">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="h5 section-title mb-0">🛠️ {{ __('messages.competences') }}</h3>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addCompetence()">{{ __('messages.add_competence') }}</button>
                        </div>
                        <div id="competences-container" class="vstack gap-3">
                            @foreach($competences as $i => $competence)
                                <div class="competence-item cv-item">
                                    <div class="row g-3">
                                        <div class="col-12 col-md-8">
                                            <label class="form-label">{{ __('messages.skill_name') }}</label>
                                            <input type="text" name="competences[{{ $i }}][nom_competence]" value="{{ $competence['nom_competence'] ?? '' }}" class="form-control">
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <label class="form-label">{{ __('messages.level') }}</label>
                                            <select name="competences[{{ $i }}][niveau]" class="form-select">
                                                @foreach(['Debutant','Intermediaire','Avance','Expert'] as $n)
                                                    <option value="{{ $n }}" {{ (($competence['niveau'] ?? '') === $n) ? 'selected' : '' }}>{{ __('messages.level_' . strtolower($n)) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mt-3 text-end">
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.competence-item').remove()">{{ __('messages.remove') }}</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="pb-3 border-bottom cv-form-section">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="h5 section-title mb-0">🌍 {{ __('messages.langues') }}</h3>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addLangue()">{{ __('messages.add_langue') }}</button>
                        </div>
                        <div id="langues-container" class="vstack gap-3">
                            @foreach($langues as $i => $langue)
                                <div class="langue-item cv-item">
                                    <div class="row g-3">
                                        <div class="col-12 col-md-8">
                                            <label class="form-label">{{ __('messages.language_name') }}</label>
                                            <input type="text" name="langues[{{ $i }}][nom_langue]" value="{{ $langue['nom_langue'] ?? '' }}" class="form-control">
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <label class="form-label">{{ __('messages.level') }}</label>
                                            <select name="langues[{{ $i }}][niveau]" class="form-select">
                                                @foreach(['Debutant','Intermediaire','Avance','Expert'] as $n)
                                                    <option value="{{ $n }}" {{ (($langue['niveau'] ?? '') === $n) ? 'selected' : '' }}>{{ __('messages.level_' . strtolower($n)) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mt-3 text-end">
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.langue-item').remove()">{{ __('messages.remove') }}</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="cv-form-section">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="h5 section-title mb-0">🎯 {{ __('messages.loisirs') }}</h3>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addLoisir()">{{ __('messages.add_loisir') }}</button>
                        </div>
                        <div id="loisirs-container" class="vstack gap-3">
                            @foreach($loisirs as $i => $loisir)
                                <div class="loisir-item cv-item">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-12 col-md-10">
                                            <label class="form-label">{{ __('messages.hobby_name') }}</label>
                                            <input type="text" name="loisirs[{{ $i }}][nom_loisir]" value="{{ $loisir['nom_loisir'] ?? '' }}" class="form-control">
                                        </div>
                                        <div class="col-12 col-md-2 text-md-end">
                                            <button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="this.closest('.loisir-item').remove()">{{ __('messages.remove') }}</button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <div class="pt-2">
                        <button type="submit" class="btn btn-primary btn-lg w-100 py-3"> {{ __('messages.add_cv_complete') }}</button>
                    </div>
                    </form>
                    <div class="pt-3 text-start">
                        <a href="{{ route('cvs.index') }}" class="btn btn-return-cvs px-4 py-2">&larr; {{ __('messages.back_to_cvs') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- باش ملي تزيد item جديد يكون index صحيح -->
@include('cvs.partials.sections-js', ['formationIndex' => count($formations), 'experienceIndex' => count($experiences), 'competenceIndex' => count($competences), 'langueIndex' => count($langues), 'loisirIndex' => count($loisirs)])
@endsection


