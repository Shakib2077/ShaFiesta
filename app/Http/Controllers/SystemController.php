<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\View\View;

class SystemController extends Controller
{
    public function maintenance(): View
    {
        return view('system.maintenance', [
            'backups' => $this->getBackups(),
            'health' => $this->getHealth(),
        ]);
    }

    /* ─── Backup ──────────────────────────────────────────── */
    public function createBackup(): \Illuminate\Http\RedirectResponse
    {
        $db = config('database.connections.' . config('database.default'));
        $dbName = $db['database'];
        $date = now()->format('Y-m-d_H-i-s');
        $filename = "backup_{$dbName}_{$date}.sql";
        $backupDir = storage_path('app/backups');

        if (!is_dir($backupDir)) mkdir($backupDir, 0755, true);

        $host = $db['host'] ?? '127.0.0.1';
        $port = $db['port'] ?? '3306';
        $user = $db['username'] ?? 'root';
        $pass = $db['password'] ?? '';
        $path = $backupDir . '/' . $filename;

        $cmd = sprintf(
            'mysqldump --host=%s --port=%s --user=%s --result-file=%s %s 2>&1',
            escapeshellarg($host), escapeshellarg($port), escapeshellarg($user),
            escapeshellarg($path), escapeshellarg($dbName)
        );

        if (!empty($pass)) {
            $cmd = sprintf(
                'mysqldump --host=%s --port=%s --user=%s --password=%s --result-file=%s %s 2>&1',
                escapeshellarg($host), escapeshellarg($port), escapeshellarg($user),
                escapeshellarg($pass), escapeshellarg($path), escapeshellarg($dbName)
            );
        }

        exec($cmd, $output, $exitCode);

        if ($exitCode === 0 && file_exists($path)) {
            ActivityLog::log('backup_created', "Database backup created: {$filename}");
            return back()->with('success', "Backup created: {$filename} (" . number_format(filesize($path) / 1024, 1) . " KB)");
        }

        return back()->with('error', 'Backup failed. Check mysqldump is available and credentials are correct.');
    }

    public function downloadBackup(string $filename): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $path = storage_path("app/backups/{$filename}");
        abort_unless(file_exists($path), 404);

        // Prevent directory traversal
        if (basename($path) !== $filename) abort(403);

        return response()->download($path);
    }

    public function deleteBackup(string $filename): \Illuminate\Http\RedirectResponse
    {
        $path = storage_path("app/backups/{$filename}");
        if (file_exists($path) && basename($path) === $filename) {
            unlink($path);
            ActivityLog::log('backup_deleted', "Backup deleted: {$filename}");
        }
        return back()->with('success', 'Backup deleted.');
    }

    /* ─── System Health ───────────────────────────────────── */
    public function health(): array
    {
        return $this->getHealth();
    }

    /* ─── Cache & Optimize ────────────────────────────────── */
    public function clearCache(): \Illuminate\Http\RedirectResponse
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');
        ActivityLog::log('cache_cleared', 'Application cache cleared');
        return back()->with('success', 'All caches cleared successfully.');
    }

    public function optimize(): \Illuminate\Http\RedirectResponse
    {
        Artisan::call('config:cache');
        Artisan::call('route:cache');
        Artisan::call('view:cache');
        ActivityLog::log('app_optimized', 'Application optimized (config, routes, views cached)');
        return back()->with('success', 'Application optimized successfully.');
    }

    /* ─── Helpers ─────────────────────────────────────────── */
    private function getBackups(): array
    {
        $dir = storage_path('app/backups');
        if (!is_dir($dir)) return [];

        $files = glob($dir . '/*.sql');
        $backups = [];
        foreach ($files as $f) {
            $name = basename($f);
            $backups[] = [
                'name' => $name,
                'size' => number_format(filesize($f) / 1024, 1) . ' KB',
                'size_bytes' => filesize($f),
                'date' => filemtime($f),
                'date_human' => date('d M Y, h:i A', filemtime($f)),
            ];
        }
        usort($backups, fn ($a, $b) => $b['date'] <=> $a['date']);
        return $backups;
    }

    private function getHealth(): array
    {
        // Database
        try {
            DB::connection()->getPdo();
            $dbStatus = 'healthy';
            $dbTables = DB::select('SHOW TABLES');
        } catch (\Exception $e) {
            $dbStatus = 'error';
            $dbTables = [];
        }

        // Storage
        $storageUsed = $this->directorySize(storage_path());
        $storageLimit = disk_free_space(storage_path()) ?: 0;

        // Application
        $appDebug = config('app.debug');
        $phpVersion = phpversion();
        $laravelVersion = app()->version();

        return [
            'database' => [
                'status' => $dbStatus,
                'tables' => count($dbTables),
                'connection' => config('database.default'),
            ],
            'storage' => [
                'used' => $this->formatBytes($storageUsed),
                'free' => $this->formatBytes($storageLimit),
                'backup_dir' => is_dir(storage_path('app/backups')) ? 'exists' : 'missing',
            ],
            'application' => [
                'php_version' => $phpVersion,
                'laravel_version' => $laravelVersion,
                'debug_mode' => $appDebug ? 'ON' : 'OFF',
                'environment' => app()->environment(),
                'cache_driver' => config('cache.default'),
                'session_driver' => config('session.driver'),
            ],
        ];
    }

    private function directorySize(string $path): int
    {
        $size = 0;
        try {
            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS));
            foreach ($iterator as $file) {
                $size += $file->getSize();
            }
        } catch (\Exception $e) {
            return 0;
        }
        return $size;
    }

    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 1) . ' ' . $units[$i];
    }
}
