@extends('layouts.app')

@section('title', $project->nama_proyek ?? 'Detail Proyek')

@section('content')

<style>
    .detail-hero { padding: 2.5rem 0; }
    .detail-card { border-radius: 1rem; overflow: hidden; box-shadow: 0 20px 50px rgba(10,30,80,0.08); }
    .detail-media { min-height: 340px; background-size: cover; background-position: center; }
    .status-pill { padding: 0.4rem 0.9rem; border-radius: 999px; font-weight:700 }
    .status-menunggu { background: rgba(255,193,7,0.12); color:#b38600 }
    .status-disetujui { background: rgba(40,167,69,0.12); color:#28a745 }
    .status-ditolak { background: rgba(220,53,69,0.12); color:#dc3545 }
    .meta-label { color:#6c757d; font-size:0.9rem }
    .value-amount { font-weight:700; color:#0d47ff }
</style>

<div class="container detail-hero">
    <div class="mb-3">
        <a href="{{ route('projects.index') }}" class="btn btn-sm btn-outline-secondary">&larr; Kembali ke Daftar Proyek</a>
    </div>

    <div class="card detail-card">
        <div class="row g-0">
            <div class="col-lg-6">
                <div class="detail-media" style="background-image: url('{{ $project->path_gambar ? asset('storage/' . $project->path_gambar) : asset('images/logo.png') }}')"></div>
            </div>
            <div class="col-lg-6">
                <div class="p-4 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="mb-1">{{ $project->nama_proyek }}</h2>
                            <div class="meta-label">{{ $project->kode_proyek }} • Dibuat: {{ $project->created_at->format('d M Y') }}</div>
                        </div>

                        <div>
                            @php $s = $project->status_persetujuan; @endphp
                            <div class="status-pill {{ 'status-' . $s }}">
                                {{ ucfirst($s) }}
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="meta-label">Nilai Proyek</div>
                        <div class="value-amount">Rp {{ number_format($project->nilai_proyek ?? 0, 0, ',', '.') }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="meta-label">Nilai Diajukan</div>
                        <div>Rp {{ number_format($project->nilai_diajukan ?? 0, 0, ',', '.') }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="meta-label">Nilai Disetujui</div>
                        <div>{{ $project->nilai_disetujui ? 'Rp ' . number_format($project->nilai_disetujui,0,',','.') : '-' }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="meta-label">Alamat Proyek</div>
                        <div>{{ $project->alamat_proyek ?? '-' }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="meta-label">Deskripsi</div>
                        <div class="mt-2">{{ $project->deskripsi ?? '-' }}</div>
                    </div>

                    <div class="mt-auto d-flex gap-2">
                        @if($project->path_file)
                            <a href="{{ asset('storage/' . $project->path_file) }}" target="_blank" class="btn btn-outline-primary">Unduh Dokumen</a>
                        @endif
                        <button type="button" class="btn btn-primary btnEditProject" data-id="{{ $project->id }}">Edit Proyek</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Edit Proyek --}}
<div class="modal fade" id="projectEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="projectEditForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="edit_project_id" name="id">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Proyek</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-2">
                        <label>Kode Proyek</label>
                        <input type="text" name="kode_proyek" id="edit_kode_proyek" class="form-control" readonly>
                    </div>

                    <div class="mb-2">
                        <label>Nama Proyek</label>
                        <input type="text" name="nama_proyek" id="edit_nama_proyek" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" id="edit_deskripsi" class="form-control"></textarea>
                    </div>

                    <div class="mb-2">
                        <label>Alamat Proyek</label>
                        <textarea name="alamat_proyek" id="edit_alamat_proyek" class="form-control"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label>Nilai Proyek</label>
                            <input type="number" name="nilai_proyek" id="edit_nilai_proyek" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label>Nilai Diajukan</label>
                            <input type="number" name="nilai_diajukan" id="edit_nilai_diajukan" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label>Gambar</label>
                        <input type="file" name="path_gambar" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>File Pendukung</label>
                        <input type="file" name="path_file" class="form-control">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    $(function() {
        const projectEditModal = new bootstrap.Modal(document.getElementById('projectEditModal'));

        $(document).on('click', '.btnEditProject', function() {
            const id = $(this).data('id');
            $.get(`/project/edit/${id}`, function(data) {
                $('#edit_project_id').val(data.id);
                $('#edit_kode_proyek').val(data.kode_proyek);
                $('#edit_nama_proyek').val(data.nama_proyek);
                $('#edit_deskripsi').val(data.deskripsi);
                $('#edit_alamat_proyek').val(data.alamat_proyek);
                $('#edit_nilai_proyek').val(data.nilai_proyek);
                $('#edit_nilai_diajukan').val(data.nilai_diajukan);

                projectEditModal.show();
            });
        });

        $('#projectEditForm').submit(function(e) {
            e.preventDefault();

            const id = $('#edit_project_id').val();
            const formData = new FormData(this);

            $.ajax({
                url: `/project/update/${id}`,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    projectEditModal.hide();
                    location.reload();
                },
                error: function() {
                    alert('Gagal memperbarui proyek.');
                }
            });
        });
    });
</script>

@endsection
