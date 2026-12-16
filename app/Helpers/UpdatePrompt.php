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

namespace App\Helpers;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Native\Desktop\Facades\Alert;
use Symfony\Component\Finder\SplFileInfo;

/**
 * Asks the user whether to install an available update.
 */
class UpdatePrompt
{
    // "Later" comes first because Alert::show() also returns 0 when the dialog can't be shown
    private const int LATER = 0;

    private const int UPDATE = 1;

    /**
     * Allow the dialog, once the main window is visible. Returns false if it was already allowed.
     */
    public static function enable(): bool
    {
        return self::once('window_shown');
    }

    /**
     * Show the native dialog (it waits for the answer). Returns true only if the user accepts.
     */
    public static function accepted(string $version): bool
    {
        // NativePHP also checks for updates on its own at startup. If that check ends before the window
        // is visible it's ignored (AppListener checks again), if it ends later the update can be
        // reported twice, and the user is asked only once per launch.
        if (! Cache::has(self::key('window_shown')) || ! self::once($version)) {
            return false;
        }

        self::applyUserLocale();

        return Alert::new()
            ->type('warning')
            ->title(trans('offline.title'))
            ->detail(trans('offline.update.prompt_detail'))
            ->buttons([
                self::LATER => trans('offline.update.prompt_later'),
                self::UPDATE => trans('offline.update.prompt_accept'),
            ])
            ->defaultId(self::UPDATE)
            ->cancelId(self::LATER)
            ->show(trans('offline.update.prompt_message', ['version' => $version])) === self::UPDATE;
    }

    /**
     * True only the first time in the current launch
     */
    private static function once(string $name): bool
    {
        return Cache::add(self::key($name), true, now()->addMonth());
    }

    /**
     * The NativePHP secret changes at each launch
     */
    private static function key(string $name): string
    {
        return 'update_prompt_'.hash('sha256', (string) config('nativephp-internal.secret')).'_'.$name;
    }

    /**
     * The language is kept in the session, which NativePHP events don't have: use the latest one.
     * NativePHP always keeps the sessions in files.
     */
    private static function applyUserLocale(): void
    {
        $latest = collect(File::files(config('session.files')))
            ->sortByDesc(fn (SplFileInfo $file): int => $file->getMTime())
            ->first();
        if ($latest === null) {
            return;
        }

        Session::setId($latest->getFilename());
        Session::start();
        App::setLocale(Session::get('locale') ?? App::getLocale());
    }
}
