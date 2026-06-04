@extends('layouts.app')

@section('title', 'Daftar Proyek')

@section('content')

@php
$projects = \App\Models\Project::orderByDesc('created_at')->get();
$getImage = fn($p) => $p && $p->path_gambar ? asset('storage/' . $p->path_gambar) : asset('images/logo.png');
@endphp

<style>
    .projects-hero {
        padding: 3.5rem 0 2rem;
        text-align: center
    }

    .projects-hero h1 {
        font-weight: 800;
        color: #0D47FF
    }

    .projects-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
    }

    @media (max-width: 992px) {
        .projects-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .projects-grid {
            grid-template-columns: 1fr;
        }
    }

    .project-card {
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 18px 45px rgba(20, 35, 60, 0.07);
        display: flex;
        flex-direction: column
    }

    .project-card .media {
        height: 220px;
        background-size: cover;
        background-position: center;
    }

    .project-card .body {
        padding: 1.15rem 1rem;
        flex: 1;
        display: flex;
        flex-direction: column
    }

    .project-card h5 {
        margin: 0 0 0.45rem 0;
        font-weight: 700
    }

    .project-card .meta {
        color: #6c757d;
        font-size: 0.9rem
    }

    .project-card .btn-detail {
        margin-top: 0.75rem
    }

    .badge-type {
        position: absolute;
        left: 14px;
        top: 14px;
        background: #4dff07;
        color: #111;
        padding: 0.35rem 0.7rem;
        border-radius: 999px;
        font-weight: 700
    }

    .badge-approved {
        background: #28a745;
        color: white;
    }

    .badge-rejected {
        background: #dc3545;
        color: white;
    }

    .badge-pending {
        background: #ffc107;
        color: #111;
    }

    .card-wrap {
        position: relative
    }
</style>

<div class="projects-hero">
    <h1>Daftar Proyek</h1>
    <p class="text-muted">Lihat proyek-proyek terbaru dan status persetujuannya.</p>
</div>

<div class="container mb-5">
    @if($projects->isEmpty())
    <div class="card p-4 text-center">
        <p class="mb-0">Belum ada proyek yang terdaftar.</p>
    </div>
    @else
    <div class="projects-grid">
        @foreach($projects as $project)
        <div class="project-card">
            <div class="card-wrap">
                <div class="media" style="background-image: url('{{ $project->path_gambar ? asset('storage/' . $project->path_gambar) : asset('images/logo.png') }}')"></div>
                <div class="badge-type
                            @if($project->status_persetujuan == 'disetujui')
                                badge-approved
                            @elseif($project->status_persetujuan == 'ditolak')
                                badge-rejected
                            @else
                                badge-pending
                            @endif
                        ">
                    {{ ucfirst($project->status_persetujuan) }}
                </div>
            </div>

            <div class="body">
                <h5>{{ $project->nama_proyek }}</h5>
                <div class="meta">{{ $project->kode_proyek }} • Rp {{ number_format($project->nilai_proyek,0,',','.') }}</div>
                <p class="text-truncate mt-2 mb-0">{{ \Illuminate\Support\Str::limit($project->deskripsi ?? 'Tidak ada deskripsi', 120) }}</p>

                <div class="mt-auto d-flex justify-content-between align-items-center">
                    <small class="text-muted">Dibuat oleh: {{ $project->dibuat_oleh ?? '-' }}</small>
                    <a href="{{ route('projects.show', $project->id) }}" class="btn btn-sm btn-outline-primary btn-detail">Detail</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

@endsection