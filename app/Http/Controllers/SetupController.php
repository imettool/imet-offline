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

use App\Helpers\ImetEnv;
use App\Helpers\ProtectedAreasImport;
use App\Helpers\SpeciesImport;
use App\Models\User;
use Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use ModularForms\Helpers\File\File;
use ModularForms\Models\Module;
use ModularForms\Models\Traits\Payload;
use Throwable;

class SetupController extends Controller
{
    const array TIMELINE = [
        'info',
        'user',
        'species',
        'wdpas',
        'done',
    ];

    /**
     * Display the setup page if the application is in its first boot.
     * Redirect to home page if the application is not in its first boot.
     */
    public function index(): Redirector|RedirectResponse
    {
        // If an import was interrupted (e.g. app closed), go back to its page, which continues it
        if (SpeciesImport::isInterrupted()) {
            return to_route('setup.species');
        }

        if (ProtectedAreasImport::isInterrupted()) {
            return to_route('setup.wdpas');
        }

        // If first boot, redirect to the setup page
        if (ImetEnv::isFirstBoot()) {
            return to_route('setup.info');
        }

        // If not first boot, redirect to the home page
        return to_route('home');
    }

    /**
     * Display the setup info page.
     */
    public function info(): View
    {
        return view('offline.setup.info', [
            'current_step' => 'info',
            'timeline' => self::TIMELINE,
        ]);
    }

    /**
     * Display the setup user page.
     */
    public function user(): View
    {
        return view('offline.setup.user', [
            'current_step' => 'user',
            'timeline' => self::TIMELINE,
            'user' => [
                'records' => Auth::user()
                    ->toArray(),
                'module_key' => 'offline_user',
                'save_url' => route('setup.user.save'),
            ],
        ]);
    }

    /**
     * Save the user profile information.
     *
     * @return array<string, int|string|array<string, array<string>>>
     */
    public function user_save(Request $request): array
    {
        $records = Payload::decode($request->input('records_json'));

        // Validate the records
        $messages = (new User)->validate($records);
        if ($messages !== null) {
            return [
                'status' => 'validation_error',
                'errors' => $messages,
            ];
        }

        // Save the user profile
        $user = new User()->update_offline($records);

        return [
            'id' => 0,
            'status' => 'success',
            'records' => $user->toArray(),
            'redirect_to' => route('setup.species'),
        ];
    }

    /**
     * Display the setup species page.
     */
    public function species(): View
    {
        return view('offline.setup.species', [
            'current_step' => 'species',
            'timeline' => self::TIMELINE,
            'vueData' => [
                'save_url' => route('setup.species.save'),
                'progress' => SpeciesImport::progress(),
            ],
        ]);
    }

    /**
     * Execute a step of the species import
     */
    public function species_save(Request $request): JsonResponse
    {
        if ($request->boolean('start')) {
            SpeciesImport::start();
        }

        return new JsonResponse([
            'progress' => SpeciesImport::step(),
        ]);
    }

    /**
     * Display the setup protected areas page.
     */
    public function wdpas(): View
    {
        return view('offline.setup.wdpas', [
            'current_step' => 'wdpas',
            'timeline' => self::TIMELINE,
            'vueData' => [
                'records' => [
                    'dataset_upload' => Module::$upload_object,
                ],
                'save_url' => route('setup.wdpas.save'),
                'interrupted' => ProtectedAreasImport::isInterrupted(),
            ],
        ]);
    }

    /**
     * Execute a step of the protected areas' import
     *
     * @throws Throwable
     */
    public function wdpas_save(Request $request): JsonResponse
    {
        if ($request->boolean('start')) {
            $records = Payload::decode($request->input('records'));
            ProtectedAreasImport::start(Storage::disk(File::TEMP_STORAGE)->path($records['dataset_upload']['temp_filename']));
        }

        return new JsonResponse([
            'progress' => ProtectedAreasImport::step(),
        ]);
    }

    /**
     * Display the setup done page.
     */
    public function done(): View
    {
        return view('offline.setup.done', [
            'current_step' => 'done',
            'timeline' => self::TIMELINE,
        ]);
    }
}
