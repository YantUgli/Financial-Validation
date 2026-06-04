<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Dompdf\Dompdf;
use Dompdf\Options;

class ProjectController extends Controller
{
    public function index()
    {
        $totalProject = Project::count();
        $approvedProject = Project::where('status_persetujuan', 'disetujui')->count();
        $rejectedProject = Project::where('status_persetujuan', 'ditolak')->count();
        $pendingProject = Project::where('status_persetujuan', 'menunggu')->count();
        $projects = Project::orderByDesc('created_at')->limit(8)->get();

        return view('pages.dashboard', compact(
            'totalProject',
            'approvedProject',
            'rejectedProject',
            'pendingProject',
            'projects'
        ));
    }


    public function getData()
    {
        return response()->json([
            'data' => Project::all()
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_proyek'    => 'required|string|max:150',
            'deskripsi'      => 'nullable|string',
            'alamat_proyek'  => 'nullable|string',
            'nilai_proyek'   => 'required|numeric|min:0',
            'nilai_diajukan' => 'required|numeric|min:0',
            'path_gambar'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'path_file'      => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        // AUTO GENERATE KODE PROYEK
        $lastProject = Project::latest()->first();

        if ($lastProject) {
            $lastNumber = (int) substr($lastProject->kode_proyek, 4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $data['kode_proyek'] = 'PRJ-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        // UPLOAD GAMBAR
        if ($request->hasFile('path_gambar')) {
            $data['path_gambar'] = $request->file('path_gambar')
                ->store('projects/gambar', 'public');
        }

        // UPLOAD FILE
        if ($request->hasFile('path_file')) {
            $data['path_file'] = $request->file('path_file')
                ->store('projects/file', 'public');
        }

        $data['status_persetujuan'] = 'menunggu';
        $data['dibuat_oleh'] = auth()->user()->name ?? 'super_admin';

        Project::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Proyek berhasil ditambahkan'
        ]);
    }

    public function generateCode()
    {
        $lastProject = Project::latest()->first();

        if ($lastProject) {
            $lastNumber = (int) substr($lastProject->kode_proyek, 4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $kode = 'PRJ-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        return response()->json([
            'kode' => $kode
        ]);
    }

    public function edit($id)
    {
        return response()->json(
            Project::findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $data = $request->validate([
            'nama_proyek'    => 'required|string|max:150',
            'deskripsi'      => 'nullable|string',
            'alamat_proyek'  => 'nullable|string',
            'nilai_proyek'   => 'required|numeric|min:0',
            'nilai_diajukan' => 'required|numeric|min:0',
            'path_gambar'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'path_file'      => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        if ($request->hasFile('path_gambar')) {

            if ($project->path_gambar) {
                Storage::disk('public')->delete($project->path_gambar);
            }

            $data['path_gambar'] = $request->file('path_gambar')
                ->store('projects/gambar', 'public');
        }

        if ($request->hasFile('path_file')) {

            if ($project->path_file) {
                Storage::disk('public')->delete($project->path_file);
            }

            $data['path_file'] = $request->file('path_file')
                ->store('projects/file', 'public');
        }

        $project->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Proyek berhasil diperbarui'
        ]);
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);

        if ($project->path_gambar) {
            Storage::disk('public')->delete($project->path_gambar);
        }

        if ($project->path_file) {
            Storage::disk('public')->delete($project->path_file);
        }

        $project->delete();

        return response()->json(['success' => true]);
    }

    /**
     * PDF Report
     */
    public function reportPdf()
    {
        $projects = Project::all();

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $html = view('super_admin.report-pdf', compact('projects'))->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $dompdf->stream('laporan_proyek.pdf');
    }
}
