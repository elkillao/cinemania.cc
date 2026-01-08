<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Config;
use App\Models\AutoAddLog;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class AutoAddController extends Controller
{
    private function getSettings($type)
    {
        $prefix = $type == 'movie' ? 'auto_add_movie_' : 'auto_add_tv_';
        
        return [
            'enabled' => Config::where('title', $prefix . 'enabled')->value('value'),
            'interval' => Config::where('title', $prefix . 'interval')->value('value'),
            'year_start' => Config::where('title', $prefix . 'year_start')->value('value'),
            'year_end' => Config::where('title', $prefix . 'year_end')->value('value'),
            'fetch_mode' => Config::where('title', $prefix . 'fetch_mode')->value('value') ?? 'popular',
            'type' => $type
        ];
    }

    private function updateSettings(Request $request, $type)
    {
        $request->validate([
            'interval' => 'required|numeric|min:5',
            'year_start' => 'required|numeric|min:1900|max:'.(date('Y')+5),
            'year_end' => 'required|numeric|min:1900|max:'.(date('Y')+5),
            'fetch_mode' => 'required|in:popular,top_rated,trending,recommended,blockbuster',
        ]);

        $prefix = $type == 'movie' ? 'auto_add_movie_' : 'auto_add_tv_';

        $enabled = $request->has('enabled') ? 1 : 0;
        Config::updateOrCreate(['title' => $prefix . 'enabled'], ['value' => $enabled]);
        Config::updateOrCreate(['title' => $prefix . 'interval'], ['value' => $request->interval]);
        Config::updateOrCreate(['title' => $prefix . 'year_start'], ['value' => $request->year_start]);
        Config::updateOrCreate(['title' => $prefix . 'year_end'], ['value' => $request->year_end]);
        
        Config::updateOrCreate(['title' => $prefix . 'fetch_mode'], ['value' => $request->fetch_mode]);

        if ($enabled) {
            $this->ensureProcessRunning($type);
        }
    }

    private function ensureProcessRunning($type)
    {
        try {
            $cmd = "app:auto-add-content --type={$type} --daemon";
            // Check if running
            $processCheck = \shell_exec("ps aux | grep \"{$cmd}\" | grep -v grep");
            
            if (!$processCheck) {
                $artisanPath = base_path('artisan');
                $phpPath = '/usr/bin/php83'; 
                $logPath = storage_path('logs/auto-add-' . $type . '.log');
                $fullCmd = "nohup {$phpPath} {$artisanPath} {$cmd} > {$logPath} 2>&1 &";
                \Log::info("Starting auto-add process: " . $fullCmd);
                \shell_exec($fullCmd);
            }
        } catch (\Throwable $e) {
            \Log::error("AutoAddController ensureProcessRunning error: " . $e->getMessage());
        }
    }

    private function isProcessRunning($type)
    {
        try {
            $cmd = "app:auto-add-content --type={$type} --daemon";
            $output = \shell_exec("ps aux | grep \"{$cmd}\" | grep -v grep");
            \Log::info("Checking process for {$type}. Output: " . $output);
            return (bool) $output;
        } catch (\Throwable $e) {
            \Log::error("AutoAddController isProcessRunning error: " . $e->getMessage());
            return false;
        }
    }

    public function indexMovies()
    {
        $settings = $this->getSettings('movie');
        $genres = Genre::all();
        $logs = AutoAddLog::where('content_type', 'movie')->orderBy('created_at', 'desc')->paginate(10)->onEachSide(1);
        $pageTitle = 'Auto Add Movies';
        $routePrefix = 'admin.auto_add.movies';
        $isRunning = $this->isProcessRunning('movie');
        
        return view('admin.auto_add.index', compact('settings', 'genres', 'logs', 'pageTitle', 'routePrefix', 'isRunning'));
    }

    public function updateMovies(Request $request)
    {
        $this->updateSettings($request, 'movie');
        $msg = $request->has('enabled') ? 'Auto-add movies service started' : 'Auto-add movies service stopped';
        return redirect()->back()->with('toastr_success', $msg);
    }

    public function runNowMovies()
    {
        try {
            Artisan::call('app:auto-add-content', ['--type' => 'movie', '--force' => true]);
            return redirect()->back()->with('toastr_success', 'Auto-add movies scan started.');
        } catch (\Exception $e) {
            return redirect()->back()->with('toastr_error', 'Error starting scan: ' . $e->getMessage());
        }
    }

    public function indexShows()
    {
        $settings = $this->getSettings('tv');
        $genres = Genre::all();
        $logs = AutoAddLog::where('content_type', 'tv')->orderBy('created_at', 'desc')->simplePaginate(10);
        $pageTitle = 'Auto Add TV Shows';
        $routePrefix = 'admin.auto_add.shows';
        $isRunning = $this->isProcessRunning('tv');
        
        return view('admin.auto_add.index', compact('settings', 'genres', 'logs', 'pageTitle', 'routePrefix', 'isRunning'));
    }

    public function updateShows(Request $request)
    {
        $this->updateSettings($request, 'tv');
        $msg = $request->has('enabled') ? 'Auto-add TV shows service started' : 'Auto-add TV shows service stopped';
        return redirect()->back()->with('toastr_success', $msg);
    }

    public function runNowShows()
    {
        try {
            Artisan::call('app:auto-add-content', ['--type' => 'tv', '--force' => true]);
            return redirect()->back()->with('toastr_success', 'Auto-add TV shows scan started.');
        } catch (\Exception $e) {
            return redirect()->back()->with('toastr_error', 'Error starting scan: ' . $e->getMessage());
        }
    }
    
    public function clearLogs(Request $request)
    {
        $type = $request->input('type');
        if ($type) {
            AutoAddLog::where('content_type', $type)->delete();
        } else {
            AutoAddLog::truncate();
        }
        return redirect()->back()->with('toastr_success', 'Logs cleared successfully');
    }
}
