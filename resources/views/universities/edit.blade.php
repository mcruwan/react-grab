@extends('layouts.app')

@section('title', 'Edit ' . $university->name)

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Edit University</h1>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Update {{ $university->name }}'s information</p>
        </div>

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
@endsection

