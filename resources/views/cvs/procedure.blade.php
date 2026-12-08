@extends('layouts.app')

@section('title', __('messages.procedure_title'))

@section('content')
<style>
    .procedure-page {
        --cv-bg-start: #f0f9ff;
        --cv-bg-mid: #e0f2fe;
        --cv-bg-end: #ecfeff;
        --cv-surface: #ffffff;
        --cv-text: #1f2937;
        --cv-muted: #4b5563;
        --cv-border: #e5e7eb;
        --cv-primary: #111827;
        --cv-header-soft: #f8fafc;
        --cv-row-hover: #dbeafe;
        --cv-row-alt: #eff6ff;
        --cv-col-sep: #bfdbfe;
    }

    .procedure-shell {
        background: linear-gradient(135deg, var(--cv-bg-start), var(--cv-bg-mid), var(--cv-bg-end));
        border-radius: 0;
        padding: 1.5rem clamp(1rem, 3vw, 2.5rem);
        color: var(--cv-text);
        width: 100vw;
        margin-left: calc(50% - 50vw);
        margin-right: calc(50% - 50vw);
        min-height: calc(100vh - 120px);
    }

    .procedure-card {
        background: var(--cv-surface);
        border: 1px solid #dbeafe;
        border-radius: 16px;
        box-shadow: 0 10px 22px rgba(14, 116, 144, 0.08);
    }

    .procedure-kpi {
        background: #f8fbff;
        border: 1px solid #bae6fd;
        border-radius: 14px;
        padding: 0.85rem 1rem;
        display: inline-block;
    }

    .procedure-kpi strong {
        color: var(--cv-primary);
    }

    .procedure-table {
        border-color: var(--cv-border);
        margin-bottom: 0;
        border: 2px solid #93c5fd;
    }

    .procedure-table thead th {
        background: #2563eb;
        color: #ffffff;
        border-bottom-width: 1px;
        white-space: nowrap;
        border-right: 1px solid var(--cv-col-sep);
        text-align: center;
    }

    .procedure-table thead th:last-child {
        border-right: 0;
    }

    .procedure-table tbody td {
        color: var(--cv-text);
        vertical-align: middle;
        border-right: 1px solid var(--cv-col-sep);
        text-align: center;
        background: #ffffff;
    }

    .procedure-table tbody td:last-child {
        border-right: 0;
    }

    .procedure-table tbody tr:nth-child(even) {
        background-color: var(--cv-row-alt);
    }

    .procedure-table.table-hover tbody tr:hover {
        background-color: var(--cv-row-hover);
    }
    .procedure-page .head-center {
        text-align: center;
    }

    .procedure-chart-card {
        border: 1px solid #bae6fd;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 8px 16px rgba(59, 130, 246, 0.1);
    }

    .chart-wrap {
        position: relative;
        min-height: 320px;
    }
</style>

<section class="procedure-page py-4 py-md-5">
    <div class="procedure-shell">
        <div class="procedure-card p-4 p-md-5">
            <div class="d-flex flex-column align-items-center gap-3 mb-4 head-center">
                <div>
                    <h1 class="h3 fw-bold mb-2">{{ __('messages.procedure_title') }}</h1>
                    <p class="text-secondary mb-0">{{ __('messages.procedure_admin_mode') }}</p>
                </div>
                <div class="procedure-kpi">
                    <strong>{{ __('messages.total_cvs') }}:</strong> {{ $totalCvs }}
                </div>
            </div>

            @if(count($rows) === 0)
                <div class="alert alert-danger mb-0">{{ __('messages.procedure_no_data') }}</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle procedure-table">
                        <thead>
                            <tr>
                                <th>{{ __('messages.id') }}</th>
                                <th>{{ __('messages.last_name') }}</th>
                                <th>{{ __('messages.first_name') }}</th>
                                <th>{{ __('messages.email') }}</th>
                                <th>{{ __('messages.total_cvs') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $row)
                                <tr>
                                    <td>{{ $row->id }}</td>
                                    <td>{{ $row->nom }}</td>
                                    <td>{{ $row->prenom }}</td>
                                    <td>{{ $row->email }}</td>
                                    <td><span class="badge text-bg-light border">{{ $row->total_cvs }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </div>
</section>
@endsection
