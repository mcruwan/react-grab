@extends('layouts.app')

@section('title', 'Confirm Delete ' . $contact->full_name)

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-4 max-w-2xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <nav class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-2">
            <a href="{{ route('employer-contacts.index') }}" class="hover:text-gray-700 dark:hover:text-gray-200">Employer Contacts</a>
            <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <a href="{{ route('employer-contacts.show', $contact) }}" class="hover:text-gray-700 dark:hover:text-gray-200">{{ $contact->full_name }}</a>
            <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-900 dark:text-white">Confirm Delete</span>
        </nav>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Confirm Deletion</h1>
    </div>

    <!-- Confirmation Card -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
        <div class="p-6">
            <!-- Warning -->
            <div class="flex items-start mb-6">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-red-800 dark:text-red-200">
                        This action cannot be undone!
                    </h3>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        This will permanently delete this employer contact and all associated data.
                    </p>
                </div>
            </div>

            <!-- Contact Details -->
            <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-4 mb-6">
                <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Contact to be deleted:</h4>
                <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $contact->full_name }}</p>
                @if($contact->email)
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $contact->email }}</p>
                @endif
                @if($contact->employer)
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                        Company: {{ $contact->employer->name }}
                    </p>
                @endif
            </div>

            <!-- Confirmation Form -->
            <form action="{{ route('employer-contacts.destroy', $contact) }}" method="POST">
                @csrf
                @method('DELETE')

                <div class="mb-6">
                    <label for="confirm_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        To confirm deletion, type the contact's full name: <strong>{{ $contact->full_name }}</strong>
                    </label>
                    <input type="text" 
                           name="confirm_name" 
                           id="confirm_name"
                           required
                           autocomplete="off"
                           placeholder="Type the contact's full name..."
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('confirm_name') border-red-500 @enderror">
                    @error('confirm_name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('employer-contacts.edit', $contact) }}"
                       class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors">
                        Permanently Delete Contact
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
