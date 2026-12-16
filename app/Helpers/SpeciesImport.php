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

use Illuminate\Support\Facades\DB;
use ImetCore\Models\Species;

/**
 * Import species and vernacular names from the CSV files shipped with the app.
 * Same result as ImetCore\Helpers\SpeciesUpdater, which can only run from start to end.
 */
class SpeciesImport extends ResumableImport
{
    protected const string NAME = 'species';

    /**
     * Start the import, or continue it if it was interrupted
     */
    public static function start(): void
    {
        if (! self::isInterrupted()) {
            self::begin();
        }
    }

    protected static function files(array $source): array
    {
        return [
            database_path(config('imet-core.csv_sample_files.species')),
            database_path(config('imet-core.csv_sample_files.vernacular_names')),
        ];
    }

    protected static function saveRows(array $rows): void
    {
        // Update only the columns of the current file
        Species::query()->upsert($rows, ['col_id'], array_keys($rows[0]));
    }

    protected static function finalize(): void
    {
        // Remove all records where species and genus and family are null
        Species::query()->whereNull('species')
            ->whereNull('genus')
            ->whereNull('family')
            ->delete();

        // Remove all duplicates: keep the lowest id, delete the rest.
        // (A self join takes 10 times longer: too close to the watchdog limit on slow computers)
        $duplicates = DB::query()
            ->fromSub(
                DB::table(new Species()->getTable())
                    ->select('id')
                    ->selectRaw('row_number() over (partition by species, genus, family, "order" order by id) as occurrence')
                    ->whereNotNull(['species', 'genus', 'family', 'order']),
                'species'
            )
            ->where('occurrence', '>', 1)
            ->pluck('id');
        Species::query()->whereIn('id', $duplicates)->delete();
    }
}
