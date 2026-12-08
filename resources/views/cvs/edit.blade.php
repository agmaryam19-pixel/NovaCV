@extends('layouts.app')

@section('title', __('messages.edit_cv_complete'))

@section('content')
@php
    $formations = old('formations', $cv->formations->toArray());
    $experiences = old('experiences', $cv->experiences->toArray());
    $competences = old('competences', $cv->competences->toArray());
    $langues = old('langues', $cv->langues->toArray());
    $loisirs = old('loisirs', $cv->loisirs->toArray());

    if (count($formations) === 0) $formations = [[]];
    if (count($experiences) === 0) $experiences = [[]];
    if (count($competences) === 0) $competences = [[]];
    if (count($langues) === 0) $langues = [[]];
    if (count($loisirs) === 0) $loisirs = [[]];

    $photoSrc = null;
    
    if (!empty($cv->photo)) {
        $photoSrc = (str_starts_with($cv->photo, 'http://') || str_starts_with($cv->photo, 'https://'))
            ? $cv->photo 

            : asset('storage/' . $cv->photo);
         


    }
@endphp

<style>
    .cv-editor {
        --cv-bg-start: #c7e9f1;
        --cv-bg-mid: #7dd3fc;
        --cv-bg-end: #5eead4;
        --cv-surface: #ffffff;
        --cv-border: #e5e7eb;
        --cv-text: #1f2937;
        --cv-muted: #64748b;
        --cv-primary: #111827;
        --cv-primary-hover: #000000;
    }

    .cv-editor .editor-shell {
        background: linear-gradient(135deg, var(--cv-bg-start), var(--cv-bg-mid), var(--cv-bg-end));
        border-radius: 20px;
        padding: 1.25rem;
    }

    .cv-editor .editor-card {
        background: var(--cv-surface);
        border: 1px solid var(--cv-border);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.1);
    }

    .cv-editor .editor-header {
        background: #f8fafc;
        border-bottom: 1px solid var(--cv-border);
        padding: 1rem 1.25rem;
    }

    .cv-editor .section-card {
        background: #fbfdff;
        border: 1px solid var(--cv-border);
        border-radius: 14px;
        padding: 1rem;
    }

    .cv-editor .item-card {
        background: #ffffff;
        border: 1px solid #dbe4ef;
        border-radius: 12px;
        padding: 1rem;
    }

    .cv-editor .section-title {
        color: var(--cv-text);
        font-weight: 700;
    }

    .cv-editor .form-label {
        color: var(--cv-text);
        font-weight: 600;
    }

    .cv-editor .form-control,
    .cv-editor .form-select {
        border: 1px solid #cfd8e3;
        border-radius: 10px;
    }

    .cv-editor .form-control:focus,
    .cv-editor .form-select:focus,
    .cv-editor .form-check-input:focus {
        border-color: #111827 !important;
        box-shadow: 0 0 0 0.2rem rgba(17, 24, 39, 0.15) !important;
    }

    .cv-editor .btn {
        border-radius: 10px;
        font-weight: 600;
    }

    .cv-editor .btn-primary {
        background: var(--cv-primary);
        border-color: var(--cv-primary);
    }

    .cv-editor .btn-primary:hover,
    .cv-editor .btn-primary:focus {
        background: var(--cv-primary-hover);
        border-color: var(--cv-primary-hover);
    }

    .cv-editor .btn-return-cvs {
        border-color: #374151;
        color: #ffffff;
        background: #374151;
        font-weight: 700;
    }

    .cv-editor .photo-preview-wrap {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.85rem;
        border: 1px solid #dbe4ef;
        border-radius: 12px;
        background: #f8fafc;
    }

    .cv-editor .photo-preview {
        width: 128px;
        height: 128px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #ffffff;
        box-shadow: 0 10px 18px rgba(15, 23, 42, 0.12);
        background: #e5e7eb;
    }

    .cv-editor .photo-preview-meta {
        color: var(--cv-muted);
        font-size: 0.92rem;
        line-height: 1.45;
    }
