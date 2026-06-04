@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<style>
    .dashboard-hero {
        background: linear-gradient(135deg, #0A2FCC, #0D47FF);
        color: #fff;
        border-radius: 1rem;
        padding: 3rem 2rem;
    }
    .dashboard-hero p {
        color: #c7d8ff;
    }
    .summary-card {
        border: none;
        border-radius: 1.25rem;
        box-shadow: 0 18px 45px rgba(12, 43, 122, 0.12);
    }
    .project-card {
        border-radius: 1.25rem;
        border: 1px solid rgba(13, 71, 255, 0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .project-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 40px rgba(13, 71, 255, 0.12);
    }
    .status-badge {
        font-size: 0.85rem;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        font-weight: 600;
    }
    .status-disetujui { background: rgba(27, 195, 135, 0.12); color: #1bc387; }
    .status-ditolak { background: rgba(229, 38, 55, 0.12); color: #e52637; }
    .status-menunggu { background: rgba(255, 193, 7, 0.16); color: #b38600; }
</style>

<!-- Hero Dashboard -->
<div class="dashboard-hero text-center mb-5">
    <h1 class="fw-bold mb-2">Dashboard Proyek</h1>
    <p class="mb-0">Sistem Validasi Keuangan Proyek PT. Prima Dwimitra. Lihat ringkasan status projek dan detail terbaru di sini.</p>
</div>

<div class="container">
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card summary-card p-4 text-center h-100">
                <div class="text-primary mb-3"><i class="bi bi-kanban-fill fs-2"></i></div>
                <h6 class="text-uppercase text-muted">Total Proyek</h6>
                <h2 class="fw-bold">{{ $totalProject }}</h2>
                <p class="text-muted mb-0">Semua proyek terdaftar</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card p-4 text-center h-100">
                <div class="text-success mb-3"><i class="bi bi-check-circle-fill fs-2"></i></div>
                <h6 class="text-uppercase text-muted">Disetujui</h6>
                <h2 class="fw-bold">{{ $approvedProject }}</h2>
                <p class="text-muted mb-0">Proyek yang sudah lolos validasi</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card p-4 text-center h-100">
                <div class="text-danger mb-3"><i class="bi bi-x-circle-fill fs-2"></i></div>
                <h6 class="text-uppercase text-muted">Ditolak</h6>
                <h2 class="fw-bold">{{ $rejectedProject }}</h2>
                <p class="text-muted mb-0">Proyek yang tidak disetujui</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card summary-card p-4 text-center h-100">
                <div class="text-warning mb-3"><i class="bi bi-hourglass-split fs-2"></i></div>
                <h6 class="text-uppercase text-muted">Menunggu</h6>
                <h2 class="fw-bold">{{ $pendingProject }}</h2>
                <p class="text-muted mb-0">Proyek masih dalam peninjauan</p>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card summary-card p-4 h-100">
                <h5 class="mb-3">Status Persetujuan Proyek</h5>
                <canvas id="approvalChart" height="260"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card summary-card p-4 h-100">
                <h5 class="mb-3">Ringkasan Proyek Terbaru</h5>
                <div class="row g-3">
                    @forelse ($projects as $project)
                        <div class="col-12">
                            <div class="project-card p-3 bg-white">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="mb-1">{{ $project->nama_proyek }}</h6>
                                        <small class="text-muted">{{ $project->kode_proyek }}</small>
                                    </div>
                                    <span class="status-badge {{ 'status-' . $project->status_persetujuan }}">
                                        {{ ucfirst($project->status_persetujuan) }}
                                    </span>
                                </div>
                                <p class="mb-2 text-truncate">{{ \Illuminate\Support\Str::limit($project->deskripsi ?? 'Tidak ada deskripsi', 80) }}</p>
                                <div class="d-flex justify-content-between text-muted small">
                                    <span>Nilai: Rp {{ number_format($project->nilai_proyek, 0, ',', '.') }}</span>
                                    <span>{{ $project->created_at->format('d M Y') }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="card project-card p-4 text-center border-0">
                                <p class="mb-0 text-muted">Belum ada proyek untuk ditampilkan.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('approvalChart');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Disetujui', 'Ditolak', 'Menunggu'],
                datasets: [{
                    data: [{{ $approvedProject }}, {{ $rejectedProject }}, {{ $pendingProject }}],
                    backgroundColor: ['#28a745', '#dc3545', '#ffc107'],
                    borderColor: '#fff',
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                return label + ': ' + value + ' proyek';
                            }
                        }
                    }
                }
            }
        });
    });
</script>

@endsection
