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

use Closure;
use ImetCore\Helpers\ProtectedPlanetCSV;
use ImetCore\Models\ProtectedArea;
use Throwable;

/**
 * Import protected areas and OECMs from the dataset downloaded from the ProtectedPlanet website.
 * Same result as ImetCore\Helpers\ProtectedPlanetCSV::parseCSVFile(), which can only run from start to end.
 */
class ProtectedAreasImport extends ResumableImport
{
    protected const string NAME = 'protected_areas';

    protected const int CHUNK_SIZE = 200;

    /**
     * Start the import of a new dataset
     *
     * @throws Throwable
     */
    public static function start(string $zipFilePath): void
    {
        self::begin(['csv' => ProtectedPlanetCSV::extractZip($zipFilePath)]);
    }

    protected static function files(array $source): array
    {
        return [$source['csv']];
    }

    protected static function saveRows(array $rows): void
    {
        static $legacyGlobalIds = ProtectedPlanetCSV::getLegacyGlobalIDs();

        // parseProtectedArea() is private in imet-core: bind to its class instead of duplicating the mapping
        $parse = Closure::bind(
            static fn (array $row): ?array => ProtectedPlanetCSV::parseProtectedArea($row, $legacyGlobalIds),
            null,
            ProtectedPlanetCSV::class
        );

        ProtectedArea::query()->upsert(array_values(array_filter(array_map($parse, $rows))), ['global_id']);
    }
}
