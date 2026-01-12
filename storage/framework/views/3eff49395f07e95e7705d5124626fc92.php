
<div id="responseDetailModal" class="hidden fixed inset-0 bg-gray-500 bg-opacity-75 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <!-- Modal Panel -->
        <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-6xl sm:w-full">
            <!-- Modal Header -->
            <div class="bg-gray-50 dark:bg-gray-900 px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                        Response Details
                    </h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Loading State -->
            <div id="modalLoading" class="hidden px-6 py-12 text-center">
                <svg class="animate-spin h-12 w-12 mx-auto text-indigo-600" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">Loading response details...</p>
            </div>

            <!-- Modal Content -->
            <div id="modalContent" class="hidden">
                <!-- Tabs -->
                <div class="border-b border-gray-200 dark:border-gray-700 px-6">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                        <button onclick="switchTab('overview')" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm active-tab" data-tab="overview">
                            Overview
                        </button>
                        <button onclick="switchTab('votes')" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-tab="votes">
                            Votes
                        </button>
                        <button onclick="switchTab('profile')" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-tab="profile">
                            Academic Profile
                        </button>
                        <button onclick="switchTab('audit')" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-tab="audit">
                            System Audit
                        </button>
                        <button onclick="switchTab('timing')" class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-tab="timing">
                            Timing
                        </button>
                    </nav>
                </div>

                <!-- Tab Content -->
                <div class="px-6 py-6 max-h-[70vh] overflow-y-auto">
                    <!-- Overview Tab -->
                    <div id="overviewTab" class="tab-content">
                        <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Academic Name</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" id="overview-academic-name"></dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" id="overview-email"></dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">University</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" id="overview-university"></dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Country</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" id="overview-country"></dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Started At</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" id="overview-started"></dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Completed At</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" id="overview-completed"></dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Duration</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" id="overview-duration"></dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Device Type</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" id="overview-device"></dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">IP Address</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white font-mono" id="overview-ip"></dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Conducted By</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white" id="overview-conducted-by"></dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">User Agent</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white break-all" id="overview-user-agent"></dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Votes Tab -->
                    <div id="votesTab" class="tab-content hidden">
                        <div class="space-y-6">
                            <!-- Broad Subject Votes -->
                            <div>
                                <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Broad Subject Voting</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <h5 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Domestic Universities</h5>
                                        <div id="votes-broad-domestic" class="space-y-1"></div>
                                    </div>
                                    <div>
                                        <h5 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">International Universities</h5>
                                        <div id="votes-broad-international" class="space-y-1"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Specific Subject Votes -->
                            <div>
                                <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Specific Subject Voting</h4>
                                <div id="votes-specific" class="text-sm text-gray-500 dark:text-gray-400"></div>
                            </div>

                            <!-- Business School Votes -->
                            <div>
                                <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Business School Voting</h4>
                                <div id="votes-business" class="text-sm text-gray-500 dark:text-gray-400"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Academic Profile Tab -->
                    <div id="profileTab" class="tab-content hidden">
                        <div class="space-y-6">
                            <div>
                                <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Personal Information</h4>
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2" id="profile-personal"></dl>
                            </div>
                            <div>
                                <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Academic Information</h4>
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2" id="profile-academic"></dl>
                            </div>
                            <div>
                                <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Research & Subjects</h4>
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2" id="profile-research"></dl>
                            </div>
                        </div>
                    </div>

                    <!-- System Audit Tab -->
                    <div id="auditTab" class="tab-content hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-900">
                                    <tr>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Page</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Type</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Submitted By</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Device</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">IP Address</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Timestamp</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700" id="audit-table-body"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Timing Tab -->
                    <div id="timingTab" class="tab-content hidden">
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Survey Started</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white" id="timing-start"></dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Survey Completed</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white" id="timing-complete"></dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Duration</dt>
                                    <dd class="mt-1 text-sm text-gray-900 dark:text-white font-semibold" id="timing-total"></dd>
                                </div>
                            </div>

                            <div>
                                <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Page-by-Page Breakdown</h4>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                        <thead class="bg-gray-50 dark:bg-gray-900">
                                            <tr>
                                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Page</th>
                                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Type</th>
                                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Started</th>
                                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Submitted</th>
                                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Duration</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700" id="timing-table-body"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="bg-gray-50 dark:bg-gray-900 px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                <button onclick="closeModal()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .tab-button.active-tab {
        border-color: #4F46E5;
        color: #4F46E5;
    }
    .dark .tab-button.active-tab {
        border-color: #818CF8;
        color: #818CF8;
    }
</style>

