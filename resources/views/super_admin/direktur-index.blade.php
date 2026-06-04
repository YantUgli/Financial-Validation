@extends('layouts.app')

@section('title', 'Dashboard Direktur')

@section('content')
<main>
    <h1 style="font-size: 28px; font-weight: 700; margin-bottom: 20px;">Daftar Proyek</h1>

    @if(session('success'))
    <div style="background-color: #DFF2BF; color: #4F8A10; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
    @endif

    @forelse($projects as $project)
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
            <div>
                <h2 style="font-weight: 600; font-size: 20px;">{{ $project->nama_proyek }}</h2>
                <p><strong>Kode:</strong> {{ $project->kode_proyek }}</p>
                <p><strong>Nilai Diajukan:</strong> Rp {{ number_format($project->nilai_diajukan, 2, ',', '.') }}</p>
                <p>
                    <strong>Status:</strong>
                    @if($project->sudahDisetujui())
                    <span style="color: #28A745; font-weight: 600;">Disetujui</span>
                    @elseif($project->ditolak())
                    <span style="color: #D9534F; font-weight: 600;">Ditolak</span>
                    @else
                    <span style="color: #F0AD4E; font-weight: 600;">Menunggu</span>
                    @endif
                </p>
                @if($project->catatan_persetujuan)
                <p><strong>Catatan:</strong> {{ $project->catatan_persetujuan }}</p>
                @endif
            </div>

            <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap; margin-top: 10px;">
                @if($project->url_gambar)
                <img src="{{ $project->url_gambar }}" alt="Gambar Proyek" style="height: 80px; width: 80px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd;">
                @endif

                @if($project->url_file)
                <a href="{{ $project->url_file }}" target="_blank" class="btn btnPrimary" style="padding: 6px 12px; font-size: 14px;">Download File</a>
                @endif
            </div>
        </div>

        @if($project->menunggu())
        <div style="margin-top: 15px; display: flex; gap: 10px; flex-wrap: wrap;">
            <form action="{{ route('projects.approve', $project->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btnPrimary">Setujui</button>
            </form>
            <form action="{{ route('projects.reject', $project->id) }}" method="POST" style="display: flex; gap: 6px; flex-wrap: wrap;">
                @csrf
                <input type="text" name="catatan" placeholder="Catatan..." style="padding: 6px 10px; border-radius: 6px; border: 1px solid #ddd;">
                <button type="submit" class="btn btnDelete">Tolak</button>
            </form>
        </div>
        @endif
    </div>
    @empty
    <p style="text-align: center; color: #888; margin-top: 40px;">Belum ada proyek</p>
    @endforelse
    <div class="mt-3">
        <a href="/management" class="btn btn-secondary">
            ← Kembali
        </a>
    </div>
</main>
@endsection