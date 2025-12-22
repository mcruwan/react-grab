@extends('layouts.app')

@section('title', 'Confirm Delete - ' . $employer->name)

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-4 max-w-2xl mx-auto">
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
            <span class="text-gray-900 dark:text-white">Confirm Delete</span>
        </nav>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-3">
            <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            Confirm Deletion
        </h1>
    </div>

    <!-- Warning Card -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
        <!-- Red Warning Banner -->
        <div class="bg-red-600 dark:bg-red-700 px-6 py-4">
            <p class="text-white font-semibold text-lg">
                ⚠️ This action cannot be undone!
            </p>
        </div>

        <div class="p-6 space-y-6">
            <!-- Impact Preview -->
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                <p class="text-sm text-red-800 dark:text-red-200 font-semibold mb-3">
                    This will permanently delete:
                </p>
                <ul class="space-y-2 text-sm text-red-700 dark:text-red-300">
                    <li class="flex items-start gap-2">
                        <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <div>
                            <strong class="font-bold">Employer:</strong> {{ $employer->name }}
                        </div>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <div>
                            <strong class="font-bold">{{ $employer->contacts()->count() }} Contact(s)</strong> associated with this employer
                        </div>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                        <div>
                            All related <strong class="font-bold">participation records</strong>
                        </div>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <div>
                            All related <strong class="font-bold">email records</strong>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Confirmation Form -->
            <form action="{{ route('employers.destroy', $employer) }}" method="POST" class="space-y-4">
                @csrf
                @method('DELETE')

                <div>
                    <label for="confirm_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        To confirm, type the employer name exactly as shown:
                    </label>
                    <div class="mb-2 p-3 bg-gray-100 dark:bg-gray-700 rounded border border-gray-300 dark:border-gray-600">
                        <code class="text-lg font-bold text-gray-900 dark:text-white">{{ $employer->name }}</code>
                    </div>
                    <input type="text" 
                           name="confirm_name" 
                           id="confirm_name"
                           required
                           placeholder="Type employer name here"
                           class="w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-red-500 text-lg"
                           autocomplete="off"
                           autofocus>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        ⓘ This is case-sensitive and must match exactly.
                    </p>
                </div>

                @if($errors->has('confirm_name'))
                    <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
                        <p class="text-sm text-yellow-800 dark:text-yellow-200">
                            ❌ {{ $errors->first('confirm_name') }}
                        </p>
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('employers.edit', $employer) }}"
                       class="px-6 py-3 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 rounded-lg transition-colors">
                        ← Cancel
                    </a>
                    <button type="submit"
                            class="px-6 py-3 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors inline-flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Delete Permanently
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
