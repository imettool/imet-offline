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

namespace App\Listeners;

use App\Events\ZoomInHotKeyPressed;
use App\Events\ZoomOutHotKeyPressed;
use App\Events\ZoomResetHotKeyPressed;
use App\Helpers\Zoom;

class ZoomListener
{
    public function handle(ZoomInHotKeyPressed|ZoomOutHotKeyPressed|ZoomResetHotKeyPressed $event): void
    {
        if ($event instanceof ZoomInHotKeyPressed) {
            Zoom::in();
        } elseif ($event instanceof ZoomOutHotKeyPressed) {
            Zoom::out();
        } else {
            Zoom::reset();
        }
    }
}
