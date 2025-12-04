@extends('layouts.app')

@section('title', 'Add New Academic')

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Add New Academic</h1>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Create a new academic profile for survey management</p>
            </div>
            <div>
                @include('academics.partials.ai-generator-modal')
            </div>
        </div>

        {{-- AI Generated Success Banner --}}
        @if(request('ai_generated'))
        <div id="ai-generated-banner" class="mb-6 p-4 bg-gradient-to-r from-violet-50 to-purple-50 dark:from-violet-900/20 dark:to-purple-900/20 rounded-lg border border-violet-200 dark:border-violet-800">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-violet-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
                <div>
                    <h3 class="text-sm font-medium text-violet-700 dark:text-violet-300">AI-Generated Profile</h3>
                    <p class="text-xs text-violet-600 dark:text-violet-400">Review the pre-filled data below and make any necessary adjustments before saving.</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Form -->
        <form action="{{ route('academics.store') }}" method="POST" enctype="multipart/form-data" 
            x-data="academicForm()"
            x-init="initFromAiGenerated()">
            @csrf

            @include('academics.form-fields', ['academic' => null])

            <!-- Form Actions -->
            <div class="flex gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                <button type="submit" class="bg-blue-600 dark:bg-blue-500 hover:bg-blue-700 dark:hover:bg-blue-600 text-white px-6 py-3 rounded-lg text-sm font-medium transition-colors shadow-sm">
                    Create Academic
                </button>
                <a href="{{ route('academics.index') }}" class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 px-6 py-3 rounded-lg text-sm font-medium transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function academicForm() {
    return {
        emails: [{ email: '', status: 'active' }],
        
        addEmail() {
            this.emails.push({ email: '', status: 'active' });
        },
        
        removeEmail(index) {
            this.emails.splice(index, 1);
        },

        initFromAiGenerated() {
            // Check if we have AI-generated data
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('ai_generated') !== '1') return;

            const storedData = sessionStorage.getItem('ai_generated_academic');
            if (!storedData) return;

            // Wait for the DOM to be fully ready
            setTimeout(() => {
                this.applyAiData(storedData);
            }, 100);
        },

        applyAiData(storedData) {
            try {
                const data = JSON.parse(storedData);
                console.log('AI Generated Data:', data);
                
                // Helper to set form field value with retries
                const setField = (name, value, retryCount = 0) => {
                    if (value === null || value === undefined || value === '') return;
                    
                    const field = document.querySelector(`[name="${name}"]`);
                    if (field) {
                        if (field.type === 'checkbox') {
                            field.checked = !!value;
                        } else {
                            field.value = value;
                        }
                        // Trigger events for Alpine.js and native handlers
                        field.dispatchEvent(new Event('input', { bubbles: true }));
                        field.dispatchEvent(new Event('change', { bubbles: true }));
                        console.log(`Set ${name} = ${value}`);
                    } else if (retryCount < 3) {
                        // Retry after a short delay if field not found
                        setTimeout(() => setField(name, value, retryCount + 1), 50);
                    } else {
                        console.warn(`Field not found: ${name}`);
                    }
                };

                // Set text fields first
                setField('given_name', data.given_name);
                setField('family_name', data.family_name);
                setField('job_title', data.job_title);
                setField('department', data.department);
                setField('years_in_academia', data.years_in_academia);
                setField('specialized_in', data.specialized_in);
                setField('publications_count', data.publications_count);
                setField('h_index', data.h_index);
                setField('preferred_language', data.preferred_language || 'English');

                // Set select dropdowns (need small delays for proper rendering)
                setTimeout(() => {
                    setField('title', data.title);
                    setField('gender', data.gender);
                    setField('country', data.country);
                    setField('job_classification', data.job_classification);
                    setField('academic_rank', data.academic_rank);
                    setField('regional_knowledge_main', data.regional_knowledge_main);
                    setField('expertise_region', data.country);
                    
                    // Set sub-region after main region
                    setTimeout(() => {
                        setField('regional_knowledge_sub', data.regional_knowledge_sub);
                    }, 100);
                }, 50);

                // Set university if provided
                if (data.university_id) {
                    setField('university_id', data.university_id);
                }

                // Set checkboxes
                if (data.research) setField('research', true);
                if (data.teaching) setField('teaching', true);
                if (data.administration) setField('administration', true);

                // Handle broad_subject_categories (checkboxes) after a delay
                setTimeout(() => {
                    if (data.broad_subject_categories && Array.isArray(data.broad_subject_categories)) {
                        data.broad_subject_categories.forEach(cat => {
                            const checkbox = document.querySelector(`input[name="broad_subject_categories[]"][value="${cat}"]`);
                            if (checkbox) {
                                checkbox.checked = true;
                                checkbox.dispatchEvent(new Event('change', { bubbles: true }));
                                console.log(`Checked broad category: ${cat}`);
                            } else {
                                console.warn(`Broad category checkbox not found: ${cat}`);
                            }
                        });
                    }

                    // Set specific subjects after broad categories
                    setTimeout(() => {
                        setField('specific_subject_1', data.specific_subject_1);
                        if (data.specific_subject_2) {
                            setField('specific_subject_2', data.specific_subject_2);
                        }
                    }, 100);
                }, 150);

                // Handle subject_sub_specializations
                if (data.subject_sub_specializations && typeof data.subject_sub_specializations === 'object') {
                    const subSpecField = document.querySelector('[name="subject_sub_specializations"]');
                    if (subSpecField) {
                        subSpecField.value = JSON.stringify(data.subject_sub_specializations);
                    }
                }

                // Set default status and consent
                setField('status', 'active');
                setField('consent_status', 'pending');

                // Clear the stored data
                sessionStorage.removeItem('ai_generated_academic');

                console.log('AI-generated data loaded successfully');
            } catch (e) {
                console.error('Error loading AI-generated data:', e);
            }
        }
    };
}
</script>
@endsection

