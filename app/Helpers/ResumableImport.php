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
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Import CSV files in short steps, one per HTTP request (see resources/js/importRunner.js).
 *
 * Short requests leave the PHP server (which handles one request at a time) free to answer the watchdog.
 * Each step saves its rows and the position reached in the same transaction: if PHP is killed, the import
 * continues from the last completed step.
 */
abstract class ResumableImport
{
    /** Name of the import, as saved in the import_progress table */
    protected const string NAME = '';

    protected const int CHUNK_SIZE = 300;

    /** How long a step keeps importing chunks [in seconds] */
    private const float STEP_DURATION = 1;

    private const string TABLE = 'import_progress';

    /**
     * The CSV files to import, in order
     *
     * @param  array<string, mixed>  $source
     * @return array<int, string>
     */
    abstract protected static function files(array $source): array;

    /**
     * Save a chunk of rows. It must be safe to run on rows that already exist (upsert).
     *
     * @param  array<int, array<string, string>>  $rows
     */
    abstract protected static function saveRows(array $rows): void;

    /**
     * Executed once, after all the rows have been saved
     */
    protected static function finalize(): void {}

    /**
     * Progress of the import (0-100), null if it has never been started or if it cannot be continued
     */
    public static function progress(): ?int
    {
        $record = DB::table(self::TABLE)->where('name', static::NAME)->first();
        if ($record === null) {
            return null;
        }

        $progress = (int) $record->progress;
        $files = static::files(json_decode($record->state, true)['source']);

        return $progress === 100 || array_all($files, fn (string $file): bool => is_file($file)) ? $progress : null;
    }

    /**
     * Check if the import has been started but not completed
     */
    public static function isInterrupted(): bool
    {
        $progress = static::progress();

        return $progress !== null && $progress < 100;
    }

    /**
     * Start the import from the beginning
     *
     * @param  array<string, mixed>  $source
     */
    protected static function begin(array $source = []): void
    {
        Log::info('Import started: '.static::NAME);
        self::saveState(self::initialState($source), 0);
    }

    /**
     * Import the next rows and return the progress (0-100)
     */
    public static function step(): int
    {
        // Read before opening the transaction, which then starts with a write: otherwise SQLite
        // could refuse to upgrade the lock while the queue worker is writing
        $record = DB::table(self::TABLE)->where('name', static::NAME)->first()
            ?? throw new RuntimeException('Import not started: '.static::NAME);
        if ((int) $record->progress === 100) {
            return 100;
        }

        $state = json_decode($record->state, true);
        $files = static::files($state['source']);

        // The files changed since the import was interrupted (e.g. app updated): start again
        if ($state['size'] !== self::totalSize($files)) {
            $state = self::initialState($state['source']);
        }

        return DB::transaction(function () use ($state, $files): int {
            if ($state['file'] === count($files)) {
                static::finalize();
                $progress = 100;
                Log::info('Import completed: '.static::NAME);
            } else {
                $state = self::importRows($state, $files);
                $progress = self::calculateProgress($state, $files);
            }

            self::saveState($state, $progress);

            return $progress;
        });
    }

    /**
     * Import chunks of the current file until the step duration is reached or the file ends
     *
     * @param  array<string, mixed>  $state
     * @param  array<int, string>  $files
     * @return array<string, mixed>
     */
    private static function importRows(array $state, array $files): array
    {
        $deadline = microtime(true) + self::STEP_DURATION;
        $file = fopen($files[$state['file']], 'r');
        $header = self::readRow($file);
        if ($state['offset'] > 0) {
            fseek($file, $state['offset']);
        }

        do {
            $rows = [];
            while (count($rows) < static::CHUNK_SIZE && ($row = self::readRow($file)) !== false) {
                $rows[] = array_combine($header, $row);
            }

            if ($rows !== []) {
                static::saveRows($rows);
            }

            $file_ended = count($rows) < static::CHUNK_SIZE;
        } while (! $file_ended && microtime(true) < $deadline);

        $state['offset'] = $file_ended ? 0 : ftell($file);
        $state['file'] += $file_ended ? 1 : 0;
        fclose($file);

        return $state;
    }

    /**
     * @param  resource  $file
     * @return array<int, string>|false
     */
    private static function readRow($file): array|false
    {
        return fgetcsv($file, 0, ',', '"', '\\');
    }

    /**
     * @param  array<string, mixed>  $source
     * @return array<string, mixed>
     */
    private static function initialState(array $source): array
    {
        return [
            'source' => $source,
            'size' => self::totalSize(static::files($source)),
            'file' => 0,
            'offset' => 0,
        ];
    }

    /**
     * Progress by bytes read. Never 100: that means that also finalize() has been executed.
     *
     * @param  array<string, mixed>  $state
     * @param  array<int, string>  $files
     */
    private static function calculateProgress(array $state, array $files): int
    {
        $done = self::totalSize(array_slice($files, 0, $state['file'])) + $state['offset'];

        return (int) floor($done / $state['size'] * 99);
    }

    /**
     * @param  array<int, string>  $files
     */
    private static function totalSize(array $files): int
    {
        return (int) array_sum(array_map(filesize(...), $files));
    }

    /**
     * @param  array<string, mixed>  $state
     */
    private static function saveState(array $state, int $progress): void
    {
        DB::table(self::TABLE)->updateOrInsert(
            ['name' => static::NAME],
            ['state' => json_encode($state), 'progress' => $progress]
        );
    }
}
