@extends('layouts.app')

@section('title', __('messages.app_name'))

@section('content')
<style>
    .home-page {
        --home-ink: #17233b;
        --home-muted: #63718a;
        --home-primary: #4f46e5;
        --home-line: #e5eaf2;
        color: var(--home-ink);
        padding-bottom: 3rem;
    }

    .home-page h1,
    .home-page h2,
    .home-page h3,
    .home-page p {
        color: inherit;
    }

    .home-page .home-hero {
        position: relative;
        overflow: hidden;
        border: 1px solid #e6e9f4;
        border-radius: 28px;
        background:
            radial-gradient(ellipse at 86% 12%, rgba(196, 181, 253, 0.46), transparent 34%),
            linear-gradient(125deg, #f8f9ff 0%, #f2f5ff 54%, #edf8fb 100%);
        padding: clamp(2rem, 5vw, 4.5rem);
    }

    .home-page .home-hero::before {
        position: absolute;
        top: -105px;
        right: 24%;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(79, 70, 229, 0.1);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .home-page .hero-copy,
    .home-page .hero-visual {
        position: relative;
        z-index: 1;
    }

    .home-page .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        color: var(--home-primary);
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.11em;
        text-transform: uppercase;
    }

    .home-page .eyebrow::before {
        width: 23px;
        height: 2px;
        background: currentColor;
        content: "";
    }

    .home-page .hero-title {
        max-width: 650px;
        margin: 1.15rem 0;
        font-size: clamp(2.4rem, 5vw, 4.35rem);
        font-weight: 800;
        letter-spacing: -0.055em;
        line-height: 1.08;
    }

    .home-page .hero-title span {
        color: var(--home-primary);
    }

    .home-page .hero-description {
        max-width: 540px;
        margin-bottom: 1.8rem;
        color: var(--home-muted);
        font-size: clamp(1rem, 1.5vw, 1.13rem);
        line-height: 1.8;
    }

    .home-page .hero-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.8rem;
    }

    .home-page .hero-actions .btn,
    .home-page .home-cta .btn {
        border-radius: 12px;
        font-weight: 700;
        padding: 0.82rem 1.15rem;
    }

    .home-page .btn-home-primary {
        border-color: var(--home-primary);
        background: var(--home-primary);
        box-shadow: 0 9px 20px rgba(79, 70, 229, 0.2);
        color: #fff;
    }

    .home-page .btn-home-primary:hover,
    .home-page .btn-home-primary:focus {
        border-color: #4338ca;
        background: #4338ca;
        color: #fff;
    }

    .home-page .btn-home-secondary {
        border: 1px solid #d9deeb;
        background: rgba(255, 255, 255, 0.78);
        color: var(--home-ink);
    }

    .home-page .btn-home-secondary:hover,
    .home-page .btn-home-secondary:focus {
        border-color: #b7c0d4;
        background: #fff;
        color: var(--home-primary);
    }

    .home-page .preview-wrap {
        max-width: 430px;
        margin: 0 auto;
        padding: 1.1rem;
        border: 1px solid rgba(255, 255, 255, 0.85);
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.52);
        box-shadow: 0 26px 65px rgba(49, 61, 105, 0.14);
        transform: rotate(1.5deg);
    }

    .home-page .preview-topbar {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.15rem 0 0.9rem;
    }

    .home-page .preview-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #d3d9e7;
    }

    .home-page .preview-label {
        margin-left: auto;
        color: #7a8498;
        font-size: 0.67rem;
        font-weight: 700;
        letter-spacing: 0.04em;
    }

    .home-page .cv-preview {
        min-height: 365px;
        padding: clamp(1.2rem, 3vw, 1.8rem);
        border: 1px solid #edf0f5;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 8px 25px rgba(31, 41, 64, 0.08);
    }

    .home-page .cv-preview-head {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        padding-bottom: 1.2rem;
        border-bottom: 1px solid #edf0f5;
    }

    .home-page .cv-preview-avatar {
        display: grid;
        width: 47px;
        height: 47px;
        flex: 0 0 47px;
        place-items: center;
        border-radius: 14px;
        background: #eeedff;
        color: var(--home-primary);
    }

    .home-page .cv-preview-avatar svg,
    .home-page .feature-icon svg,
    .home-page .step-number svg {
        width: 22px;
        height: 22px;
        fill: none;
        stroke: currentColor;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-width: 1.8;
    }

    .home-page .preview-lines {
        display: grid;
        gap: 0.45rem;
        flex: 1;
    }

    .home-page .preview-line {
        display: block;
        height: 7px;
        border-radius: 99px;
        background: #e9edf4;
    }

    .home-page .preview-line.title {
        width: 56%;
        height: 10px;
        background: #26324a;
    }

    .home-page .preview-line.short {
        width: 38%;
    }

    .home-page .cv-preview-section {
        padding-top: 1.1rem;
    }

    .home-page .cv-preview-section h3 {
        margin-bottom: 0.65rem;
        color: #394661;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.09em;
        text-transform: uppercase;
    }

    .home-page .preview-item {
        display: grid;
        gap: 0.42rem;
        margin-bottom: 0.8rem;
    }

    .home-page .preview-item .preview-line:first-child {
        width: 68%;
        background: #cfd5e2;
    }

    .home-page .preview-item .preview-line:last-child {
        width: 91%;
        height: 5px;
        background: #edf0f5;
    }

    .home-page .preview-item.compact {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
    }

    .home-page .preview-chip {
        width: 65px;
        height: 19px;
        border: 1px solid #e7e9f7;
        border-radius: 99px;
        background: #f5f5ff;
    }

    .home-page .section-heading {
        max-width: 680px;
        margin: 0 auto 2.2rem;
        text-align: center;
    }

    .home-page .section-heading .eyebrow {
        justify-content: center;
    }

    .home-page .section-title {
        margin: 0.7rem 0;
        font-size: clamp(1.8rem, 3vw, 2.55rem);
        font-weight: 800;
        letter-spacing: -0.04em;
    }

    .home-page .section-description {
        margin-bottom: 0;
        color: var(--home-muted);
        line-height: 1.75;
    }

    .home-page .home-features,
    .home-page .home-steps {
        padding: clamp(3.2rem, 7vw, 5.5rem) 0 0;
    }

    .home-page .feature-card {
        height: 100%;
        padding: 1.55rem;
        border: 1px solid var(--home-line);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 10px 28px rgba(23, 35, 59, 0.045);
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .home-page .feature-card:hover {
        transform: translateY(-4px);
        border-color: #c9c7ff;
        box-shadow: 0 16px 34px rgba(23, 35, 59, 0.09);
    }

    .home-page .feature-icon {
        display: grid;
        width: 46px;
        height: 46px;
        margin-bottom: 1.15rem;
        place-items: center;
        border-radius: 14px;
        background: #f0efff;
        color: var(--home-primary);
    }

    .home-page .home-features .row > div:nth-child(2) .feature-icon {
        background: #e8f7f4;
        color: #17836f;
    }

    .home-page .home-features .row > div:nth-child(3) .feature-icon {
        background: #fff4e8;
        color: #b66b16;
    }

    .home-page .home-features .row > div:nth-child(4) .feature-icon {
        background: #eaf3ff;
        color: #3478c8;
    }

    .home-page .feature-card h3 {
        margin-bottom: 0.6rem;
        font-size: 1.05rem;
        font-weight: 800;
    }

    .home-page .feature-card p {
        margin-bottom: 0;
        color: var(--home-muted);
        font-size: 0.93rem;
        line-height: 1.7;
    }

    .home-page .steps-panel {
        padding: clamp(1.35rem, 3vw, 2.1rem);
        border: 1px solid var(--home-line);
        border-radius: 22px;
        background: #f8f9fc;
    }

    .home-page .step-card {
        height: 100%;
        padding: 1.25rem;
        border-radius: 15px;
        background: #fff;
    }

    .home-page .step-number {
        display: grid;
        width: 38px;
        height: 38px;
        margin-bottom: 1rem;
        place-items: center;
        border-radius: 12px;
        background: #eeedff;
        color: var(--home-primary);
        font-size: 0.9rem;
        font-weight: 800;
    }

    .home-page .step-card h3 {
        margin-bottom: 0.5rem;
        font-size: 1rem;
        font-weight: 800;
    }

    .home-page .step-card p {
        margin-bottom: 0;
        color: var(--home-muted);
        font-size: 0.9rem;
        line-height: 1.7;
    }

    .home-page .home-cta {
        position: relative;
        overflow: hidden;
        margin-top: clamp(3.2rem, 7vw, 5.5rem);
        padding: clamp(2rem, 5vw, 3.5rem);
        border-radius: 22px;
        background:
            radial-gradient(ellipse at 88% 0%, rgba(130, 120, 255, 0.38), transparent 38%),
            #202a48;
        color: #fff;
    }

    .home-page .home-cta h2 {
        max-width: 660px;
        margin-bottom: 0.7rem;
        color: #fff;
        font-size: clamp(1.65rem, 3vw, 2.4rem);
        font-weight: 800;
        letter-spacing: -0.035em;
    }

    .home-page .home-cta p {
        max-width: 600px;
        margin-bottom: 0;
        color: #cbd3e5;
        line-height: 1.75;
    }

    .home-page .home-cta .btn {
        flex: 0 0 auto;
        border-color: #fff;
        background: #fff;
        color: #273252;
    }

    .home-page .home-cta .btn:hover,
    .home-page .home-cta .btn:focus {
        border-color: #e5e7ff;
        background: #e5e7ff;
        color: #273252;
    }

    @media (max-width: 767.98px) {
        .home-page {
            padding-bottom: 2rem;
        }

        .home-page .home-hero {
            border-radius: 20px;
        }

        .home-page .hero-title {
            letter-spacing: -0.045em;
        }

        .home-page .preview-wrap {
            max-width: 360px;
            transform: none;
        }

        .home-page .cv-preview {
            min-height: 320px;
        }

        .home-page .home-cta {
            align-items: flex-start !important;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .home-page *,
        .home-page *::before,
        .home-page *::after {
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>

<main class="home-page">
    <section class="home-hero">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 hero-copy">
                <span class="eyebrow">{{ __('messages.home_eyebrow') }}</span>
                <h1 class="hero-title">{{ __('messages.home_hero_line_one') }} <span>{{ __('messages.home_hero_line_two') }}</span></h1>
                <p class="hero-description">{{ __('messages.home_hero_description') }}</p>
                <div class="hero-actions">
                    @auth
                        <a href="{{ route('cvs.create') }}" class="btn btn-home-primary">{{ __('messages.add_cv_complete') }} <span aria-hidden="true">&rarr;</span></a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-home-primary">{{ __('messages.start_now') }} <span aria-hidden="true">&rarr;</span></a>
                    @endauth
                    @auth
                        <a href="{{ Auth::user()->role === 'admin' ? route('cvs.index') : route('cvs.my') }}" class="btn btn-home-secondary">{{ Auth::user()->role === 'admin' ? __('messages.all_cvs') : __('messages.my_cvs') }}</a>
                    @else
                        <a href="#home-features-title" class="btn btn-home-secondary">{{ __('messages.discover') }}</a>
                    @endauth
                </div>
            </div>

            <div class="col-lg-5 hero-visual">
                <div class="preview-wrap" role="img" aria-label="{{ __('messages.home_preview_aria') }}">
                    <div class="preview-topbar" aria-hidden="true">
                        <span class="preview-dot"></span>
                        <span class="preview-dot"></span>
                        <span class="preview-dot"></span>
                        <span class="preview-label">{{ __('messages.home_preview_label') }}</span>
                    </div>
                    <div class="cv-preview" aria-hidden="true">
                        <div class="cv-preview-head">
                            <span class="cv-preview-avatar">
                                <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 20c.7-3.5 3.1-5.3 7-5.3s6.3 1.8 7 5.3"></path></svg>
                            </span>
                            <span class="preview-lines">
                                <span class="preview-line title"></span>
                                <span class="preview-line short"></span>
                            </span>
                        </div>
                        <div class="cv-preview-section">
                            <h3>{{ __('messages.home_preview_profile') }}</h3>
                            <div class="preview-item">
                                <span class="preview-line"></span>
                                <span class="preview-line"></span>
                            </div>
                        </div>
                        <div class="cv-preview-section">
                            <h3>{{ __('messages.experiences') }}</h3>
                            <div class="preview-item">
                                <span class="preview-line"></span>
                                <span class="preview-line"></span>
                            </div>
                            <div class="preview-item">
                                <span class="preview-line"></span>
                                <span class="preview-line"></span>
                            </div>
                        </div>
                        <div class="cv-preview-section">
                            <h3>{{ __('messages.formations') }}</h3>
                            <div class="preview-item">
                                <span class="preview-line"></span>
                                <span class="preview-line"></span>
                            </div>
                        </div>
                        <div class="cv-preview-section">
                            <h3>{{ __('messages.competences') }}</h3>
                            <div class="preview-item compact">
                                <span class="preview-chip"></span>
                                <span class="preview-chip"></span>
                                <span class="preview-chip"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="home-features" aria-labelledby="home-features-title">
        <div class="section-heading">
            <span class="eyebrow">{{ __('messages.home_features_eyebrow') }}</span>
            <h2 class="section-title" id="home-features-title">{{ __('messages.home_features_title') }}</h2>
            <p class="section-description">{{ __('messages.home_features_description') }}</p>
        </div>

        <div class="row g-3">
            <div class="col-sm-6 col-xl-3">
                <article class="feature-card">
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"></path></svg>
                    </span>
                    <h3>{{ __('messages.home_feature_create_title') }}</h3>
                    <p>{{ __('messages.home_feature_create_description') }}</p>
                </article>
            </div>
            <div class="col-sm-6 col-xl-3">
                <article class="feature-card">
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"></path><path d="M8 7h8M8 11h6"></path></svg>
                    </span>
                    <h3>{{ __('messages.home_feature_manage_title') }}</h3>
                    <p>{{ __('messages.home_feature_manage_description') }}</p>
                </article>
            </div>
            <div class="col-sm-6 col-xl-3">
                <article class="feature-card">
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6M8 13h8M8 17h8"></path></svg>
                    </span>
                    <h3>{{ __('messages.home_feature_pdf_title') }}</h3>
                    <p>{{ __('messages.home_feature_pdf_description') }}</p>
                </article>
            </div>
            <div class="col-sm-6 col-xl-3">
                <article class="feature-card">
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="m8 8-4 4 4 4M16 8l4 4-4 4M14 4l-4 16"></path></svg>
                    </span>
                    <h3>{{ __('messages.home_feature_xml_title') }}</h3>
                    <p>{{ __('messages.home_feature_xml_description') }}</p>
                </article>
            </div>
        </div>
    </section>

    <section class="home-steps" aria-labelledby="home-steps-title">
        <div class="steps-panel">
            <div class="section-heading">
                <span class="eyebrow">{{ __('messages.home_steps_eyebrow') }}</span>
                <h2 class="section-title" id="home-steps-title">{{ __('messages.home_steps_title') }}</h2>
                <p class="section-description">{{ __('messages.home_steps_description') }}</p>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <article class="step-card">
                        <span class="step-number">01</span>
                        <h3>{{ __('messages.step1_title') }}</h3>
                        <p>{{ __('messages.step1_desc') }}</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="step-card">
                        <span class="step-number">02</span>
                        <h3>{{ __('messages.step2_title') }}</h3>
                        <p>{{ __('messages.step2_desc') }}</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="step-card">
                        <span class="step-number">03</span>
                        <h3>{{ __('messages.step3_title') }}</h3>
                        <p>{{ __('messages.step3_desc') }}</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="home-cta d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4" aria-labelledby="home-cta-title">
        <div>
            <h2 id="home-cta-title">{{ __('messages.home_cta_title') }}</h2>
            <p>{{ __('messages.home_cta_description') }}</p>
        </div>
        @auth
            <a href="{{ route('cvs.create') }}" class="btn">{{ __('messages.add_cv_complete') }} <span aria-hidden="true">&rarr;</span></a>
        @else
            <a href="{{ route('register') }}" class="btn">{{ __('messages.start_now') }} <span aria-hidden="true">&rarr;</span></a>
        @endauth
    </section>
</main>
@endsection
