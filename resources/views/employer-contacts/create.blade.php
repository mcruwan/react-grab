@extends('layouts.app')

@section('title', 'Add Employer Contact')

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-4">
    <!-- Header -->
    <div class="mb-6">
        <nav class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-2">
            <a href="{{ route('employer-contacts.index') }}" class="hover:text-gray-700 dark:hover:text-gray-200">Employer Contacts</a>
            <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-900 dark:text-white">Add Contact</span>
        </nav>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Add New Employer Contact</h1>
        @if($employer)
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Adding contact for {{ $employer->name }}</p>
        @endif
    </div>

    <!-- Form -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
        <form action="{{ route('employer-contacts.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            @include('employer-contacts.partials.form-fields', ['contact' => null, 'employer' => $employer, 'employers' => $employers])

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ $employer ? route('employers.show', $employer) : route('employer-contacts.index') }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                    Cancel
                </a>
                <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors">
                    Create Contact
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
