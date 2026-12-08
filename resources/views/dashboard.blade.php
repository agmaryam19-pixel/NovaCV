@extends('layouts.app')

@section('title', __('messages.admin_dashboard'))

@section('content')
<style>
    .admin-dashboard {
        --admin-ink: #1d2942;
        --admin-muted: #718096;
        --admin-border: #e8edf4;
        --admin-primary: #5146e5;
        color: var(--admin-ink);
        padding: 1.4rem 0 2.5rem;
    }

    .admin-dashboard .dashboard-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .admin-dashboard .dashboard-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        margin-bottom: 0.55rem;
        color: var(--admin-primary);
        font-size: 0.77rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .admin-dashboard .dashboard-eyebrow::before {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #22a06b;
        content: "";
    }

    .admin-dashboard h1 {
        margin: 0;
        color: var(--admin-ink);
        font-size: clamp(1.65rem, 3vw, 2.15rem);
        font-weight: 800;
        letter-spacing: -0.045em;
    }

    .admin-dashboard .dashboard-subtitle {
        margin: 0.4rem 0 0;
        color: var(--admin-muted);
        font-size: 0.94rem;
    }

    .admin-dashboard .dashboard-card {
        height: 100%;
        border: 1px solid var(--admin-border);
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(28, 43, 74, 0.045);
    }

    .admin-dashboard .stat-card {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.75rem;
        min-height: 132px;
        padding: 1.15rem 1.2rem;
    }

    .admin-dashboard .stat-label {
        margin: 0 0 0.7rem;
        color: var(--admin-muted);
        font-size: 0.86rem;
        font-weight: 650;
    }

    .admin-dashboard .stat-value {
        margin: 0;
        color: var(--admin-ink);
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: -0.05em;
        line-height: 1;
    }

    .admin-dashboard .stat-caption {
        margin: 0.55rem 0 0;
        color: #8a94a6;
        font-size: 0.75rem;
    }

    .admin-dashboard .stat-icon,
    .admin-dashboard .action-icon {
        display: grid;
        flex: 0 0 auto;
        place-items: center;
        border-radius: 11px;
        background: #f0efff;
        color: var(--admin-primary);
    }

    .admin-dashboard .stat-icon {
        width: 42px;
        height: 42px;
    }

    .admin-dashboard .stat-icon svg,
    .admin-dashboard .action-icon svg {
        width: 20px;
        height: 20px;
        fill: none;
        stroke: currentColor;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-width: 1.8;
    }

    .admin-dashboard .stat-icon.stat-icon-green {
        background: #eaf7f0;
        color: #198754;
    }

    .admin-dashboard .stat-icon.stat-icon-amber {
        background: #fff5df;
        color: #b7791f;
    }

    .admin-dashboard .dashboard-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.1rem 1.25rem;
        border-bottom: 1px solid var(--admin-border);
    }

    .admin-dashboard .dashboard-section-head h2 {
        margin: 0;
        color: var(--admin-ink);
        font-size: 1rem;
        font-weight: 750;
    }

    .admin-dashboard .dashboard-section-head p {
        margin: 0.25rem 0 0;
        color: var(--admin-muted);
        font-size: 0.8rem;
    }

    .admin-dashboard .dashboard-section-head > a {
        font-size: 0.83rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
    }

    .admin-dashboard .recent-cv-list {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .admin-dashboard .recent-cv-item {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        padding: 0.95rem 1.25rem;
        border-bottom: 1px solid #f0f2f6;
    }

    .admin-dashboard .recent-cv-item:last-child {
        border-bottom: 0;
    }

    .admin-dashboard .cv-avatar {
        display: grid;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        place-items: center;
        border-radius: 12px;
        background: #f1f3f9;
        color: #54627d;
        font-size: 0.82rem;
        font-weight: 800;
    }

    .admin-dashboard .cv-summary {
        min-width: 0;
        flex: 1;
    }

    .admin-dashboard .cv-summary strong,
    .admin-dashboard .cv-summary span {
        display: block;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .admin-dashboard .cv-summary strong {
        color: var(--admin-ink);
        font-size: 0.87rem;
        font-weight: 700;
    }

    .admin-dashboard .cv-summary span {
        margin-top: 0.2rem;
        color: var(--admin-muted);
        font-size: 0.77rem;
    }

    .admin-dashboard .cv-date {
        flex: 0 0 auto;
        color: var(--admin-muted);
        font-size: 0.76rem;
    }

    .admin-dashboard .empty-state {
        padding: 2.5rem 1rem;
        color: var(--admin-muted);
        text-align: center;
    }

    .admin-dashboard .cv-summary a {
        color: inherit;
        text-decoration: none;
    }

    .admin-dashboard .cv-summary a:hover,
    .admin-dashboard .cv-summary a:focus {
        color: var(--admin-primary);
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .admin-dashboard .quick-actions {
        display: grid;
        gap: 0.7rem;
        padding: 1rem;
    }

    .admin-dashboard .action-link {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        padding: 0.85rem;
        border: 1px solid var(--admin-border);
        border-radius: 12px;
        color: var(--admin-ink);
        text-decoration: none;
        transition: border-color 0.18s ease, background 0.18s ease, transform 0.18s ease;
    }

    .admin-dashboard .action-link:hover,
    .admin-dashboard .action-link:focus {
        transform: translateY(-1px);
        border-color: #cbc9fb;
        background: #fafaff;
        color: var(--admin-primary);
    }

    .admin-dashboard .action-icon {
        width: 38px;
        height: 38px;
    }

    .admin-dashboard .action-copy {
        min-width: 0;
        flex: 1;
    }

    .admin-dashboard .action-copy strong,
    .admin-dashboard .action-copy span {
        display: block;
    }

    .admin-dashboard .action-copy strong {
        font-size: 0.85rem;
        font-weight: 750;
    }

    .admin-dashboard .action-copy span {
        margin-top: 0.18rem;
        color: var(--admin-muted);
        font-size: 0.75rem;
        line-height: 1.4;
    }

    .admin-dashboard .action-arrow {
        color: #9aa4b6;
        font-size: 1.2rem;
    }

    @media (max-width: 575.98px) {
        .admin-dashboard {
            padding-top: 1rem;
        }

        .admin-dashboard .dashboard-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .admin-dashboard .stat-card {
            min-height: 116px;
            padding: 1rem;
        }

        .admin-dashboard .dashboard-section-head {
            padding: 1rem;
        }

        .admin-dashboard .recent-cv-item {
            gap: 0.65rem;
            padding: 0.85rem 1rem;
        }

        .admin-dashboard .cv-date {
            font-size: 0.68rem;
        }
    }
</style>

<section class="admin-dashboard">
    <header class="dashboard-heading">
        <div>
            <span class="dashboard-eyebrow">{{ __('messages.admin_space') }}</span>
            <h1>{{ __('messages.admin_dashboard') }}</h1>
            <p class="dashboard-subtitle">{{ __('messages.dashboard_subtitle') }}</p>
        </div>
        <a href="{{ route('admin.graphs') }}" class="btn btn-outline-primary">
            {{ __('messages.view_analytics') }}
            <span aria-hidden="true">→</span>
        </a>
    </header>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-4">
            <article class="dashboard-card stat-card">
                <div>
                    <p class="stat-label">{{ __('messages.total_cvs') }}</p>
                    <p class="stat-value">{{ number_format($totalCvs) }}</p>
                    <p class="stat-caption">{{ __('messages.all_cvs_platform') }}</p>
                </div>
                <span class="stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M7 3.75h7l4 4v12.5H7a2 2 0 0 1-2-2v-12.5a2 2 0 0 1 2-2Z"/><path d="M14 3.75v4h4M9 12h6M9 15.5h6"/></svg>
                </span>
            </article>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <article class="dashboard-card stat-card">
                <div>
                    <p class="stat-label">{{ __('messages.total_users') }}</p>
                    <p class="stat-value">{{ number_format($totalUsers) }}</p>
                    <p class="stat-caption">{{ __('messages.registered_accounts') }}</p>
                </div>
                <span class="stat-icon stat-icon-green" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2"/><path d="M3.5 19a5.5 5.5 0 0 1 11 0M16 5.5a3 3 0 0 1 0 5.8M17 14a5 5 0 0 1 3.5 4.8"/></svg>
                </span>
            </article>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <article class="dashboard-card stat-card">
                <div>
                    <p class="stat-label">{{ __('messages.cvs_this_month') }}</p>
                    <p class="stat-value">{{ number_format($monthlyCvs) }}</p>
                    <p class="stat-caption">{{ __('messages.since_month_start') }}</p>
                </div>
                <span class="stat-icon stat-icon-amber" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><rect x="4" y="5.5" width="16" height="15" rx="2"/><path d="M8 3.5v4M16 3.5v4M4 10h16M8 14h2M14 14h2M8 17h2"/></svg>
                </span>
            </article>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-7">
            <section class="dashboard-card h-100" aria-labelledby="recent-cvs-title">
                <div class="dashboard-section-head">
                    <div>
                        <h2 id="recent-cvs-title">{{ __('messages.recent_cvs') }}</h2>
                        <p>{{ __('messages.recent_cvs_description') }}</p>
                    </div>
                    <a href="{{ route('cvs.index') }}">{{ __('messages.view_all') }} <span aria-hidden="true">→</span></a>
                </div>

                <ul class="recent-cv-list">
                    @forelse($recentCvs as $cv)
                        <li class="recent-cv-item">
                            <span class="cv-avatar" aria-hidden="true">{{ mb_substr($cv->prenom ?: $cv->nom, 0, 1) }}</span>
                            <div class="cv-summary">
                                <strong><a href="{{ route('cvs.show', $cv->id) }}">{{ $cv->prenom }} {{ $cv->nom }}</a></strong>
                                <span>{{ $cv->titre ?: __('messages.no_title') }} · {{ $cv->user?->nom }} {{ $cv->user?->prenom }}</span>
                            </div>
                            <time class="cv-date" datetime="{{ $cv->created_at->toDateString() }}">{{ $cv->created_at->format('d/m/Y') }}</time>
                        </li>
                    @empty
                        <li class="empty-state">{{ __('messages.no_cv') }}</li>
                    @endforelse
                </ul>
            </section>
        </div>

        <div class="col-12 col-xl-5">
            <section class="dashboard-card h-100" aria-labelledby="quick-actions-title">
                <div class="dashboard-section-head">
                    <div>
                        <h2 id="quick-actions-title">{{ __('messages.admin_quick_actions') }}</h2>
                        <p>{{ __('messages.admin_quick_actions_description') }}</p>
                    </div>
                </div>
                <div class="quick-actions">
                    <a href="{{ route('admin.graphs') }}" class="action-link">
                        <span class="action-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 19.5h16M6.5 16V10M12 16V5M17.5 16v-8"/></svg></span>
                        <span class="action-copy"><strong>{{ __('messages.admin_graphs_title') }}</strong><span>{{ __('messages.admin_graphs_subtitle') }}</span></span>
                        <span class="action-arrow" aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('cvs.xml.tools') }}" class="action-link">
                        <span class="action-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m8 8-4 4 4 4M16 8l4 4-4 4M14 5l-4 14"/></svg></span>
                        <span class="action-copy"><strong>{{ __('messages.xml_tools') }}</strong><span>{{ __('messages.xml_tools_subtitle') }}</span></span>
                        <span class="action-arrow" aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('cvs.procedure') }}" class="action-link">
                        <span class="action-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 5h14v14H5zM8 9h8M8 12h8M8 15h5"/></svg></span>
                        <span class="action-copy"><strong>{{ __('messages.procedure') }}</strong><span>{{ __('messages.procedure_title') }}</span></span>
                        <span class="action-arrow" aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('logs.index') }}" class="action-link">
                        <span class="action-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4.5 7.5h15M6 4.5h12v16H6zM9 11h6M9 14.5h6M9 18h3"/></svg></span>
                        <span class="action-copy"><strong>{{ __('messages.history') }}</strong><span>{{ __('messages.history_title') }}</span></span>
                        <span class="action-arrow" aria-hidden="true">→</span>
                    </a>
                </div>
            </section>
        </div>
    </div>
</section>
@endsection
