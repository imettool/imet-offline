<?php
/** @var Array $vueData */
/** @var Array $user */

use App\Helpers\ProtectedAreasImport;
use ModularForms\Helpers\DOM;
use ModularForms\Helpers\Template;
use ModularForms\Models\Module;

?>

@extends('layouts.base')

@section('content')

    <h1 class="mb-8">@lang('settings.page_title')</h1>

    <!-- User settings -->
    @include('offline.settings.modules.user', ['user' => $user])

    <!-- WDPA settings -->
    @include('offline.settings.modules.wdpas', ['vueData' => [
        'records' => [
            'dataset_upload' => Module::$upload_object
        ],
        'save_url' => route('setup.wdpas.save'),
        // Once completed, a new dataset can be uploaded
        'progress' => ProtectedAreasImport::isInterrupted() ? ProtectedAreasImport::progress() : null
    ]])

@endsection