</style>

<div class="row justify-content-center cv-editor">
    <div class="col-12 col-xl-10">
        <div class="editor-shell">
            <div class="editor-card">
                <div class="editor-header">
                    <h2 class="h4 mb-1">{{ __('messages.edit_cv_complete') }}</h2>
                    <p class="text-secondary mb-0">{{ __('messages.edit_cv_subtitle') }}</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('cvs.update', $cv->id) }}" method="POST" enctype="multipart/form-data" class="vstack gap-4" novalidate>
                        @csrf
                        @method('PUT')

                        <section class="section-card">
                            <h3 class="h5 section-title mb-3">{{ __('messages.personal_info') }}</h3>

                            <div class="mb-3 photo-preview-wrap">
                                <img
                                    id="photoPreview"
                                    src="{{ $photoSrc ?: 'https://via.placeholder.com/128x128/e5e7eb/94a3b8?text=Photo' }}"
                                    alt="{{ __('messages.cv_photo_alt') }}"
                                    class="photo-preview"
                                >
                                <div class="photo-preview-meta">
                                    <div class="fw-semibold text-dark mb-1">{{ __('messages.current_photo') }}</div>
                                    <div>{{ __('messages.photo_preview_hint') }}</div>
                                    <div class="small mt-1">{{ __('messages.photo_formats_hint') }}</div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">{{ __('messages.new_photo') }}</label>
                                    <input id="photoInput" type="file" name="photo" accept=".jpg,.jpeg,.png" class="form-control @error('photo') is-invalid @enderror">
                                    @error('photo') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label">{{ __('messages.last_name') }}</label>
                                    <input type="text" name="nom" value="{{ old('nom', $cv->nom) }}" class="form-control @error('nom') is-invalid @enderror" pattern="[A-Za-zÀ-ÿ' -]+" title="{{ __('messages.letters_only_hint') }}">
                                    @error('nom') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label">{{ __('messages.first_name') }}</label>
                                    <input type="text" name="prenom" value="{{ old('prenom', $cv->prenom) }}" class="form-control @error('prenom') is-invalid @enderror" pattern="[A-Za-zÀ-ÿ' -]+" title="{{ __('messages.letters_only_hint') }}">
                                    @error('prenom') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label">{{ __('messages.title') }}</label>
                                    <input type="text" name="titre" value="{{ old('titre', $cv->titre) }}" class="form-control @error('titre') is-invalid @enderror">
                                    @error('titre') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label">{{ __('messages.birth_date') }}</label>
                                    <input type="date" name="date_naissance" value="{{ old('date_naissance', $cv->date_naissance) }}" class="form-control @error('date_naissance') is-invalid @enderror">
                                    @error('date_naissance') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label">{{ __('messages.email') }}</label>
                                    <input type="email" name="email" value="{{ old('email', $cv->email) }}" class="form-control @error('email') is-invalid @enderror">
                                    @error('email') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label">{{ __('messages.phone') }}</label>
                                    <input type="text" name="telephone" value="{{ old('telephone', $cv->telephone) }}" class="form-control @error('telephone') is-invalid @enderror">
                                    @error('telephone') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label">{{ __('messages.address') }}</label>
                                    <input type="text" name="adresse" value="{{ old('adresse', $cv->adresse) }}" class="form-control @error('adresse') is-invalid @enderror">
                                    @error('adresse') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </section>

                        <section class="section-card">
                            <h3 class="h5 section-title mb-3">{{ __('messages.profile') }}</h3>
                            <textarea name="profil" rows="4" class="form-control @error('profil') is-invalid @enderror">{{ old('profil', $cv->profil) }}</textarea>
                            @error('profil') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </section>

                        <section class="section-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="h5 section-title mb-0">{{ __('messages.formations') }}</h3>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="addFormation()">{{ __('messages.add_formation') }}</button>
                            </div>
                            <div id="formations-container" class="vstack gap-3">
                                @foreach($formations as $i => $formation)
                                    <div class="formation-item item-card">
                                        <div class="row g-3">
                                            <div class="col-12 col-md-6"><label class="form-label">{{ __('messages.diploma') }}</label><input type="text" name="formations[{{ $i }}][diplome]" value="{{ $formation['diplome'] ?? '' }}" class="form-control"></div>
                                            <div class="col-12 col-md-6"><label class="form-label">{{ __('messages.school') }}</label><input type="text" name="formations[{{ $i }}][etablissement]" value="{{ $formation['etablissement'] ?? '' }}" class="form-control"></div>
                                            <div class="col-12 col-md-4"><label class="form-label">{{ __('messages.start_date') }}</label><input type="date" name="formations[{{ $i }}][date_debut]" value="{{ $formation['date_debut'] ?? '' }}" class="form-control"></div>
                                            <div class="col-12 col-md-4"><label class="form-label">{{ __('messages.end_date') }}</label><input type="date" name="formations[{{ $i }}][date_fin]" value="{{ $formation['date_fin'] ?? '' }}" class="form-control"></div>
                                            <div class="col-12 col-md-4 d-flex align-items-end"><div class="form-check"><input type="checkbox" name="formations[{{ $i }}][en_cours]" value="1" class="form-check-input" {{ !empty($formation['en_cours']) ? 'checked' : '' }}><label class="form-check-label">{{ __('messages.in_progress') }}</label></div></div>
                                            <div class="col-12"><label class="form-label">{{ __('messages.description') }}</label><textarea name="formations[{{ $i }}][description]" rows="3" class="form-control">{{ $formation['description'] ?? '' }}</textarea></div>
                                        </div>
                                        <div class="mt-3 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.formation-item').remove()">{{ __('messages.remove') }}</button></div>
                                    </div>
                                @endforeach
                            </div>
                        </section>

                        <section class="section-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="h5 section-title mb-0">{{ __('messages.experiences') }}</h3>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="addExperience()">{{ __('messages.add_experience') }}</button>
                            </div>
                            <div id="experiences-container" class="vstack gap-3">
                                @foreach($experiences as $i => $experience)
                                    <div class="experience-item item-card">
                                        <div class="row g-3">
                                            <div class="col-12 col-md-6"><label class="form-label">{{ __('messages.position') }}</label><input type="text" name="experiences[{{ $i }}][poste]" value="{{ $experience['poste'] ?? '' }}" class="form-control"></div>
                                            <div class="col-12 col-md-6"><label class="form-label">{{ __('messages.company') }}</label><input type="text" name="experiences[{{ $i }}][entreprise]" value="{{ $experience['entreprise'] ?? '' }}" class="form-control"></div>
                                            <div class="col-12 col-md-4"><label class="form-label">{{ __('messages.start_date') }}</label><input type="date" name="experiences[{{ $i }}][date_debut]" value="{{ $experience['date_debut'] ?? '' }}" class="form-control"></div>
                                            <div class="col-12 col-md-4"><label class="form-label">{{ __('messages.end_date') }}</label><input type="date" name="experiences[{{ $i }}][date_fin]" value="{{ $experience['date_fin'] ?? '' }}" class="form-control"></div>
                                            <div class="col-12 col-md-4 d-flex align-items-end"><div class="form-check"><input type="checkbox" name="experiences[{{ $i }}][en_cours]" value="1" class="form-check-input" {{ !empty($experience['en_cours']) ? 'checked' : '' }}><label class="form-check-label">{{ __('messages.in_progress') }}</label></div></div>
                                            <div class="col-12"><label class="form-label">{{ __('messages.description') }}</label><textarea name="experiences[{{ $i }}][description]" rows="3" class="form-control">{{ $experience['description'] ?? '' }}</textarea></div>
                                        </div>
                                        <div class="mt-3 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.experience-item').remove()">{{ __('messages.remove') }}</button></div>
                                    </div>
                                @endforeach
                            </div>
                        </section>

                        <section class="section-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="h5 section-title mb-0">{{ __('messages.competences') }}</h3>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="addCompetence()">{{ __('messages.add_competence') }}</button>
                            </div>
                            <div id="competences-container" class="vstack gap-3">
                                @foreach($competences as $i => $competence)
                                    <div class="competence-item item-card">
                                        <div class="row g-3">
                                            <div class="col-12 col-md-8"><label class="form-label">{{ __('messages.skill_name') }}</label><input type="text" name="competences[{{ $i }}][nom_competence]" value="{{ $competence['nom_competence'] ?? '' }}" class="form-control"></div>
                                            <div class="col-12 col-md-4"><label class="form-label">{{ __('messages.level') }}</label><select name="competences[{{ $i }}][niveau]" class="form-select"><option value="">--</option>@foreach(['Debutant','Intermediaire','Avance','Expert'] as $n)<option value="{{ $n }}" {{ (($competence['niveau'] ?? '') === $n) ? 'selected' : '' }}>{{ __('messages.level_' . strtolower($n)) }}</option>@endforeach</select></div>
                                        </div>
                                        <div class="mt-3 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.competence-item').remove()">{{ __('messages.remove') }}</button></div>
                                    </div>
                                @endforeach
                            </div>
                        </section>

                        <section class="section-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="h5 section-title mb-0">{{ __('messages.langues') }}</h3>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="addLangue()">{{ __('messages.add_langue') }}</button>
                            </div>
                            <div id="langues-container" class="vstack gap-3">
                                @foreach($langues as $i => $langue)
                                    <div class="langue-item item-card">
                                        <div class="row g-3">
                                            <div class="col-12 col-md-8"><label class="form-label">{{ __('messages.language_name') }}</label><input type="text" name="langues[{{ $i }}][nom_langue]" value="{{ $langue['nom_langue'] ?? '' }}" class="form-control"></div>
                                            <div class="col-12 col-md-4"><label class="form-label">{{ __('messages.level') }}</label><select name="langues[{{ $i }}][niveau]" class="form-select"><option value="">--</option>@foreach(['Debutant','Intermediaire','Avance','Expert'] as $n)<option value="{{ $n }}" {{ (($langue['niveau'] ?? '') === $n) ? 'selected' : '' }}>{{ __('messages.level_' . strtolower($n)) }}</option>@endforeach</select></div>
                                        </div>
                                        <div class="mt-3 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.langue-item').remove()">{{ __('messages.remove') }}</button></div>
                                    </div>
                                @endforeach
                            </div>
                        </section>

                        <section class="section-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="h5 section-title mb-0">{{ __('messages.loisirs') }}</h3>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="addLoisir()">{{ __('messages.add_loisir') }}</button>
                            </div>
                            <div id="loisirs-container" class="vstack gap-3">
                                @foreach($loisirs as $i => $loisir)
                                    <div class="loisir-item item-card">
                                        <div class="row g-3">
                                            <div class="col-12"><label class="form-label">{{ __('messages.hobby_name') }}</label><input type="text" name="loisirs[{{ $i }}][nom_loisir]" value="{{ $loisir['nom_loisir'] ?? '' }}" class="form-control"></div>
                                        </div>
                                        <div class="mt-3 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.loisir-item').remove()">{{ __('messages.remove') }}</button></div>
                                    </div>
                                @endforeach
                            </div>
                        </section>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">{{ __('messages.save_all_changes') }}</button>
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

@include('cvs.partials.sections-js', ['formationIndex' => count($formations), 'experienceIndex' => count($experiences), 'competenceIndex' => count($competences), 'langueIndex' => count($langues), 'loisirIndex' => count($loisirs)])
<script>
    (function () {
        const input = document.getElementById('photoInput');
        const preview = document.getElementById('photoPreview');
        if (!input || !preview) return;

        input.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;
            preview.src = URL.createObjectURL(file);
        });
    })();
</script>
@endsection
