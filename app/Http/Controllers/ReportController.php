<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\ProjectsExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    // Data untuk DataTable
    public function data()
    {
        $projects = Project::where('status_persetujuan', 'Disetujui')->get();
        return datatables($projects)->make(true);
    }

    // PDF semua proyek
    public function pdfAll()
    {
        $projects = Project::where('status_persetujuan', 'Disetujui')->get();
        $pdf = Pdf::loadView('reports.project-pdf', compact('projects'));
        return $pdf->download('report-proyek.pdf');
    }

    // PDF per proyek
    public function pdfSingle($id)
    {
        $project = Project::findOrFail($id);

        $pdf = Pdf::loadView('reports.project-single-pdf', compact('project'))
            ->setPaper('A4', 'portrait');

        // kalau mau nomor halaman, bisa ditambahkan via view (CSS @page)
        return $pdf->download("laporan-proyek-{$project->kode_proyek}.pdf");
    }

    public function exportExcel()
    {
        return Excel::download(new ProjectsExport, 'report-proyek.xlsx');
    }
}
