@extends('layouts.app')
@section('title','Data Proyek')
@section('content')

<div class="container py-4">
    <h3 class="mb-4" style="color: #0D47FF;">Data Proyek</h3>

    <button class="btn btn-primary mb-3" id="btnAdd">
        + Tambah Proyek
    </button>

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

{{-- MODAL --}}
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
                        <input type="text" name="kode_proyek" id="kode_proyek" class="form-control" readonly>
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

        let table = $('#projectTable').DataTable({
            ajax: "{{ route('project.data') }}",
            columns: [{
                    data: 'kode_proyek'
                },
                {
                    data: 'nama_proyek'
                },
                {
                    data: 'nilai_proyek',
                    render: d => new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR'
                    }).format(d)
                },
                {
                    data: 'alamat_proyek'
                },
                {
                    data: 'nilai_diajukan',
                    render: d => new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR'
                    }).format(d)
                },
                {
                    data: 'status_persetujuan'
                },
                {
                    data: 'path_gambar',
                    render: function(d) {
                        if (!d) return '-';
                        var url = '/storage/' + d.split('/').map(encodeURIComponent).join('/');
                        return '<img src="' + url + '" width="60" alt="Gambar Proyek">';
                    }
                },
                {
                    data: 'path_file',
                    render: function(d) {
                        if (!d) return '-';
                        var url = '/storage/' + d.split('/').map(encodeURIComponent).join('/');
                        return '<a href="' + url + '" target="_blank" download>Download</a>';
                    }
                },
                {
                    data: 'id',
                    render: id => `
                    <button class="btn btn-sm btnEdit" data-id="${id}">Edit</button>
                    <button class="btn btn-sm btnDelete" data-id="${id}">Hapus</button>
                `
                }
            ]
        });

        $('#btnAdd').click(function() {

            $('#projectForm')[0].reset();
            $('#id').val('');

            $.get('/project/generate-code', function(res) {

                $('#kode_proyek')
                    .val(res.kode)
                    .prop('readonly', true);

                $('#projectModal').modal('show');
            });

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

        $('#projectTable').on('click', '.btnEdit', function() {
            let id = $(this).data('id');
            $.get(`/project/edit/${id}`, data => {
                $('#id').val(data.id);
                $('#kode_proyek').val(data.kode_proyek).prop('readonly', true);
                $('#nama_proyek').val(data.nama_proyek);
                $('#deskripsi').val(data.deskripsi);
                $('#alamat_proyek').val(data.alamat_proyek);
                $('#nilai_proyek').val(data.nilai_proyek);
                $('#nilai_diajukan').val(data.nilai_diajukan);
                $('#projectModal').modal('show');
            });
        });

        $('#projectTable').on('click', '.btnDelete', function() {
            if (!confirm('Yakin hapus proyek ini?')) return;

            $.ajax({
                url: `/project/delete/${$(this).data('id')}`,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: () => table.ajax.reload()
            });
        });
    });
</script>
@endsection