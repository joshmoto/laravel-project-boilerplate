<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Composer\InstalledVersions;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;

class HomeController extends Controller
{
    public function index(): View
    {
        $laravelVer = Application::VERSION;
        $phpVer = PHP_VERSION;

        // Fetch Filament version from Composer
        try {
            $filamentVer = InstalledVersions::getPrettyVersion('filament/filament');
            $filamentVer = ltrim($filamentVer ?? '5.0.0', 'v');
        } catch (\OutOfBoundsException $e) {
            $filamentVer = '5.0.0';
        }

        // Fetch Tailwind CSS version from node_modules
        $tailwindVer = '4.0.0';
        $tailwindPkgPath = base_path('node_modules/tailwindcss/package.json');
        if (file_exists($tailwindPkgPath)) {
            $tailwindPkg = json_decode(file_get_contents($tailwindPkgPath), true);
            $tailwindVer = $tailwindPkg['version'] ?? '4.0.0';
        }

        // Fetch Alpine.js version from node_modules
        $alpineVer = '3.0.0';
        $alpinePkgPath = base_path('node_modules/alpinejs/package.json');
        if (file_exists($alpinePkgPath)) {
            $alpinePkg = json_decode(file_get_contents($alpinePkgPath), true);
            $alpineVer = $alpinePkg['version'] ?? '3.0.0';
        }

        return view('home', [
            'laravelVer' => $laravelVer,
            'phpVer' => $phpVer,
            'filamentVer' => $filamentVer,
            'tailwindVer' => $tailwindVer,
            'alpineVer' => $alpineVer,
        ]);
    }
}
