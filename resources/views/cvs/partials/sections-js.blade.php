<script>
    let formationIndex = {{ $formationIndex }};
    let experienceIndex = {{ $experienceIndex }};
    let competenceIndex = {{ $competenceIndex }};
    let langueIndex = {{ $langueIndex }};
    let loisirIndex = {{ $loisirIndex }};

    const txt = {
        diploma: @json(__('messages.diploma')),
        school: @json(__('messages.school')),
        startDate: @json(__('messages.start_date')),
        endDate: @json(__('messages.end_date')),
        inProgress: @json(__('messages.in_progress')),
        description: @json(__('messages.description')),
        position: @json(__('messages.position')),
        company: @json(__('messages.company')),
        skillName: @json(__('messages.skill_name')),
        languageName: @json(__('messages.language_name')),
        hobbyName: @json(__('messages.hobby_name')),
        level: @json(__('messages.level')),
        levelBeginner: @json(__('messages.level_debutant')),
        levelIntermediate: @json(__('messages.level_intermediaire')),
        levelAdvanced: @json(__('messages.level_avance')),
        levelExpert: @json(__('messages.level_expert')),
        remove: @json(__('messages.remove'))
    };

    function addFormation() {
        const i = formationIndex++;
        document.getElementById('formations-container').insertAdjacentHTML('beforeend', `
            <div class="border rounded-3 p-3 bg-light formation-item">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label">${txt.diploma}</label>
                        <input type="text" name="formations[${i}][diplome]" class="form-control">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">${txt.school}</label>
                        <input type="text" name="formations[${i}][etablissement]" class="form-control">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">${txt.startDate}</label>
                        <input type="date" name="formations[${i}][date_debut]" class="form-control">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">${txt.endDate}</label>
                        <input type="date" name="formations[${i}][date_fin]" class="form-control">
                    </div>
                    <div class="col-12 col-md-4 d-flex align-items-end">
                        <div class="form-check mt-2">
                            <input type="checkbox" name="formations[${i}][en_cours]" value="1" class="form-check-input">
                            <label class="form-check-label">${txt.inProgress}</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">${txt.description}</label>
                        <textarea name="formations[${i}][description]" rows="3" class="form-control"></textarea>
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.formation-item').remove()">${txt.remove}</button>
                </div>
            </div>
        `);
    }

    function addExperience() {
        const i = experienceIndex++;
        document.getElementById('experiences-container').insertAdjacentHTML('beforeend', `
            <div class="border rounded-3 p-3 bg-light experience-item">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label">${txt.position}</label>
                        <input type="text" name="experiences[${i}][poste]" class="form-control">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">${txt.company}</label>
                        <input type="text" name="experiences[${i}][entreprise]" class="form-control">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">${txt.startDate}</label>
                        <input type="date" name="experiences[${i}][date_debut]" class="form-control">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">${txt.endDate}</label>
                        <input type="date" name="experiences[${i}][date_fin]" class="form-control">
                    </div>
                    <div class="col-12 col-md-4 d-flex align-items-end">
                        <div class="form-check mt-2">
                            <input type="checkbox" name="experiences[${i}][en_cours]" value="1" class="form-check-input">
                            <label class="form-check-label">${txt.inProgress}</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">${txt.description}</label>
                        <textarea name="experiences[${i}][description]" rows="3" class="form-control"></textarea>
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.experience-item').remove()">${txt.remove}</button>
                </div>
            </div>
        `);
    }

    function addCompetence() {
        const i = competenceIndex++;
        document.getElementById('competences-container').insertAdjacentHTML('beforeend', `
            <div class="border rounded-3 p-3 bg-light competence-item">
                <div class="row g-3">
                    <div class="col-12 col-md-8">
                        <label class="form-label">${txt.skillName}</label>
                        <input type="text" name="competences[${i}][nom_competence]" class="form-control">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">${txt.level}</label>
                        <select name="competences[${i}][niveau]" class="form-select">
                            <option value="">--</option>
                            <option value="Debutant">${txt.levelBeginner}</option>
                            <option value="Intermediaire">${txt.levelIntermediate}</option>
                            <option value="Avance">${txt.levelAdvanced}</option>
                            <option value="Expert">${txt.levelExpert}</option>
                        </select>
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.competence-item').remove()">${txt.remove}</button>
                </div>
            </div>
        `);
    }

    function addLangue() {
        const i = langueIndex++;
        document.getElementById('langues-container').insertAdjacentHTML('beforeend', `
            <div class="border rounded-3 p-3 bg-light langue-item">
                <div class="row g-3">
                    <div class="col-12 col-md-8">
                        <label class="form-label">${txt.languageName}</label>
                        <input type="text" name="langues[${i}][nom_langue]" class="form-control">
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label">${txt.level}</label>
                        <select name="langues[${i}][niveau]" class="form-select">
                            <option value="">--</option>
                            <option value="Debutant">${txt.levelBeginner}</option>
                            <option value="Intermediaire">${txt.levelIntermediate}</option>
                            <option value="Avance">${txt.levelAdvanced}</option>
                            <option value="Expert">${txt.levelExpert}</option>
                        </select>
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.langue-item').remove()">${txt.remove}</button>
                </div>
            </div>
        `);
    }

    function addLoisir() {
        const i = loisirIndex++;
        document.getElementById('loisirs-container').insertAdjacentHTML('beforeend', `
            <div class="border rounded-3 p-3 bg-light loisir-item">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-10">
                        <label class="form-label">${txt.hobbyName}</label>
                        <input type="text" name="loisirs[${i}][nom_loisir]" class="form-control">
                    </div>
                    <div class="col-12 col-md-2 text-md-end">
                        <button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="this.closest('.loisir-item').remove()">${txt.remove}</button>
                    </div>
                </div>
            </div>
        `);
    }
</script>
