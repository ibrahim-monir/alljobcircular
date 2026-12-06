<?php

namespace App\Http\Controllers;

use App\Services\AdminBackupManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminBackupController extends Controller
{
    public function index(AdminBackupManager $backupManager)
    {
        $backups = $backupManager->all();

        return view('dashboard.backups', compact('backups'));
    }

    public function store(AdminBackupManager $backupManager)
    {
        $filename = $backupManager->create();

        return back()->with('success', __('Backup created successfully: :filename', ['filename' => $filename]));
    }

    public function download(string $backup, AdminBackupManager $backupManager)
    {
        $path = $backupManager->downloadPath($backup);

        return Storage::disk('local')->download($path, $backup);
    }

    public function restore(Request $request, string $backup, AdminBackupManager $backupManager)
    {
        $request->validate([
            'confirmation' => ['required', 'in:RESTORE'],
        ]);
        $safetyBackup = $backupManager->restore($backup);

        return back()->with('success', __('Backup restored. Safety backup created: :filename', ['filename' => $safetyBackup]));
    }
}
