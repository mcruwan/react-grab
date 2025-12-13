@extends('layouts.app')

@section('title', 'Find Duplicate Universities')

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-4" x-data="duplicatesManager()">
<script>
function duplicatesManager() {
    return {
        threshold: 80,
        loading: false,
        exactGroups: [],
        groups: [],
        selectedPrimary: {},
        selectedDuplicates: {},
        showConflictModal: false,
        conflicts: [],
        conflictChoices: {},
        currentGroupIndex: null,
        currentGroupType: null, // 'exact' or 'similar'
        merging: false,
        bulkMerging: false,
        bulkProgress: { current: 0, total: 0, message: '' },
        showBulkProgress: false,
        
        init() {
            // Initialize
        },
        
        // Get count of groups ready to merge
        getReadyGroupsCount() {
            let count = 0;
            
            // Count exact groups
            for (let i = 0; i < this.exactGroups.length; i++) {
                if (this.canMergeGroup(i)) count++;
            }
            
            // Count similar groups
            for (let i = 0; i < this.groups.length; i++) {
                if (this.canMergeGroup(i)) count++;
            }
            
            return count;
        },
        
        // Get all groups ready to merge with their types
        getReadyGroups() {
            const ready = [];
            
            // Add exact groups
            this.exactGroups.forEach((group, index) => {
                if (this.canMergeGroup(index)) {
                    ready.push({ index, type: 'exact', group });
                }
            });
            
            // Add similar groups
            this.groups.forEach((group, index) => {
                if (this.canMergeGroup(index)) {
                    ready.push({ index, type: 'similar', group });
                }
            });
            
            return ready;
        },
        
        async findDuplicates() {
            this.loading = true;
            this.exactGroups = [];
            this.groups = [];
            this.selectedPrimary = {};
            this.selectedDuplicates = {};
            
            try {
                const response = await fetch('{{ route('universities.duplicates.find') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        threshold: this.threshold
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.exactGroups = data.exact_groups || [];
                    this.groups = data.groups || [];
                    
                    if (this.exactGroups.length === 0 && this.groups.length === 0) {
                        alert('No duplicate universities found with the current threshold.');
                    }
                } else {
                    alert('Error finding duplicates: ' + (data.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to find duplicates. Please try again.');
            } finally {
                this.loading = false;
            }
        },
        
        selectPrimary(groupIndex, uniId, groupType = 'similar') {
            this.selectedPrimary[groupIndex] = uniId;
            
            // Auto-select all other universities in the group as duplicates to merge
            const group = groupType === 'exact' ? this.exactGroups[groupIndex] : this.groups[groupIndex];
            if (group) {
                this.selectedDuplicates[groupIndex] = group
                    .filter(uni => uni.id !== uniId)
                    .map(uni => uni.id);
            }
        },
        
        toggleDuplicate(groupIndex, uniId) {
            if (!this.selectedDuplicates[groupIndex]) {
                this.selectedDuplicates[groupIndex] = [];
            }
            
            if (this.selectedDuplicates[groupIndex].includes(uniId)) {
                this.selectedDuplicates[groupIndex] = this.selectedDuplicates[groupIndex].filter(id => id !== uniId);
            } else {
                // Can't select primary as duplicate
                if (this.selectedPrimary[groupIndex] !== uniId) {
                    this.selectedDuplicates[groupIndex].push(uniId);
                }
            }
        },
        
        isDuplicateChecked(groupIndex, uniId) {
            return this.selectedDuplicates[groupIndex] && this.selectedDuplicates[groupIndex].includes(uniId);
        },
        
        canMergeGroup(groupIndex) {
            return this.selectedPrimary[groupIndex] && 
                   this.selectedDuplicates[groupIndex] && 
                   this.selectedDuplicates[groupIndex].length > 0;
        },
        
        async prepareToMerge(groupIndex, groupType = 'similar') {
            const primaryId = this.selectedPrimary[groupIndex];
            const duplicateIds = this.selectedDuplicates[groupIndex];
            
            if (!primaryId || !duplicateIds || duplicateIds.length === 0) {
                alert('Please select a primary university and at least one duplicate.');
                return;
            }
            
            // Find the universities from the correct group type
            const group = groupType === 'exact' ? this.exactGroups[groupIndex] : this.groups[groupIndex];
            const primary = group.find(u => u.id === primaryId);
            const duplicates = group.filter(u => duplicateIds.includes(u.id));
            
            this.currentGroupType = groupType;
            
            // Check for ranking conflicts
            this.conflicts = [];
            this.conflictChoices = {};
            
            duplicates.forEach(dup => {
                dup.rankings.forEach(dupRanking => {
                    const primaryRanking = primary.rankings.find(r => 
                        r.provider === dupRanking.provider && 
                        r.year === dupRanking.year
                    );
                    
                    if (primaryRanking) {
                        // Check if values are different
                        if (primaryRanking.world_ranking !== dupRanking.world_ranking ||
                            primaryRanking.overall_score !== dupRanking.overall_score) {
                            this.conflicts.push({
                                duplicateId: dup.id,
                                duplicateName: dup.name,
                                rankingId: dupRanking.id,
                                provider: dupRanking.provider_name,
                                year: dupRanking.year,
                                primary: primaryRanking,
                                duplicate: dupRanking
                            });
                            
                            // Default to skip
                            const conflictKey = `${dup.id}_${dupRanking.id}`;
                            this.conflictChoices[conflictKey] = 'skip';
                        }
                    }
                });
            });
            
            this.currentGroupIndex = groupIndex;
            
            if (this.conflicts.length > 0) {
                // Show conflict modal
                this.showConflictModal = true;
            } else {
                // No conflicts, proceed with merge
                await this.executeMerge();
            }
        },
        
        async executeMerge() {
            if (this.currentGroupIndex === null) return;
            
            const primaryId = this.selectedPrimary[this.currentGroupIndex];
            const duplicateIds = this.selectedDuplicates[this.currentGroupIndex];
            
            this.merging = true;
            
            try {
                const response = await fetch('{{ route('universities.merge') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        primary_id: primaryId,
                        duplicate_ids: duplicateIds,
                        ranking_conflicts: this.conflictChoices
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert(`Success! ${data.stats.duplicates_removed} universities merged.\n` +
                          `Academics transferred: ${data.stats.academics_transferred}\n` +
                          `Rankings transferred: ${data.stats.rankings_transferred}\n` +
                          `Rankings skipped: ${data.stats.rankings_skipped}`);
                    
                    // Remove the merged group from display
                    if (this.currentGroupType === 'exact') {
                        this.exactGroups.splice(this.currentGroupIndex, 1);
                    } else {
                        this.groups.splice(this.currentGroupIndex, 1);
                    }
                    delete this.selectedPrimary[this.currentGroupIndex];
                    delete this.selectedDuplicates[this.currentGroupIndex];
                    
                    this.showConflictModal = false;
                    this.currentGroupIndex = null;
                    this.currentGroupType = null;
                    this.conflicts = [];
                } else {
                    alert('Merge failed: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to merge universities. Please try again.');
            } finally {
                this.merging = false;
            }
        },
        
        closeConflictModal() {
            this.showConflictModal = false;
            this.currentGroupIndex = null;
            this.currentGroupType = null;
            this.conflicts = [];
            this.conflictChoices = {};
        },
        
        getRankingBadges(rankings) {
            return rankings.map(r => `${r.provider_name} ${r.year}`).join(', ') || 'No rankings';
        },
        
        // Bulk merge all ready groups
        async bulkMerge() {
            const readyGroups = this.getReadyGroups();
            
            if (readyGroups.length === 0) {
                alert('No groups are ready to merge.');
                return;
            }
            
            if (!confirm(`Are you sure you want to merge ${readyGroups.length} group(s)?\n\nThis will process all selected merges in sequence.`)) {
                return;
            }
            
            this.bulkMerging = true;
            this.showBulkProgress = true;
            this.bulkProgress = { current: 0, total: readyGroups.length, message: 'Starting bulk merge...' };
            
            const results = {
                successful: 0,
                failed: 0,
                totalAcademics: 0,
                totalRankings: 0,
                errors: []
            };
            
            // Process each group sequentially (safer than parallel)
            for (let i = 0; i < readyGroups.length; i++) {
                const { index, type, group } = readyGroups[i];
                
                this.bulkProgress.current = i + 1;
                this.bulkProgress.message = `Merging group ${i + 1} of ${readyGroups.length}...`;
                
                try {
                    const primaryId = this.selectedPrimary[index];
                    const duplicateIds = this.selectedDuplicates[index];
                    
                    // For bulk merge, we'll skip conflict resolution and always keep primary's rankings
                    const response = await fetch('{{ route('universities.merge') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            primary_id: primaryId,
                            duplicate_ids: duplicateIds,
                            ranking_conflicts: {} // Skip conflicts - use primary's rankings
                        })
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        results.successful++;
                        results.totalAcademics += data.stats.academics_transferred;
                        results.totalRankings += data.stats.rankings_transferred;
                    } else {
                        results.failed++;
                        results.errors.push(`Group ${i + 1}: ${data.message}`);
                    }
                    
                    // Small delay to prevent overwhelming the server
                    await new Promise(resolve => setTimeout(resolve, 300));
                    
                } catch (error) {
                    console.error('Bulk merge error:', error);
                    results.failed++;
                    results.errors.push(`Group ${i + 1}: ${error.message}`);
                }
            }
            
            this.bulkMerging = false;
            this.showBulkProgress = false;
            
            // Show results
            let message = `Bulk Merge Complete!\n\n`;
            message += `✓ Successfully merged: ${results.successful} group(s)\n`;
            if (results.failed > 0) {
                message += `✗ Failed: ${results.failed} group(s)\n`;
            }
            message += `\nTotal academics transferred: ${results.totalAcademics}\n`;
            message += `Total rankings transferred: ${results.totalRankings}`;
            
            if (results.errors.length > 0) {
                message += `\n\nErrors:\n${results.errors.join('\n')}`;
            }
            
            alert(message);
            
            // Reload to refresh the list
            if (results.successful > 0) {
                await this.findDuplicates();
            }
        }
    }
}
</script>

    <!-- Header -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm mb-6 p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Find Duplicate Universities</h1>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Detect and merge universities with similar names</p>
            </div>
            <a href="{{ route('universities.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </a>
        </div>
        
        <!-- Controls -->
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-2">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Similarity Threshold:</label>
                <select x-model="threshold" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400 outline-none bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="70">70% (More results)</option>
                    <option value="75">75%</option>
                    <option value="80" selected>80% (Recommended)</option>
                    <option value="85">85%</option>
                    <option value="90">90% (Strict)</option>
                </select>
            </div>
            
            <button @click="findDuplicates()" :disabled="loading" 
                    class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm disabled:opacity-50 disabled:cursor-not-allowed inline-flex items-center">
                <svg x-show="!loading" class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <svg x-show="loading" class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span x-text="loading ? 'Searching...' : 'Find Duplicates'"></span>
            </button>
        </div>
    </div>

    <!-- Loading State -->
    <div x-show="loading" class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-12 text-center">
        <svg class="animate-spin h-12 w-12 mx-auto text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <p class="mt-4 text-gray-600 dark:text-gray-400">Scanning for duplicates...</p>
    </div>

    <!-- Results -->
    <div x-show="!loading && (exactGroups.length > 0 || groups.length > 0)">
        <!-- Summary - Simple version at top -->
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-sm font-medium text-blue-800 dark:text-blue-300">
                    Found <span x-text="exactGroups.length + groups.length"></span> group(s) of duplicates
                    <template x-if="exactGroups.length > 0">
                        <span> - <span class="font-bold" x-text="exactGroups.length"></span> exact match(es)</span>
                    </template>
                </span>
            </div>
        </div>

        <!-- 100% Exact Duplicates Section -->
        <template x-if="exactGroups.length > 0">
            <div class="mb-8">
                <div class="flex items-center gap-2 mb-4">
                    <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <h2 class="text-xl font-bold text-red-700 dark:text-red-400">
                        100% Exact Name Matches (<span x-text="exactGroups.length"></span>)
                    </h2>
                </div>
                
                <template x-for="(group, groupIndex) in exactGroups" :key="'exact-' + groupIndex">
                    <div class="bg-white dark:bg-gray-800 rounded-lg border-2 border-red-500 dark:border-red-600 shadow-lg mb-6 overflow-hidden">
                        <!-- Group Header -->
                        <div class="bg-red-50 dark:bg-red-900/20 px-6 py-4 border-b-2 border-red-200 dark:border-red-700">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-600 text-white">
                                    100% EXACT
                                </span>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                    Group <span x-text="groupIndex + 1"></span>: 
                                    <span x-text="group.length"></span> exact duplicates
                                </h3>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                ⚠️ These universities have identical names - select one as primary and merge the duplicates
                            </p>
                        </div>

                        <!-- Universities in Group -->
                        <div class="p-6 space-y-4">
                            <template x-for="(uni, uniIndex) in group" :key="uni.id">
                                <div class="border-2 rounded-lg p-4 transition-all cursor-pointer"
                                     :class="{
                                         'border-green-500 bg-green-50 dark:bg-green-900/20': selectedPrimary[groupIndex] === uni.id,
                                         'border-amber-500 bg-amber-50 dark:bg-amber-900/20': isDuplicateChecked(groupIndex, uni.id),
                                         'border-red-300 dark:border-red-600 hover:border-red-400 dark:hover:border-red-500': selectedPrimary[groupIndex] !== uni.id && !isDuplicateChecked(groupIndex, uni.id)
                                     }">
                                    
                                    <div class="flex items-start gap-4">
                                        <!-- Radio & Checkbox -->
                                        <div class="flex flex-col gap-2 pt-1">
                                            <label class="flex items-center cursor-pointer">
                                                <input type="radio" 
                                                       :name="'primary-exact-' + groupIndex"
                                                       :value="uni.id"
                                                       @change="selectPrimary(groupIndex, uni.id, 'exact')"
                                                       :checked="selectedPrimary[groupIndex] === uni.id"
                                                       class="w-4 h-4 text-green-600 focus:ring-green-500">
                                                <span class="ml-2 text-xs text-gray-600 dark:text-gray-400">Primary</span>
                                            </label>
                                            
                                            <label class="flex items-center cursor-pointer">
                                                <input type="checkbox"
                                                       @change="toggleDuplicate(groupIndex, uni.id)"
                                                       :checked="isDuplicateChecked(groupIndex, uni.id)"
                                                       :disabled="selectedPrimary[groupIndex] === uni.id"
                                                       class="w-4 h-4 text-amber-600 focus:ring-amber-500 disabled:opacity-50">
                                                <span class="ml-2 text-xs text-gray-600 dark:text-gray-400">Merge</span>
                                            </label>
                                        </div>

                                        <!-- University Details -->
                                        <div class="flex-1">
                                            <h4 class="text-base font-semibold text-gray-900 dark:text-white" x-text="uni.name"></h4>
                                            
                                            <div class="mt-2 grid grid-cols-2 gap-4 text-sm">
                                                <div>
                                                    <span class="text-gray-600 dark:text-gray-400">Country:</span>
                                                    <span class="text-gray-900 dark:text-white ml-1">
                                                        <span x-text="uni.country"></span>
                                                        <span class="text-gray-500 dark:text-gray-400" x-show="uni.country_code">(<span x-text="uni.country_code"></span>)</span>
                                                    </span>
                                                </div>
                                                <div>
                                                    <span class="text-gray-600 dark:text-gray-400">City:</span>
                                                    <span class="text-gray-900 dark:text-white ml-1" x-text="uni.city"></span>
                                                </div>
                                                <div>
                                                    <span class="text-gray-600 dark:text-gray-400">Academics:</span>
                                                    <span class="text-gray-900 dark:text-white ml-1 font-semibold" x-text="uni.academics_count"></span>
                                                </div>
                                                <div>
                                                    <span class="text-gray-600 dark:text-gray-400">Status:</span>
                                                    <span class="text-gray-900 dark:text-white ml-1 capitalize" x-text="uni.status"></span>
                                                </div>
                                                <div class="col-span-2">
                                                    <span class="text-gray-600 dark:text-gray-400">Created:</span>
                                                    <span class="text-gray-900 dark:text-white ml-1 font-medium" x-text="uni.created_at"></span>
                                                </div>
                                            </div>

                                            <!-- Rankings -->
                                            <div class="mt-3">
                                                <span class="text-xs text-gray-600 dark:text-gray-400">Rankings: </span>
                                                <template x-if="uni.rankings.length > 0">
                                                    <div class="inline-flex flex-wrap gap-1 mt-1">
                                                        <template x-for="ranking in uni.rankings" :key="ranking.id">
                                                            <span class="inline-block px-2 py-1 text-xs font-medium rounded bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300">
                                                                <span x-text="ranking.provider_name"></span> 
                                                                <span x-text="ranking.year"></span>
                                                                <template x-if="ranking.world_ranking">
                                                                    <span> - #<span x-text="ranking.world_ranking"></span></span>
                                                                </template>
                                                            </span>
                                                        </template>
                                                    </div>
                                                </template>
                                                <template x-if="uni.rankings.length === 0">
                                                    <span class="text-xs text-gray-400 dark:text-gray-500">No rankings</span>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Group Actions -->
                        <div class="bg-red-50 dark:bg-red-900/20 px-6 py-4 border-t-2 border-red-200 dark:border-red-700 flex justify-between items-center">
                            <template x-if="canMergeGroup(groupIndex)">
                                <div class="flex items-center gap-2 text-green-700 dark:text-green-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="text-sm font-medium">Ready for merge</span>
                                </div>
                            </template>
                            <template x-if="!canMergeGroup(groupIndex)">
                                <div></div>
                            </template>
                            
                            <button @click="prepareToMerge(groupIndex, 'exact')" 
                                    :disabled="!canMergeGroup(groupIndex) || merging"
                                    class="bg-red-600 hover:bg-red-700 dark:bg-red-500 dark:hover:bg-red-600 text-white px-6 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                                <span x-show="!merging">Merge Now</span>
                                <span x-show="merging">Merging...</span>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </template>

        <!-- Similar Duplicates Section -->
        <template x-if="groups.length > 0">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                    <h2 class="text-xl font-bold text-amber-700 dark:text-amber-400">
                        Similar Name Matches (<span x-text="groups.length"></span>)
                    </h2>
                </div>


                <!-- Similar Duplicate Groups -->
                <template x-for="(group, groupIndex) in groups" :key="'similar-' + groupIndex">
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm mb-6 overflow-hidden">
                        <!-- Group Header -->
                        <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 border-b border-gray-200 dark:border-gray-600">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                Group <span x-text="groupIndex + 1"></span>: 
                                <span x-text="group.length"></span> potential duplicates
                            </h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                Select one as primary (green) and check the duplicates to merge
                            </p>
                        </div>

                <!-- Universities in Group -->
                <div class="p-6 space-y-4">
                    <template x-for="(uni, uniIndex) in group" :key="uni.id">
                        <div class="border rounded-lg p-4 transition-all cursor-pointer"
                             :class="{
                                 'border-green-500 bg-green-50 dark:bg-green-900/20': selectedPrimary[groupIndex] === uni.id,
                                 'border-amber-500 bg-amber-50 dark:bg-amber-900/20': isDuplicateChecked(groupIndex, uni.id),
                                 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500': selectedPrimary[groupIndex] !== uni.id && !isDuplicateChecked(groupIndex, uni.id)
                             }">
                            
                            <div class="flex items-start gap-4">
                                <!-- Radio & Checkbox -->
                                <div class="flex flex-col gap-2 pt-1">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" 
                                               :name="'primary-' + groupIndex"
                                               :value="uni.id"
                                               @change="selectPrimary(groupIndex, uni.id, 'similar')"
                                               :checked="selectedPrimary[groupIndex] === uni.id"
                                               class="w-4 h-4 text-green-600 focus:ring-green-500">
                                        <span class="ml-2 text-xs text-gray-600 dark:text-gray-400">Primary</span>
                                    </label>
                                    
                                    <label class="flex items-center cursor-pointer">
                                        <input type="checkbox"
                                               @change="toggleDuplicate(groupIndex, uni.id)"
                                               :checked="isDuplicateChecked(groupIndex, uni.id)"
                                               :disabled="selectedPrimary[groupIndex] === uni.id"
                                               class="w-4 h-4 text-amber-600 focus:ring-amber-500 disabled:opacity-50">
                                        <span class="ml-2 text-xs text-gray-600 dark:text-gray-400">Merge</span>
                                    </label>
                                </div>

                                <!-- University Details -->
                                <div class="flex-1">
                                    <h4 class="text-base font-semibold text-gray-900 dark:text-white" x-text="uni.name"></h4>
                                    
                                    <div class="mt-2 grid grid-cols-2 gap-4 text-sm">
                                        <div>
                                            <span class="text-gray-600 dark:text-gray-400">Country:</span>
                                            <span class="text-gray-900 dark:text-white ml-1">
                                                <span x-text="uni.country"></span>
                                                <span class="text-gray-500 dark:text-gray-400" x-show="uni.country_code">(<span x-text="uni.country_code"></span>)</span>
                                            </span>
                                        </div>
                                        <div>
                                            <span class="text-gray-600 dark:text-gray-400">City:</span>
                                            <span class="text-gray-900 dark:text-white ml-1" x-text="uni.city"></span>
                                        </div>
                                        <div>
                                            <span class="text-gray-600 dark:text-gray-400">Academics:</span>
                                            <span class="text-gray-900 dark:text-white ml-1 font-semibold" x-text="uni.academics_count"></span>
                                        </div>
                                        <div>
                                            <span class="text-gray-600 dark:text-gray-400">Status:</span>
                                            <span class="text-gray-900 dark:text-white ml-1 capitalize" x-text="uni.status"></span>
                                        </div>
                                        <div class="col-span-2">
                                            <span class="text-gray-600 dark:text-gray-400">Created:</span>
                                            <span class="text-gray-900 dark:text-white ml-1 font-medium" x-text="uni.created_at"></span>
                                        </div>
                                    </div>

                                    <!-- Rankings -->
                                    <div class="mt-3">
                                        <span class="text-xs text-gray-600 dark:text-gray-400">Rankings: </span>
                                        <template x-if="uni.rankings.length > 0">
                                            <div class="inline-flex flex-wrap gap-1 mt-1">
                                                <template x-for="ranking in uni.rankings" :key="ranking.id">
                                                    <span class="inline-block px-2 py-1 text-xs font-medium rounded bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300">
                                                        <span x-text="ranking.provider_name"></span> 
                                                        <span x-text="ranking.year"></span>
                                                        <template x-if="ranking.world_ranking">
                                                            <span> - #<span x-text="ranking.world_ranking"></span></span>
                                                        </template>
                                                    </span>
                                                </template>
                                            </div>
                                        </template>
                                        <template x-if="uni.rankings.length === 0">
                                            <span class="text-xs text-gray-400 dark:text-gray-500">No rankings</span>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                        <!-- Group Actions -->
                        <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 border-t border-gray-200 dark:border-gray-600 flex justify-between items-center">
                            <template x-if="canMergeGroup(groupIndex)">
                                <div class="flex items-center gap-2 text-green-700 dark:text-green-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="text-sm font-medium">Ready for merge</span>
                                </div>
                            </template>
                            <template x-if="!canMergeGroup(groupIndex)">
                                <div></div>
                            </template>
                            
                            <button @click="prepareToMerge(groupIndex, 'similar')" 
                                    :disabled="!canMergeGroup(groupIndex) || merging"
                                    class="bg-amber-600 hover:bg-amber-700 dark:bg-amber-500 dark:hover:bg-amber-600 text-white px-6 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                                <span x-show="!merging">Merge Now</span>
                                <span x-show="merging">Merging...</span>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </template>
    </div>

    <!-- No Results -->
    <div x-show="!loading && exactGroups.length === 0 && groups.length === 0 && threshold" class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-12 text-center">
        <svg class="w-16 h-16 mx-auto text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="mt-4 text-lg font-medium text-gray-900 dark:text-white">No duplicates found</p>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Try adjusting the similarity threshold to find more potential matches.</p>
    </div>

    <!-- Floating Bottom Bar - Compact -->
    <div x-show="!loading && (exactGroups.length > 0 || groups.length > 0)" 
         x-cloak
         class="fixed bottom-0 left-0 right-0 z-40 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 shadow-2xl"
         style="display: none;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2">
            <div class="flex items-center justify-between gap-3">
                <!-- Left: Summary Info -->
                <div class="flex items-center gap-4 flex-1">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="text-xs font-semibold text-gray-900 dark:text-white">
                            <span x-text="exactGroups.length + groups.length"></span> Groups
                            <span class="text-gray-500 dark:text-gray-400" x-show="exactGroups.length > 0">
                                (<span x-text="exactGroups.length"></span> exact)
                            </span>
                        </span>
                    </div>
                    
                    <div class="h-6 w-px bg-gray-300 dark:bg-gray-600"></div>
                    
                    <!-- Ready Groups Count -->
                    <div class="flex items-center gap-2">
                        <template x-if="getReadyGroupsCount() > 0">
                            <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </template>
                        <template x-if="getReadyGroupsCount() === 0">
                            <svg class="w-4 h-4 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </template>
                        <span class="text-xs font-semibold" 
                             :class="getReadyGroupsCount() > 0 ? 'text-green-700 dark:text-green-400' : 'text-gray-600 dark:text-gray-400'">
                            <span x-text="getReadyGroupsCount()"></span> Ready
                        </span>
                    </div>
                </div>
                
                <!-- Right: Action Buttons -->
                <div class="flex items-center gap-2">
                    <!-- Individual Merge Info -->
                    <template x-if="getReadyGroupsCount() === 1">
                        <span class="text-xs text-gray-500 dark:text-gray-400">
                            Scroll to merge
                        </span>
                    </template>
                    
                    <!-- Bulk Merge Button -->
                    <template x-if="getReadyGroupsCount() >= 2">
                        <button @click="bulkMerge()" 
                                :disabled="bulkMerging"
                                class="bg-purple-600 hover:bg-purple-700 dark:bg-purple-500 dark:hover:bg-purple-600 text-white px-4 py-1.5 rounded-md text-xs font-bold transition-all shadow-md hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            <span>Bulk Merge (<span x-text="getReadyGroupsCount()"></span>)</span>
                        </button>
                    </template>
                    
                    <!-- No Groups Ready -->
                    <template x-if="getReadyGroupsCount() === 0">
                        <span class="text-xs text-gray-500 dark:text-gray-400 italic">
                            Select primary to enable merging
                        </span>
                    </template>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Add bottom padding to page content so floating bar doesn't cover content -->
    <div x-show="!loading && (exactGroups.length > 0 || groups.length > 0)" class="h-12"></div>

    <!-- Bulk Merge Progress Modal -->
    <div x-show="showBulkProgress" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black bg-opacity-75 transition-opacity"></div>
        
        <!-- Modal Content -->
        <div class="flex items-center justify-center min-h-screen p-4">
            <div @click.stop
                 class="relative bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-md w-full p-8">
                
                <!-- Progress Content -->
                <div class="text-center">
                    <!-- Spinner -->
                    <svg class="animate-spin h-16 w-16 mx-auto text-purple-600 dark:text-purple-400 mb-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">
                        Bulk Merging in Progress
                    </h3>
                    
                    <p class="text-gray-600 dark:text-gray-400 mb-4" x-text="bulkProgress.message"></p>
                    
                    <!-- Progress Bar -->
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-4 mb-2">
                        <div class="bg-purple-600 dark:bg-purple-500 h-4 rounded-full transition-all duration-300"
                             :style="`width: ${(bulkProgress.current / bulkProgress.total) * 100}%`"></div>
                    </div>
                    
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        <span x-text="bulkProgress.current"></span> of <span x-text="bulkProgress.total"></span> groups processed
                    </p>
                    
                    <p class="text-xs text-amber-600 dark:text-amber-400 mt-4">
                        ⚠️ Please do not close this window
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Conflict Resolution Modal -->
    <div x-show="showConflictModal" 
         x-cloak
         @keydown.escape.window="closeConflictModal()"
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity"
             @click="closeConflictModal()"></div>
        
        <!-- Modal Content -->
        <div class="flex items-center justify-center min-h-screen p-4">
            <div @click.stop
                 class="relative bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-3xl w-full max-h-[80vh] overflow-hidden flex flex-col">
                
                <!-- Modal Header -->
                <div class="flex-shrink-0 bg-red-600 text-white px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <h3 class="text-xl font-bold">Ranking Conflicts Detected</h3>
                    </div>
                    <button @click="closeConflictModal()" class="text-white hover:bg-red-700 rounded-full p-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="flex-1 overflow-y-auto p-6">
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
                        The following rankings exist in both universities with different values. Choose which to keep:
                    </p>

                    <div class="space-y-6">
                        <template x-for="(conflict, index) in conflicts" :key="index">
                            <div class="border border-gray-200 dark:border-gray-600 rounded-lg p-4 bg-gray-50 dark:bg-gray-700">
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-3">
                                    <span x-text="conflict.provider"></span> <span x-text="conflict.year"></span>
                                </h4>
                                
                                <div class="grid grid-cols-2 gap-4 mb-4 text-sm">
                                    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded p-3">
                                        <div class="font-medium text-green-800 dark:text-green-300 mb-1">Primary University</div>
                                        <div class="text-gray-700 dark:text-gray-300">
                                            <template x-if="conflict.primary.world_ranking">
                                                <div>World Rank: #<span x-text="conflict.primary.world_ranking"></span></div>
                                            </template>
                                            <template x-if="conflict.primary.overall_score">
                                                <div>Overall Score: <span x-text="conflict.primary.overall_score"></span></div>
                                            </template>
                                        </div>
                                    </div>
                                    
                                    <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded p-3">
                                        <div class="font-medium text-amber-800 dark:text-amber-300 mb-1">Duplicate University</div>
                                        <div class="text-gray-700 dark:text-gray-300">
                                            <template x-if="conflict.duplicate.world_ranking">
                                                <div>World Rank: #<span x-text="conflict.duplicate.world_ranking"></span></div>
                                            </template>
                                            <template x-if="conflict.duplicate.overall_score">
                                                <div>Overall Score: <span x-text="conflict.duplicate.overall_score"></span></div>
                                            </template>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <label class="flex items-center p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600 cursor-pointer">
                                        <input type="radio" 
                                               :name="'conflict-' + conflict.duplicateId + '-' + conflict.rankingId"
                                               value="keep_primary"
                                               x-model="conflictChoices[conflict.duplicateId + '_' + conflict.rankingId]"
                                               class="w-4 h-4 text-green-600">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Keep Primary's ranking</span>
                                    </label>
                                    
                                    <label class="flex items-center p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600 cursor-pointer">
                                        <input type="radio" 
                                               :name="'conflict-' + conflict.duplicateId + '-' + conflict.rankingId"
                                               value="use_duplicate"
                                               x-model="conflictChoices[conflict.duplicateId + '_' + conflict.rankingId]"
                                               class="w-4 h-4 text-amber-600">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Use Duplicate's ranking</span>
                                    </label>
                                    
                                    <label class="flex items-center p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600 cursor-pointer">
                                        <input type="radio" 
                                               :name="'conflict-' + conflict.duplicateId + '-' + conflict.rankingId"
                                               value="skip"
                                               x-model="conflictChoices[conflict.duplicateId + '_' + conflict.rankingId]"
                                               class="w-4 h-4 text-gray-600">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Skip (delete duplicate's ranking)</span>
                                    </label>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex-shrink-0 bg-gray-50 dark:bg-gray-700 px-6 py-4 border-t border-gray-200 dark:border-gray-600 flex justify-end gap-3">
                    <button @click="closeConflictModal()" 
                            class="px-4 py-2 bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 text-gray-800 dark:text-white rounded-lg text-sm font-medium transition-colors">
                        Cancel
                    </button>
                    <button @click="executeMerge()" 
                            :disabled="merging"
                            class="px-4 py-2 bg-amber-600 hover:bg-amber-700 dark:bg-amber-500 dark:hover:bg-amber-600 text-white rounded-lg text-sm font-medium transition-colors disabled:opacity-50">
                        <span x-show="!merging">Confirm & Merge</span>
                        <span x-show="merging">Merging...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection













