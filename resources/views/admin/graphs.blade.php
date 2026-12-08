@extends('layouts.app')

@section('title', __('messages.admin_graphs_title'))

@section('content')
    <style>
        .dashboard-page {
            --cv-bg-start: #f0f9ff;
            --cv-bg-mid: #e0f2fe;
            --cv-bg-end: #ecfeff;
            --cv-surface: #ffffff;
            --cv-text: #1f2937;
            --cv-muted: #4b5563;
            --cv-border: #e5e7eb;
            --cv-primary: #111827;
            --cv-primary-soft: #f3f4f6;
        }

        .dashboard-shell {
            background: linear-gradient(135deg, var(--cv-bg-start), var(--cv-bg-mid), var(--cv-bg-end));
            border-radius: 0;
            padding: 1.5rem clamp(1rem, 3vw, 2.5rem);
            color: var(--cv-text);
            width: 100vw;
            margin-left: calc(50% - 50vw);
            margin-right: calc(50% - 50vw);
            min-height: calc(100vh - 120px);
        }

        .dashboard-card {
            background: var(--cv-surface);
            border: 1px solid #dbeafe;
            border-radius: 16px;
            box-shadow: 0 10px 22px rgba(14, 116, 144, 0.08);
        }

        .dashboard-kpi {
            background: #f8fbff;
            border: 1px solid #bae6fd;
            border-radius: 14px;
            padding: 0.9rem 1rem;
        }

        .dashboard-kpi .value {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--cv-primary);
            line-height: 1.1;
        }

        .dashboard-kpi .label {
            color: var(--cv-muted);
            font-size: 0.95rem;
            margin-bottom: 0.3rem;
        }

        .chart-block {
            padding: 1.25rem;
            border-top: 1px solid var(--cv-border);
        }

        .chart-block:first-of-type {
            border-top: 0;
        }

        .chart-title {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 0.35rem;
            color: var(--cv-text);
        }

        .chart-description {
            margin-bottom: 1rem;
            color: var(--cv-muted);
        }

        .chart-canvas-wrap {
            background: #ffffff;
            border: 2px solid #93c5fd;
            border-radius: 12px;
            padding: 0.5rem;
            box-shadow: 0 8px 16px rgba(59, 130, 246, 0.1);
        }

        .chart-canvas-wrap canvas {
            max-height: 265px;
        }

        .chart-canvas-wrap canvas#cvPieChart {
            max-height: 460px;
        }

        @media (max-width: 768px) {
            .chart-canvas-wrap canvas {
                max-height: 180px;
            }
        }
    </style>

    <section class="dashboard-page py-4 py-md-5">
        <div class="dashboard-shell">
            <div class="dashboard-card p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div class="text-center w-100">
                        <h1 class="h3 fw-bold mb-1">{{ __('messages.admin_graphs_title') }}</h1>
                        <p class="text-secondary mb-0">{{ __('messages.admin_graphs_subtitle') }}</p>
                    </div>
                    <div class="dashboard-kpi mx-auto">
                        <p class="label mb-1">{{ __('messages.total_cvs') }}</p>
                        <p class="value mb-0">{{ $totalCvs }}</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-card overflow-hidden">
                <div class="chart-block">
                    <h2 class="chart-title">{{ __('messages.chart_cvs_by_user') }}</h2>
                    <p class="chart-description">{{ __('messages.chart_cvs_by_user_desc') }}</p>
                    <div class="chart-canvas-wrap">
                        <canvas id="cvChart" width="700" height="265"></canvas>
                    </div>
                </div>

                <div class="chart-block">
                    <h2 class="chart-title">{{ __('messages.chart_cvs_by_date') }}</h2>
                    <p class="chart-description">{{ __('messages.chart_cvs_by_date_desc') }}</p>
                    <div class="chart-canvas-wrap">
                        <canvas id="cvLineChart" width="700" height="265"></canvas>
                    </div>
                </div>

                <div class="chart-block">
                    <h2 class="chart-title">{{ __('messages.chart_cvs_distribution') }}</h2>
                    <p class="chart-description">{{ __('messages.chart_cvs_distribution_desc') }}</p>
                    <div class="chart-canvas-wrap">
                        <canvas id="cvPieChart" width="900" height="460"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>
<!-- كتجيب مكتبة Chart.js
هي اللي كتخلي charts يخدمو -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      const labels = @json($chartLabels); // kiyakhod data mn laravel php o kiraja3ha java array
        const values = @json($chartValues);  //عدد CVs لكل user
        const dateLabels = @json($dateLabels); //تواريخ (line chart)
        const dateValues = @json($dateValues); //عدد CVs لكل يوم

        const ctxBar = document.getElementById('cvChart');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: @json(__('messages.chart_label_cv_count')),
                    data: values
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        const ctxLine = document.getElementById('cvLineChart');
        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: dateLabels,
                datasets: [{
                    label: @json(__('messages.chart_label_cvs_per_day')),
                    data: dateValues,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.2)',
                    tension: 0.2,
                    fill: true //كيعمر تحت الخط (visual فقط)
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
//توزيع CVs)
        const ctxPie = document.getElementById('cvPieChart');
        new Chart(ctxPie, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    label: @json(__('messages.chart_label_cv_distribution')),
                    data: values,
                    backgroundColor: [
                        '#2563eb',
                        '#16a34a',
                        '#dc2626',
                        '#f59e0b',
                        '#7c3aed',
                        '#0891b2',
                        '#84cc16',
                        '#f97316'
                    ]
                }]
            },
            options: {
                responsive: true
            }
        });
    </script>
@endsection
