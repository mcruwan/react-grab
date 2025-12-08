@extends('layouts.app')

@section('title', 'Edit QS Survey')

@section('content')
<div class="flex h-full overflow-hidden min-h-0">
    <!-- Left Sidebar Navigation -->
    @include('qs-surveys.partials.navigation')

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-8">
            <div class="max-w-2xl">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Edit QS Survey</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Update survey campaign details</p>
        </div>

        <!-- Form -->
        <form action="{{ route('qs-surveys.update', $qsSurvey) }}" method="POST" class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Survey Name *</label>
                    <input type="text" name="name" value="{{ old('name', $qsSurvey->name) }}" required
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Type *</label>
                        <select name="type" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="academic" {{ old('type', $qsSurvey->type) === 'academic' ? 'selected' : '' }}>Academic</option>
                            <option value="employer" {{ old('type', $qsSurvey->type) === 'employer' ? 'selected' : '' }}>Employer</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Year *</label>
                        <input type="number" name="year" value="{{ old('year', $qsSurvey->year) }}" required min="2020" max="2100"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Start Date</label>
                        <input type="date" name="start_date" value="{{ old('start_date', $qsSurvey->start_date?->format('Y-m-d')) }}"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">End Date</label>
                        <input type="date" name="end_date" value="{{ old('end_date', $qsSurvey->end_date?->format('Y-m-d')) }}"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status *</label>
                    <select name="status" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                        <option value="draft" {{ old('status', $qsSurvey->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="active" {{ old('status', $qsSurvey->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="closed" {{ old('status', $qsSurvey->status) === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">{{ old('description', $qsSurvey->description) }}</textarea>
                </div>
            </div>

            <div class="mt-6 flex gap-3 justify-end">
                <a href="{{ route('qs-surveys.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Update Survey
                </button>
            </div>
        </form>

        <!-- Delete Survey Form - Only for User ID 1 -->
        @if(auth()->user()->id === 1)
        <div class="mt-4">
            <button type="button" onclick="showDeleteModal()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                Delete Survey
            </button>
        </div>

        <!-- Delete Confirmation Modal -->
        <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
            <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
                <h3 class="text-xl font-bold text-red-600 dark:text-red-400 mb-4">⚠️ Delete Survey</h3>
                
                <div class="mb-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded">
                    <p class="text-sm text-red-800 dark:text-red-200 font-semibold mb-2">WARNING: This action cannot be undone!</p>
                    <p class="text-sm text-red-700 dark:text-red-300">You are about to permanently delete:</p>
                    <p class="text-sm font-bold text-red-900 dark:text-red-100 mt-1">{{ $qsSurvey->name }}</p>
                </div>

                <form id="deleteForm" action="{{ route('qs-surveys.destroy', $qsSurvey) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    
                    @if(session('error'))
                    <div class="mb-4 p-3 bg-red-100 dark:bg-red-900/30 border border-red-300 dark:border-red-700 rounded text-sm text-red-800 dark:text-red-200">
                        {{ session('error') }}
                    </div>
                    @endif

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Type "DELETE" to confirm:
                        </label>
                        <input type="text" id="confirmText" 
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-red-500 dark:focus:ring-red-400 focus:border-red-500 dark:focus:border-red-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                            placeholder="Type DELETE">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Enter your password to confirm:
                        </label>
                        <input type="password" name="password" id="confirmPassword" required
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-red-500 dark:focus:ring-red-400 focus:border-red-500 dark:focus:border-red-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                            placeholder="Your password">
                    </div>

                    <div class="flex gap-3 justify-end">
                        <button type="button" onclick="hideDeleteModal()" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                            Cancel
                        </button>
                        <button type="button" onclick="confirmDelete()" id="deleteButton" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                            Delete Survey
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function showDeleteModal() {
                document.getElementById('deleteModal').classList.remove('hidden');
                document.getElementById('confirmText').value = '';
                document.getElementById('confirmPassword').value = '';
            }

            function hideDeleteModal() {
                document.getElementById('deleteModal').classList.add('hidden');
            }

            function confirmDelete() {
                const confirmText = document.getElementById('confirmText').value;
                const password = document.getElementById('confirmPassword').value;

                if (confirmText !== 'DELETE') {
                    alert('Please type "DELETE" exactly to confirm.');
                    return;
                }

                if (!password) {
                    alert('Please enter your password to confirm deletion.');
                    return;
                }

                // Final confirmation
                if (confirm('FINAL CONFIRMATION: Are you absolutely sure you want to delete this survey? This cannot be undone!')) {
                    document.getElementById('deleteForm').submit();
                }
            }

            // Close modal on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    hideDeleteModal();
                }
            });

            // Auto-show modal if there's an error (password incorrect)
            @if(session('error'))
            document.addEventListener('DOMContentLoaded', function() {
                showDeleteModal();
            });
            @endif
        </script>
        @endif
            </div>
        </div>
    </div>
</div>
@endsection

