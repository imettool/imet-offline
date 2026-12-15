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

use Illuminate\Console\Command;
use Native\Desktop\Drivers\Electron\Commands\BuildCommand;

class Build extends Command
{
    protected $signature = 'imet:build
        {--clean : clean the development environment before building}';

    protected $description = 'Build the IMET Offline application';

    public function handle(): int
    {
        // Clean the development environment before building
        if ($this->option('clean') && $this->call(ResetDevEnv::class) !== self::SUCCESS) {
            return self::FAILURE;
        }

        // Publish a new release to GitHub using NativePHP
        $this->call(BuildCommand::class, [
            'os' => 'win',
            'arch' => 'x64',
        ]);

        return 0;
    }
}
