@extends('layouts.app')

@section('title', 'Edit ' . $employer->name)

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-4">
    <!-- Header -->
    <div class="mb-6">
        <nav class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-2">
            <a href="{{ route('employers.index') }}" class="hover:text-gray-700 dark:hover:text-gray-200">Employers</a>
            <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <a href="{{ route('employers.show', $employer) }}" class="hover:text-gray-700 dark:hover:text-gray-200">{{ $employer->name }}</a>
            <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-900 dark:text-white">Edit</span>
        </nav>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit {{ $employer->name }}</h1>
    </div>

    <!-- Form -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
        <form action="{{ route('employers.update', $employer) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            @include('employers.partials.form-fields')

            <!-- Actions -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                <form action="{{ route('employers.destroy', $employer) }}" method="POST" 
                      onsubmit="return confirm('Are you sure you want to delete this employer? This will also delete all associated contacts.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 transition-colors">
                        Delete Employer
                    </button>
                </form>

                <div class="flex items-center gap-3">
                    <a href="{{ route('employers.show', $employer) }}"
                       class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors">
                        Update Employer
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
