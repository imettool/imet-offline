<?php

/*
 * Copyright (C) 2025 European Union
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by the Free Software Foundation,
 * either version 3 of the License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY;
 * without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 * See the GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

namespace App\Console\Commands;

use Illuminate\Foundation\Console\ViewCacheCommand;
use Symfony\Component\Finder\SplFileInfo;

/**
 * Replaces Laravel's view:cache when running inside NativePHP.
 *
 * NativePHP runs `artisan optimize` on every launch, and Laravel's view:cache
 * clears and recompiles every Blade template each time (several seconds).
 * Inside NativePHP this command only compiles templates that are missing or
 * out of date, and rebuilds everything once when the app version changes.
 * Outside NativePHP it behaves exactly like Laravel's command.
 */
class ViewCache extends ViewCacheCommand
{
    protected $signature = 'view:cache';

    private const string VERSION_MARKER = '.native_app_version';

    public function handle()
    {
        if (! config('nativephp-internal.running')) {
            parent::handle();

            return;
        }

        // Read the version from composer.json, not config(): NativePHP runs this
        // with the config cached at the previous launch, so after an update
        // config('nativephp.version') can still hold the old version.
        $version = (string) (json_decode((string) file_get_contents(base_path('composer.json')), true)['version'] ?? '');
        $marker = config('view.compiled').DIRECTORY_SEPARATOR.self::VERSION_MARKER;

        // New version installed: template timestamps can't be trusted
        // (they date from the build), so rebuild everything once.
        if (! is_file($marker) || file_get_contents($marker) !== $version) {
            parent::handle();
            file_put_contents($marker, $version);

            return;
        }

        $compiler = $this->laravel['view']->getEngineResolver()->resolve('blade')->getCompiler();
        $compiled = 0;

        $this->paths()->each(function (string $path) use ($compiler, &$compiled): void {
            $this->bladeFilesIn([$path])->each(function (SplFileInfo $file) use ($compiler, &$compiled): void {
                if ($compiler->isExpired($file->getRealPath())) {
                    $compiler->compile($file->getRealPath());
                    $compiled++;
                }
            });
        });

        $this->components->info("Blade templates up to date ({$compiled} recompiled).");
    }
}
