<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class DirekturController extends Controller
{
    /**
     * Tampilkan daftar proyek untuk direktur
     */
    public function index()
    {
        $projects = Project::all(); // ambil semua proyek
        return view('super_admin.direktur-index', compact('projects'));
    }

    /**
     * Setujui proyek
     */
    public function approve(Project $project)
    {
        $project->update([
            'status_persetujuan' => 'disetujui',
            'tanggal_persetujuan' => now(),
            'disetujui_oleh' => auth()->check() ? auth()->user()->name : 'Direktur Default',
        ]);

        return redirect()->route('superadmin.direktur-index')
            ->with('success', 'Proyek berhasil disetujui.');
    }

    /**
     * Tolak proyek
     */
    public function reject(Project $project, Request $request)
    {
        $project->update([
            'status_persetujuan' => 'ditolak',
            'catatan_persetujuan' => $request->catatan ?? null,
            'tanggal_persetujuan' => now(),
            'disetujui_oleh' => auth()->check() ? auth()->user()->name : 'Direktur Default',
        ]);

        return redirect()->route('superadmin.direktur-index')
            ->with('success', 'Proyek berhasil ditolak.');
    }
}
