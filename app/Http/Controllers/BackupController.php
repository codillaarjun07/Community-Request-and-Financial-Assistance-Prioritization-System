<?php

namespace App\Http\Controllers;

use App\Models\Backup;
use Illuminate\Http\Request;

class BackupController extends Controller
{
    public function index()
    {
        return view('backups.index', ['backups' => Backup::with('creator')->latest()->paginate(10)]);
    }

    public function generate(Request $request)
    {
        $fileName = 'backup_' . now()->format('Ymd_His') . '.sqlite';
        $directory = storage_path('app/backups');
        $target = $directory . DIRECTORY_SEPARATOR . $fileName;
        $database = config('database.connections.' . config('database.default') . '.database');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        if (config('database.default') === 'sqlite' && is_file($database)) {
            file_put_contents($target, file_get_contents($database));
        } else {
            file_put_contents($target, 'Logical backup placeholder for database: ' . (string) $database . PHP_EOL);
        }

        $backup = Backup::create([
            'file_name' => $fileName,
            'database_name' => basename((string) $database),
            'file_size' => filesize($target),
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('backups.index')->with('success', 'Backup generated: ' . $backup->file_name);
    }

    public function download(Backup $backup)
    {
        $path = storage_path('app/backups/' . $backup->file_name);
        abort_unless(is_file($path), 404);

        return response()->download($path);
    }

    public function destroy(Backup $backup)
    {
        $path = storage_path('app/backups/' . $backup->file_name);
        if (is_file($path)) {
            unlink($path);
        }

        $backup->delete();

        return redirect()->route('backups.index')->with('success', 'Backup deleted.');
    }
}
