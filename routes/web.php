<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\DirekturController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Api\UserController;
use App\Models\Project;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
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
});

// Public project listing (accessible without login)
Route::get('/projects', function () {
    return view('pages.project');
})->name('projects.index');

// Public project detail page
Route::get('/projects/{id}', function ($id) {
    $project = Project::findOrFail($id);
    return view('pages.project-detail', compact('project'));
})->name('projects.show');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/management', function () {
        return view('pages.management');
    })->name('management');

    Route::middleware('role:admin,superadmin')->group(function () {
        Route::get('/admin', fn() => view('super_admin.admin-index'))
            ->name('superadmin.admin-index');

        Route::prefix('project')->group(function () {
            Route::get('/', [ProjectController::class, 'index'])->name('project.index');
            Route::get('/data', [ProjectController::class, 'getData'])->name('project.data');
            Route::get('/generate-code', [ProjectController::class, 'generateCode']);
            Route::post('/store', [ProjectController::class, 'store']);
            Route::get('/edit/{id}', [ProjectController::class, 'edit']);
            Route::post('/update/{id}', [ProjectController::class, 'update']);
            Route::delete('/delete/{id}', [ProjectController::class, 'destroy']);
            Route::get('/report/pdf', [ProjectController::class, 'reportPdf'])->name('project.report.pdf');
        });
    });

    // Debug route to inspect authenticated user's role (remove in production)
    Route::get('/debug-user', function () {
        $user = auth()->user();
        $normalize = fn($s) => preg_replace('/[^a-z0-9]/', '', strtolower(trim((string) $s)));
        return response()->json([
            'authenticated' => auth()->check(),
            'raw_role' => $user?->role ?? null,
            'normalized_role' => $normalize($user?->role ?? null),
        ]);
    })->middleware('auth');

    Route::middleware('role:direktur,superadmin')->group(function () {
        Route::get('/direktur', [DirekturController::class, 'index'])
            ->name('superadmin.direktur-index');
        Route::post('/direktur/{project}/approve', [DirekturController::class, 'approve'])
            ->name('projects.approve');
        Route::post('/direktur/{project}/reject', [DirekturController::class, 'reject'])
            ->name('projects.reject');
    });

    Route::middleware('role:superadmin')->group(function () {
        Route::get('/report', fn() => view('super_admin.report'))
            ->name('superadmin.report');

        Route::prefix('report')->group(function () {
            Route::get('/project', function () {
                return view('reports.project-index');
            })->name('report.project.index');

            Route::get('/project/data', [ReportController::class, 'data'])
                ->name('report.project.data');
            Route::get('/project/pdf', [ReportController::class, 'pdfAll'])
                ->name('report.project.pdf');
            Route::get('/project/pdf/{id}', [ReportController::class, 'pdfSingle']);
            Route::get('/project/excel', [ReportController::class, 'exportExcel'])
                ->name('report.project.excel');
        });

        Route::get('/user', fn() => view('pages.user'))->name('user.index');
    });
});

Route::prefix('api')->middleware('web')->group(function () {
    Route::post('/login', [AuthController::class, 'apiLogin']);
    Route::post('/register', [AuthController::class, 'apiRegister']);
    Route::post('/logout', [AuthController::class, 'apiLogout'])->middleware('auth');
    Route::get('/user', [AuthController::class, 'apiUser'])->middleware('auth');

    Route::middleware(['auth', 'role:superadmin'])->group(function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::get('/users/{user}', [UserController::class, 'show']);
        Route::put('/users/{user}', [UserController::class, 'update']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
    });
});
