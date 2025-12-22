@extends('layouts.app')

@section('title', $plan->name . ' - Countries')

@section('content')
@php
    $isAcademic = $qsSurvey->type === 'academic';
    $accentColor = 'purple';
@endphp

<div class="flex h-full overflow-hidden min-h-0">
    {{-- Sidebar Navigation --}}
    @include('qs-surveys.partials.navigation')

    {{-- Main Content --}}
    <div class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
        <div class="p-6 space-y-6">
            {{-- Header --}}
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Countries & Regions</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage target countries and set quotas for {{ $plan->name }}</p>
                </div>
            </div>

            {{-- Add Country Form --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden" x-data="{ showForm: false }">
                <div class="p-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Add Country</h2>
                    <button @click="showForm = !showForm" class="text-sm text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300">
                        <span x-show="!showForm">+ Add Country</span>
                        <span x-show="showForm">Cancel</span>
                    </button>
                </div>
                
                <form x-show="showForm" x-collapse action="{{ route('qs-surveys.plan.countries.add', $qsSurvey) }}" method="POST" class="p-4 pt-0 border-t border-gray-200 dark:border-gray-700">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="country_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Country</label>
                            <select name="country_code" id="country_code" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                                <option value="">Select country...</option>
                                @foreach($allCountries as $country)
                                    @if(!in_array($country->code, $planCountryCodes))
                                        <option value="{{ $country->code }}">{{ $country->name }} ({{ $country->code }})</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="target_quota" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Target Quota</label>
                            <input type="number" name="target_quota" id="target_quota" value="0" min="0" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors">
                                Add Country
                            </button>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Notes (optional)</label>
                        <input type="text" name="notes" id="notes" placeholder="Why targeting this country..." class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm placeholder-gray-400 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>
                </form>
            </div>

            {{-- Countries by Region --}}
            @if($plan->regions->count() > 0)
                <div class="space-y-6">
                    @foreach($plan->regions->sortBy(fn($r) => $regionsConfig[$r->region_slug]['sort_order'] ?? 999) as $region)
                        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                            {{-- Region Header --}}
                            <div class="p-4 bg-gray-50 dark:bg-gray-900/30 border-b border-gray-200 dark:border-gray-700">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $region->region_name }}</h3>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $region->countries->count() }} countries</span>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        @if($region->hasQuotaMismatch())
                                            <span class="flex items-center text-xs text-amber-600 dark:text-amber-400">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                </svg>
                                                Country quotas ({{ $region->total_country_quota }}) exceed region target
                                            </span>
                                        @endif
                                        <form action="{{ route('qs-surveys.plan.regions.update', [$qsSurvey, $region]) }}" method="POST" class="flex items-center gap-2" x-data="{ editing: false }">
                                            @csrf
                                            @method('PATCH')
                                            <span class="text-sm text-gray-500 dark:text-gray-400">Region Target:</span>
                                            <input type="number" name="target_quota" value="{{ $region->target_quota }}" min="0" @focus="editing = true" @blur="if(editing) $el.form.submit()" class="w-20 px-2 py-1 text-sm text-right rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- Countries Table --}}
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-50 dark:bg-gray-900/20">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Country</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Target Quota</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Universities</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Notes</th>
                                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        @foreach($region->countries as $country)
                                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/20">
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-medium text-gray-900 dark:text-white">{{ $country->country_name }}</span>
                                                        <span class="text-xs text-gray-500 dark:text-gray-400">({{ $country->country_code }})</span>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <form action="{{ route('qs-surveys.plan.countries.update', [$qsSurvey, $country]) }}" method="POST" x-data="{ editing: false }">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="number" name="target_quota" value="{{ $country->target_quota }}" min="0" @focus="editing = true" @blur="if(editing) $el.form.submit()" class="w-20 px-2 py-1 text-sm rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                                    </form>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ $country->university_count }}</span>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <form action="{{ route('qs-surveys.plan.countries.update', [$qsSurvey, $country]) }}" method="POST" x-data="{ editing: false }">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="target_quota" value="{{ $country->target_quota }}">
                                                        <input type="text" name="notes" value="{{ $country->notes }}" placeholder="Add notes..." @focus="editing = true" @blur="if(editing) $el.form.submit()" class="w-full px-2 py-1 text-sm rounded border border-transparent hover:border-gray-300 dark:hover:border-gray-600 bg-transparent focus:bg-white dark:focus:bg-gray-700 text-gray-600 dark:text-gray-400 focus:text-gray-900 dark:focus:text-white placeholder-gray-400 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                                    </form>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap text-right">
                                                    <div class="flex items-center justify-end gap-2">
                                                        <a href="{{ route('qs-surveys.plan.universities', [$qsSurvey, 'country_id' => $country->id]) }}" class="text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 text-sm">
                                                            View Universities
                                                        </a>
                                                        <form action="{{ route('qs-surveys.plan.countries.remove', [$qsSurvey, $country]) }}" method="POST" onsubmit="return confirm('Remove this country from the plan?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 text-sm">
                                                                Remove
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                {{-- Empty State --}}
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                    <div class="text-center py-12 px-6">
                        <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No Countries Added</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Start by adding countries to your targeting plan using the form above.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