<script>
function switchTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
    document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active-tab'));
    
    // Show selected tab
    document.getElementById(tabName + 'Tab').classList.remove('hidden');
    document.querySelector(`[data-tab="${tabName}"]`).classList.add('active-tab');
    
    // Populate tab if data is available
    if (window.currentResponseData) {
        switch(tabName) {
            case 'overview':
                populateOverviewTab(window.currentResponseData.overview);
                break;
            case 'votes':
                populateVotesTab(window.currentResponseData.votes);
                break;
            case 'profile':
                populateProfileTab(window.currentResponseData.academic_profile);
                break;
            case 'audit':
                populateAuditTab(window.currentResponseData.system_audit);
                break;
            case 'timing':
                populateTimingTab(window.currentResponseData.timing);
                break;
        }
    }
}

function populateOverviewTab(overview) {
    document.getElementById('overview-academic-name').textContent = overview.academic_name || 'N/A';
    document.getElementById('overview-email').textContent = overview.academic_email || 'N/A';
    document.getElementById('overview-university').textContent = overview.university || 'N/A';
    document.getElementById('overview-country').textContent = overview.country || 'N/A';
    document.getElementById('overview-started').textContent = overview.started_at || 'N/A';
    document.getElementById('overview-completed').textContent = overview.completed_at || 'N/A';
    document.getElementById('overview-duration').textContent = overview.total_duration || 'N/A';
    document.getElementById('overview-device').textContent = overview.device_type || 'N/A';
    document.getElementById('overview-ip').textContent = overview.ip_address || 'N/A';
    document.getElementById('overview-conducted-by').textContent = overview.conducted_by || 'N/A';
    document.getElementById('overview-user-agent').textContent = overview.user_agent || 'N/A';
}

function populateVotesTab(votes) {
    // Broad Subject - Domestic
    const domesticContainer = document.getElementById('votes-broad-domestic');
    domesticContainer.innerHTML = '';
    const domesticVotes = votes.broad_subject.filter(v => v.type === 'domestic');
    if (domesticVotes.length > 0) {
        domesticVotes.forEach(vote => {
            const item = document.createElement('div');
            item.className = 'text-sm text-gray-700 dark:text-gray-300 flex items-start';
            item.innerHTML = `
                <span class="mr-2">•</span>
                <span>${vote.university}${vote.is_spotlight ? ' <span class="text-yellow-600">⭐</span>' : ''}</span>
            `;
            domesticContainer.appendChild(item);
        });
    } else {
        domesticContainer.innerHTML = '<p class="text-sm text-gray-500 dark:text-gray-400">No domestic votes</p>';
    }
    
    // Broad Subject - International
    const internationalContainer = document.getElementById('votes-broad-international');
    internationalContainer.innerHTML = '';
    const internationalVotes = votes.broad_subject.filter(v => v.type === 'international');
    if (internationalVotes.length > 0) {
        internationalVotes.forEach(vote => {
            const item = document.createElement('div');
            item.className = 'text-sm text-gray-700 dark:text-gray-300 flex items-start';
            item.innerHTML = `
                <span class="mr-2">•</span>
                <span>${vote.university} <span class="text-gray-500">(${vote.country})</span>${vote.is_spotlight ? ' <span class="text-yellow-600">⭐</span>' : ''}</span>
            `;
            internationalContainer.appendChild(item);
        });
    } else {
        internationalContainer.innerHTML = '<p class="text-sm text-gray-500 dark:text-gray-400">No international votes</p>';
    }
    
    // Specific Subject
    const specificContainer = document.getElementById('votes-specific');
    if (votes.specific_subject.length > 0) {
        let html = '<div class="space-y-1">';
        votes.specific_subject.forEach(vote => {
            html += `<div class="text-sm text-gray-700 dark:text-gray-300">• ${vote.university}</div>`;
        });
        html += '</div>';
        specificContainer.innerHTML = html;
    } else {
        specificContainer.innerHTML = '<p>No specific subject votes</p>';
    }
    
    // Business School
    const businessContainer = document.getElementById('votes-business');
    if (votes.business_school.length > 0) {
        let html = '<div class="space-y-1">';
        votes.business_school.forEach(vote => {
            html += `<div class="text-sm text-gray-700 dark:text-gray-300">• ${vote.university}</div>`;
        });
        html += '</div>';
        businessContainer.innerHTML = html;
    } else {
        businessContainer.innerHTML = '<p>No business school votes</p>';
    }
}

