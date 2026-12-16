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

use App\Helpers\ImetEnv;
use App\Helpers\UpdatePrompt;
use Illuminate\Support\Facades\App;
use Log;
use Native\Desktop\Events\App\ApplicationBooted;
use Native\Desktop\Events\Windows\WindowShown;
use Native\Desktop\Facades\AutoUpdater;

class AppListener
{
    public function handle(ApplicationBooted|WindowShown $event): void
    {
        if ($event instanceof WindowShown) {
            // Check for updates only now: the dialog would open behind the splash screen and block the page load
            if (UpdatePrompt::enable() && App::environment('production')) {
                AutoUpdater::checkForUpdates();
            }

            return;
        }

        // Log the application booted event
        Log::info('Booting application...');
        Log::info('Current version: '.ImetEnv::getVersion());
        Log::info('Application booted successfully.');
    }
}
