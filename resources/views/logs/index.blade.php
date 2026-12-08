@extends('layouts.app')

@section('title', __('messages.history'))

@section('content')
<style>
    .history-page {
        --cv-bg-start: #f0f9ff;
        --cv-bg-mid: #e0f2fe;
        --cv-bg-end: #ecfeff;
        --cv-surface: #ffffff;
        --cv-text: #1f2937;
        --cv-border: #e5e7eb;
        --cv-row-hover: #dbeafe;
        --cv-row-alt: #eff6ff;
        --cv-col-sep: #bfdbfe;
    }

    .history-shell {
        background: linear-gradient(135deg, var(--cv-bg-start), var(--cv-bg-mid), var(--cv-bg-end));
        border-radius: 0;
        padding: 1.5rem clamp(1rem, 3vw, 2.5rem);
        width: 100vw;
        margin-left: calc(50% - 50vw);
        margin-right: calc(50% - 50vw);
        min-height: calc(100vh - 120px);
    }

    .history-card {
        background: var(--cv-surface);
        border: 1px solid #dbeafe;
        border-radius: 16px;
        box-shadow: 0 10px 22px rgba(14, 116, 144, 0.08);
    }

    .history-table {
        border-color: var(--cv-border);
        margin-bottom: 0;
        border: 2px solid #93c5fd;
    }

    .history-table thead th {
        background: #2563eb;
        color: #ffffff;
        text-align: center;
        white-space: nowrap;
        border-right: 1px solid var(--cv-col-sep);
    }

    .history-table thead th:last-child,
    .history-table tbody td:last-child {
        border-right: 0;
    }

    .history-table tbody td {
        color: var(--cv-text);
        text-align: center;
        vertical-align: middle;
        border-right: 1px solid var(--cv-col-sep);
        background: #ffffff;
    }

    .history-table tbody tr:nth-child(even) {
        background-color: var(--cv-row-alt);
    }

    .history-table.table-hover tbody tr:hover {
        background-color: var(--cv-row-hover);
    }
    .history-page .head-center {
        text-align: center;
    }

    .history-page .filter-box {
        border: 2px solid #bae6fd;
        border-radius: 14px;
        background: #f8fbff;
        padding: 0.9rem;
    }
</style>

<section class="history-page py-4 py-md-5">
    <div class="history-shell">
        <div class="history-card p-4 p-md-5">
            <h1 class="h3 fw-bold mb-4 head-center">{{ __('messages.history_title') }}</h1>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="d-flex flex-column flex-lg-row gap-2 gap-lg-3 align-items-lg-end mb-4 filter-box">
                <form method="GET" action="{{ route('logs.index') }}" class="row g-2 flex-grow-1">
                    <div class="col-12 col-md-4">
                        <label for="date_debut" class="form-label mb-1">{{ __('messages.start_date') }}</label>
                        <input type="date" id="date_debut" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="date_fin" class="form-label mb-1">{{ __('messages.end_date') }}</label>
                        <input type="date" id="date_fin" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
                    </div>
                    <div class="col-12 col-md-4 d-grid d-md-block">
                        <button type="submit" class="btn btn-primary mt-md-4">{{ __('messages.filter') }}</button>
                        <a href="{{ route('logs.index') }}" class="btn btn-outline-secondary mt-md-4 ms-md-2">{{ __('messages.reset') }}</a>
                    </div>
                </form>

                <form method="POST" action="{{ route('logs.cleanup.old') }}" class="d-grid">
                    @csrf
                    <button
                        type="submit"
                        class="btn btn-outline-danger"
                        onclick="return confirm('{{ __('messages.confirm_cleanup_logs') }}');"
                    >
                        {{ __('messages.cleanup_old_logs') }}
                    </button>
                </form>
            </div>

            @if($logs->count() === 0)
                <div class="alert alert-danger mb-0">{{ __('messages.no_logs') }}</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle history-table">
                        <thead>
                            <tr>
                                <th>{{ __('messages.log_id') }}</th>
                                <th>{{ __('messages.cv_id') }}</th>
                                <th>{{ __('messages.last_name') }}</th>
                                <th>{{ __('messages.first_name') }}</th>
                                <th>{{ __('messages.email') }}</th>
                                <th>{{ __('messages.title') }}</th>
                                <th>{{ __('messages.message') }}</th>
                                <th>{{ __('messages.deletion_date') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $log)
                                <tr>
                                    <td>{{ $log->id }}</td>
                                    <td>{{ $log->cv_id }}</td>
                                    <td>{{ $log->nom }}</td>
                                    <td>{{ $log->prenom }}</td>
                                    <td>{{ $log->email }}</td>
                                    <td>{{ $log->titre }}</td>
                                    <td>{{ $log->message }}</td>
                                    <td>{{ $log->deleted_at }}</td>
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
