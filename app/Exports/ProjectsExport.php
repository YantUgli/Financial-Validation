<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProjectsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        // Ambil hanya proyek disetujui
        return Project::where('status_persetujuan', 'Disetujui')->get([
            'kode_proyek',
            'nama_proyek',
            'nilai_proyek',
            'alamat_proyek',
            'nilai_diajukan'
        ]);
    }

    public function headings(): array
    {
        return [
            'Kode Proyek',
            'Nama Proyek',
            'Nilai Proyek',
            'Alamat Proyek',
            'Total Pemakaian'
        ];
    }
}
