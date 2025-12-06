@extends('layouts.app')

@section('title', 'Edit ' . $university->name . ' - Rankings')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('universities.partials.edit-navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-5xl">
                <!-- Page Header -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Rankings</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage ranking data from various providers (QS, THE, ARWU, etc.)</p>
                </div>

                <!-- Rankings Content -->
                @include('universities.rankings-tab', ['university' => $university])
            </div>
        </div>
    </div>
</div>
@endsection

