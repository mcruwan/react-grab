@extends('layouts.app')

@section('title', 'Edit ' . $academic->full_name)

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Edit Academic</h1>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Update {{ $academic->full_name }}'s profile information</p>
        </div>

        <!-- Form -->
        <form action="{{ route('academics.update', $academic) }}" method="POST" enctype="multipart/form-data" 
            x-data="{ 
                emails: {{ json_encode($academic->emails->map(fn($e) => ['id' => $e->id, 'email' => $e->email, 'status' => $e->status])->values()) }},
                addEmail() {
                    this.emails.push({ email: '', status: 'active' });
                },
                removeEmail(index) {
                    this.emails.splice(index, 1);
                }
            }">
            @csrf
            @method('PUT')

            @include('academics.form-fields', ['academic' => $academic])

            <!-- Form Actions -->
            <div class="flex gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                <button type="submit" class="bg-blue-600 dark:bg-blue-500 hover:bg-blue-700 dark:hover:bg-blue-600 text-white px-6 py-3 rounded-lg text-sm font-medium transition-colors shadow-sm">
                    Update Academic
                </button>
                <a href="{{ route('academics.show', $academic) }}" class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 px-6 py-3 rounded-lg text-sm font-medium transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

