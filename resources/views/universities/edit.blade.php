@extends('layouts.app')

@section('title', 'Edit ' . $university->name)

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
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Information</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Update basic information, statistics, and additional details</p>
                </div>

                <!-- General Information Content -->
                <form action="{{ route('universities.update', $university) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('universities.form-fields', ['university' => $university])

                    <div class="flex gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white px-6 py-3 rounded-lg text-sm font-medium transition-colors shadow-sm">
                            Update University
                        </button>
                        <a href="{{ route('universities.show', $university) }}" class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 px-6 py-3 rounded-lg text-sm font-medium transition-colors">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

