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

use Native\Desktop\Facades\Settings;
use Native\Desktop\Facades\Window;

/**
 * Zoom of the whole webview (Electron's webContents zoom), as in a browser.
 * The level is kept in the NativePHP settings, in percent.
 */
class Zoom
{
    public const int DEFAULT = 100;

    public const int MIN = 50;

    public const int MAX = 200;

    private const int STEP = 10;

    private const string SETTING_KEY = 'zoom';

    public static function in(): void
    {
        self::set(self::get() + self::STEP);
    }

    public static function out(): void
    {
        self::set(self::get() - self::STEP);
    }

    public static function reset(): void
    {
        self::set(self::DEFAULT);
    }

    /**
     * Apply the stored level to the window.
     * NativePHP restores the factor the window was opened with each time a page is loaded.
     */
    public static function apply(): void
    {
        Window::get('root')->zoomFactor(self::factor());
    }

    public static function factor(): float
    {
        return self::get() / 100;
    }

    private static function get(): int
    {
        return self::clamp((int) Settings::get(self::SETTING_KEY, self::DEFAULT));
    }

    private static function set(int $zoom): void
    {
        Settings::set(self::SETTING_KEY, self::clamp($zoom));
        self::apply();
    }

    private static function clamp(int $zoom): int
    {
        return max(self::MIN, min(self::MAX, $zoom));
    }
}
