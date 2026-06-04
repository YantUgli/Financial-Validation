@extends('layouts.app')
@section('title','Data Proyek Disetujui')
@section('content')

<div class="container py-4">
    <h3 class="mb-4" style="color: #0D47FF;">Data Proyek Disetujui</h3>

    {{-- Tombol PDF & Excel --}}
    <div class="d-flex justify-content-start mb-3">
        <a href="{{ route('report.project.pdf') }}"
            class="btn btn-danger me-2" target="_blank">
            📄 Report PDF
        </a>

        <a href="{{ route('report.project.excel') }}"
            class="btn btn-success">
            📊 Export Excel
        </a>
    </div>

    {{-- DataTable --}}
    <table class="table table-bordered" id="projectTable">
        <thead>
            <tr>
                <th>Kode Proyek</th>
                <th>Nama Proyek</th>
                <th>Nilai Proyek</th>
                <th>Alamat Proyek</th>
                <th>Total Pemakaian</th>
                <th>Status</th>
                <th>Gambar</th>
                <th>File</th>
                <th>Aksi</th>
            </tr>
        </thead>
    </table>

    <div class="mt-3">
        <a href="/management" class="btn btn-secondary">
            ← Kembali
        </a>
    </div>

</div>

{{-- Optional: Modal tetap bisa disimpan kalau mau tambah proyek --}}
{{-- Tapi CRUD tetap ke ProjectController --}}
<div class="modal fade" id="projectModal">
    <div class="modal-dialog modal-lg">
        <form id="projectForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="id" name="id">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Form Proyek</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-2">
                        <label>Kode Proyek</label>
                        <input type="text" name="kode_proyek" id="kode_proyek" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>Nama Proyek</label>
                        <input type="text" name="nama_proyek" id="nama_proyek" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" class="form-control"></textarea>
                    </div>

                    <div class="mb-2">
                        <label>Alamat Proyek</label>
                        <textarea name="alamat_proyek" id="alamat_proyek" class="form-control"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label>Nilai Proyek</label>
                            <input type="number" name="nilai_proyek" id="nilai_proyek" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label>Total Pemakaian</label>
                            <input type="number" name="nilai_diajukan" id="nilai_diajukan" class="form-control" required>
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
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    $(function() {

        // DataTable khusus super admin → hanya proyek disetujui
        let table = $('#projectTable').DataTable({
            ajax: "{{ route('report.project.data') }}",
            columns: [
                { data: 'kode_proyek' },
                { data: 'nama_proyek' },
                {
                    data: 'nilai_proyek',
                    render: d => new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR'
                    }).format(d)
                },
                { data: 'alamat_proyek' },
                {
                    data: 'nilai_diajukan',
                    render: d => new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR'
                    }).format(d)
                },
                {
                    data: 'status_persetujuan',
                    render: () => `<span class="badge bg-success">Disetujui</span>`
                },
                {
                    data: 'path_gambar',
                    render: d => d ? `<img src="/storage/${d}" width="60">` : '-'
                },
                {
                    data: 'path_file',
                    render: d => d ? `<a href="/storage/${d}" target="_blank">Download</a>` : '-'
                },
                {
                    data: 'id',
                    render: id => `
                        <a href="/report/project/pdf/${id}" 
                           target="_blank"
                           class="btn btn-sm btn-danger">
                           PDF
                        </a>
                    `
                }
            ]
        });

        // Optional: Modal untuk tambah proyek
        $('#btnAdd').click(function() {
            $('#projectForm')[0].reset();
            $('#id').val('');
            $('#kode_proyek').prop('readonly', false);
            $('#projectModal').modal('show');
        });

        $('#projectForm').submit(function(e) {
            e.preventDefault();
            let id = $('#id').val();
            let url = id ? `/project/update/${id}` : `/project/store`;

            $.ajax({
                url: url,
                type: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: res => {
                    $('#projectModal').modal('hide');
                    table.ajax.reload();
                    toastr.success(res.message);
                },
                error: () => toastr.error('Gagal menyimpan data')
            });
        });

    });
</script>

@endsection