function populateProfileTab(profile) {
    if (!profile || Object.keys(profile).length === 0) {
        document.getElementById('profile-personal').innerHTML = '<p class="col-span-2 text-sm text-gray-500">No profile data available</p>';
        return;
    }
    
    // Personal Info
    const personalContainer = document.getElementById('profile-personal');
    personalContainer.innerHTML = `
        <div><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Full Name</dt><dd class="mt-1 text-sm text-gray-900 dark:text-white">${profile.full_name || 'N/A'}</dd></div>
        <div><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Gender</dt><dd class="mt-1 text-sm text-gray-900 dark:text-white">${profile.gender || 'N/A'}</dd></div>
        <div><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Country</dt><dd class="mt-1 text-sm text-gray-900 dark:text-white">${profile.country || 'N/A'}</dd></div>
        <div><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</dt><dd class="mt-1 text-sm text-gray-900 dark:text-white">${profile.primary_email || 'N/A'}</dd></div>
    `;
    
    // Academic Info
    const academicContainer = document.getElementById('profile-academic');
    academicContainer.innerHTML = `
        <div><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">University</dt><dd class="mt-1 text-sm text-gray-900 dark:text-white">${profile.university_name || 'N/A'}</dd></div>
        <div><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Department</dt><dd class="mt-1 text-sm text-gray-900 dark:text-white">${profile.department || 'N/A'}</dd></div>
        <div><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Job Title</dt><dd class="mt-1 text-sm text-gray-900 dark:text-white">${profile.job_title || 'N/A'}</dd></div>
        <div><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Academic Rank</dt><dd class="mt-1 text-sm text-gray-900 dark:text-white">${profile.academic_rank || 'N/A'}</dd></div>
        <div><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Years in Academia</dt><dd class="mt-1 text-sm text-gray-900 dark:text-white">${profile.years_in_academia || 'N/A'}</dd></div>
        <div><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt><dd class="mt-1 text-sm text-gray-900 dark:text-white">${profile.status || 'N/A'}</dd></div>
    `;
    
    // Research Info
    const researchContainer = document.getElementById('profile-research');
    researchContainer.innerHTML = `
        <div><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">H-Index</dt><dd class="mt-1 text-sm text-gray-900 dark:text-white">${profile.h_index || 'N/A'}</dd></div>
        <div><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Publications</dt><dd class="mt-1 text-sm text-gray-900 dark:text-white">${profile.publications_count || 'N/A'}</dd></div>
        <div class="sm:col-span-2"><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Subject 1</dt><dd class="mt-1 text-sm text-gray-900 dark:text-white">${profile.specific_subject_1 || 'N/A'}</dd></div>
        <div class="sm:col-span-2"><dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Subject 2</dt><dd class="mt-1 text-sm text-gray-900 dark:text-white">${profile.specific_subject_2 || 'N/A'}</dd></div>
    `;
}

function populateAuditTab(audit) {
    const tbody = document.getElementById('audit-table-body');
    tbody.innerHTML = '';
    
    if (!audit || audit.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="px-3 py-4 text-center text-sm text-gray-500">No audit data available</td></tr>';
        return;
    }
    
    audit.forEach(entry => {
        const row = document.createElement('tr');
        row.className = 'hover:bg-gray-50 dark:hover:bg-gray-700';
        row.innerHTML = `
            <td class="px-3 py-2 text-sm text-gray-900 dark:text-white">${entry.page}</td>
            <td class="px-3 py-2 text-sm text-gray-700 dark:text-gray-300">${entry.type}</td>
            <td class="px-3 py-2 text-sm text-gray-700 dark:text-gray-300">${entry.submitted_by}<br><span class="text-xs text-gray-500">${entry.submitted_by_type}</span></td>
            <td class="px-3 py-2 text-sm text-gray-700 dark:text-gray-300">${entry.device_type}</td>
            <td class="px-3 py-2 text-sm text-gray-700 dark:text-gray-300 font-mono text-xs">${entry.ip_address}</td>
            <td class="px-3 py-2 text-sm text-gray-700 dark:text-gray-300">${entry.created_at}</td>
        `;
        tbody.appendChild(row);
    });
}

function populateTimingTab(timing) {
    document.getElementById('timing-start').textContent = timing.survey_start || 'N/A';
    document.getElementById('timing-complete').textContent = timing.survey_completion || 'N/A';
    document.getElementById('timing-total').textContent = timing.total_duration || 'N/A';
    
    const tbody = document.getElementById('timing-table-body');
    tbody.innerHTML = '';
    
    if (!timing.pages || timing.pages.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="px-3 py-4 text-center text-sm text-gray-500">No timing data available</td></tr>';
        return;
    }
    
    timing.pages.forEach(page => {
        const row = document.createElement('tr');
        row.className = 'hover:bg-gray-50 dark:hover:bg-gray-700';
        row.innerHTML = `
            <td class="px-3 py-2 text-sm text-gray-900 dark:text-white">${page.page_number}</td>
            <td class="px-3 py-2 text-sm text-gray-700 dark:text-gray-300">${page.snapshot_type}</td>
            <td class="px-3 py-2 text-sm text-gray-700 dark:text-gray-300">${page.started_at || 'N/A'}</td>
            <td class="px-3 py-2 text-sm text-gray-700 dark:text-gray-300">${page.submitted_at || 'N/A'}</td>
            <td class="px-3 py-2 text-sm text-gray-900 dark:text-white font-semibold">${page.duration || 'N/A'}</td>
        `;
        tbody.appendChild(row);
    });
}
</script>

<?php /**PATH C:\xampp\htdocs\SS_Data\resources\views/qs-surveys/partials/response-detail-modal.blade.php ENDPATH**/ ?>