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

namespace App\Http\Controllers;

use App\Helpers\Zoom;
use Illuminate\Http\Response;

class ZoomController extends Controller
{
    /**
     * Change the zoom level, or re-apply the current one after a page load
     */
    public function __invoke(string $action): Response
    {
        match ($action) {
            'in' => Zoom::in(),
            'out' => Zoom::out(),
            'reset' => Zoom::reset(),
            default => Zoom::apply(),
        };

        return response()->noContent();
    }
}
