<?php

namespace App\Services;

use App\Models\Academic;
use App\Models\QsSurveyParticipation;
use App\Models\SurveyResponseSnapshot;
use App\Models\SurveyUniversityVote;
use App\Models\SurveyDisplayedUniversity;
use App\Models\SurveySocialResponse;
use App\Models\University;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class SurveyResponseLogger
{
    /**
     * Log a voting page response with complete snapshot.
     *
     * @param QsSurveyParticipation $participation
     * @param Academic $academic
     * @param array $votingData Contains: domestic_voted, international_voted, other_commended, displayed_domestic, displayed_international
     * @param string $voteCategory 'broad_subject', 'specific_subject_1', 'specific_subject_2', 'business_school'
     * @param int $pageNumber
     * @param array $spotlightIds Array of university IDs that were spotlights
     * @return SurveyResponseSnapshot
     */
    public function logVotingResponse(
        QsSurveyParticipation $participation,
        Academic $academic,
        array $votingData,
        string $voteCategory,
        int $pageNumber,
        array $spotlightIds = []
    ): SurveyResponseSnapshot {
        return DB::transaction(function () use (
            $participation,
            $academic,
            $votingData,
            $voteCategory,
            $pageNumber,
            $spotlightIds
        ) {
            // Create the master snapshot
            $snapshot = $this->createSnapshot(
                $participation,
                $academic,
                'voting_page',
                $pageNumber
            );

            // Log domestic votes
            if (!empty($votingData['domestic_voted'])) {
                $this->logUniversityVotes(
                    $snapshot,
                    $votingData['domestic_voted'],
                    $voteCategory,
                    'domestic',
                    $spotlightIds
                );
            }

            // Log international votes
            if (!empty($votingData['international_voted'])) {
                $this->logUniversityVotes(
                    $snapshot,
                    $votingData['international_voted'],
                    $voteCategory,
                    'international',
                    $spotlightIds
                );
            }

            // Log displayed universities
            if (!empty($votingData['displayed_domestic'])) {
                $this->logDisplayedUniversities(
                    $snapshot,
                    $votingData['displayed_domestic'],
                    'domestic',
                    $votingData['domestic_voted'] ?? [],
                    $spotlightIds
                );
            }

            if (!empty($votingData['displayed_international'])) {
                $this->logDisplayedUniversities(
                    $snapshot,
                    $votingData['displayed_international'],
                    'international',
                    $votingData['international_voted'] ?? [],
                    $spotlightIds
                );
            }

            Log::info('Survey voting response logged', [
                'snapshot_id' => $snapshot->id,
                'academic_id' => $academic->id,
                'page' => $pageNumber,
                'vote_category' => $voteCategory,
            ]);

            return $snapshot;
        });
    }

    /**
     * Log social engagement responses (Page 9).
     *
     * @param QsSurveyParticipation $participation
     * @param Academic $academic
     * @param array $responses Array of question_key => response_value (1-5)
     * @return SurveyResponseSnapshot
     */
    public function logSocialEngagementResponse(
        QsSurveyParticipation $participation,
        Academic $academic,
        array $responses
    ): SurveyResponseSnapshot {
        return DB::transaction(function () use ($participation, $academic, $responses) {
            // Create the master snapshot
            $snapshot = $this->createSnapshot(
                $participation,
                $academic,
                'social_engagement',
                9
            );

            // Log each social response
            foreach ($responses as $questionKey => $responseValue) {
                if (is_numeric($responseValue) && $responseValue >= 1 && $responseValue <= 5) {
                    SurveySocialResponse::create([
                        'survey_response_snapshot_id' => $snapshot->id,
                        'question_key' => $questionKey,
                        'response_value' => $responseValue,
                    ]);
                }
            }

            Log::info('Survey social engagement response logged', [
                'snapshot_id' => $snapshot->id,
                'academic_id' => $academic->id,
                'questions_answered' => count($responses),
            ]);

            return $snapshot;
        });
    }

    /**
     * Create a survey response snapshot with academic and context data.
     *
     * @param QsSurveyParticipation $participation
     * @param Academic $academic
     * @param string $snapshotType
     * @param int $pageNumber
     * @return SurveyResponseSnapshot
     */
    protected function createSnapshot(
        QsSurveyParticipation $participation,
        Academic $academic,
        string $snapshotType,
        int $pageNumber
    ): SurveyResponseSnapshot {
        // Load academic relationships
        $academic->load(['university', 'emails']);

        // Build academic snapshot
        $academicSnapshot = $this->buildAcademicSnapshot($academic);

        // Build university snapshot
        $universitySnapshot = $this->buildUniversitySnapshot($academic->university);

        // Build survey context
        $surveyContext = $this->buildSurveyContext($academic);

        // Capture system audit data
        $systemAudit = $this->captureSystemAuditData();

        // Calculate page duration if we have participation data
        $pageDuration = null;
        $pageStartedAt = null;
        $pageSubmittedAt = now();
        
        if ($participation->started_at) {
            // Simple estimation: started_at for first page, otherwise use created_at of last snapshot
            $lastSnapshot = $participation->responseSnapshots()->first();
            if ($lastSnapshot) {
                $pageStartedAt = $lastSnapshot->page_submitted_at ?? $lastSnapshot->created_at;
            } else {
                $pageStartedAt = $participation->started_at;
            }
            
            $pageDuration = $pageStartedAt->diffInSeconds($pageSubmittedAt);
        }

        return SurveyResponseSnapshot::create([
            'qs_survey_participation_id' => $participation->id,
            'academic_id' => $academic->id,
            'academic_snapshot' => $academicSnapshot,
            'university_snapshot' => $universitySnapshot,
            'survey_context' => $surveyContext,
            'snapshot_type' => $snapshotType,
            'page_number' => $pageNumber,
            // System audit data
            'submitted_by_user_id' => $systemAudit['user_id'],
            'submitted_by_type' => $systemAudit['submitted_by_type'],
            'ip_address' => $systemAudit['ip_address'],
            'user_agent' => $systemAudit['user_agent'],
            'device_type' => $systemAudit['device_type'],
            'session_id' => $systemAudit['session_id'],
            'referrer_url' => $systemAudit['referrer_url'],
            'browser_language' => $systemAudit['browser_language'],
            'timezone' => $systemAudit['timezone'],
            'page_started_at' => $pageStartedAt,
            'page_submitted_at' => $pageSubmittedAt,
            'page_duration_seconds' => $pageDuration,
        ]);
    }

    /**
     * Build comprehensive academic snapshot.
     *
     * @param Academic $academic
     * @return array
     */
    protected function buildAcademicSnapshot(Academic $academic): array
    {
        return [
            'id' => $academic->id,
            'given_name' => $academic->given_name,
            'family_name' => $academic->family_name,
            'full_name' => $academic->full_name,
            'title' => $academic->title,
            'gender' => $academic->gender,
            'country' => $academic->country,
            'expertise_region' => $academic->expertise_region,
            'state_province' => $academic->state_province,
            'phone_number' => $academic->phone_number,
            'preferred_language' => $academic->preferred_language,
            'department' => $academic->department,
            'job_title' => $academic->job_title,
            'job_classification' => $academic->job_classification,
            'academic_rank' => $academic->academic_rank,
            'location' => $academic->location,
            'university_id' => $academic->university_id,
            'university_name' => $academic->university?->name,
            'years_in_academia' => $academic->years_in_academia,
            'regional_knowledge_main' => $academic->regional_knowledge_main,
            'regional_knowledge_sub' => $academic->regional_knowledge_sub,
            'broad_subject_categories' => $academic->broad_subject_categories,
            'specific_subject_1' => $academic->specific_subject_1,
            'specific_subject_2' => $academic->specific_subject_2,
            'subject_sub_specializations' => $academic->subject_sub_specializations,
            'orcid_id' => $academic->orcid_id,
            'h_index' => $academic->h_index,
            'publications_count' => $academic->publications_count,
            'status' => $academic->status,
            'consent_status' => $academic->consent_status,
            'primary_email' => $academic->primary_email,
            'all_emails' => $academic->emails->pluck('email')->toArray(),
            'snapshot_timestamp' => now()->toIso8601String(),
        ];
    }

    /**
     * Build university snapshot.
     *
     * @param University|null $university
     * @return array|null
     */
    protected function buildUniversitySnapshot($university): ?array
    {
        if (!$university) {
            return null;
        }

        return [
            'id' => $university->id,
            'name' => $university->name,
            'country' => $university->country,
            'city' => $university->city,
            'region' => $university->region,
            'type' => $university->type,
            'status' => $university->status,
            'qs_world_ranking' => $university->qs_world_ranking,
            'the_world_ranking' => $university->the_world_ranking,
            'arwu_world_ranking' => $university->arwu_world_ranking,
            'website_url' => $university->website_url,
        ];
    }

    /**
     * Build survey context (country, regions, subjects at survey time).
     *
     * @param Academic $academic
     * @return array
     */
    protected function buildSurveyContext(Academic $academic): array
    {
        $countryCode = $academic->expertise_region;
        $countryName = academic_options('expertise_regions')[$countryCode] ?? $countryCode;

        return [
            'survey_country_code' => $countryCode,
            'survey_country_name' => $countryName,
            'regional_knowledge_main' => $academic->regional_knowledge_main,
            'regional_knowledge_main_label' => academic_options('regional_knowledge_main')[$academic->regional_knowledge_main] ?? $academic->regional_knowledge_main,
            'regional_knowledge_sub' => $academic->regional_knowledge_sub,
            'broad_subject_categories' => $academic->broad_subject_categories,
            'broad_subject_labels' => $this->getBroadSubjectLabels($academic->broad_subject_categories),
            'specific_subject_1' => $academic->specific_subject_1,
            'specific_subject_1_label' => academic_options('specific_subjects')[$academic->specific_subject_1] ?? $academic->specific_subject_1,
            'specific_subject_2' => $academic->specific_subject_2,
            'specific_subject_2_label' => academic_options('specific_subjects')[$academic->specific_subject_2] ?? $academic->specific_subject_2,
        ];
    }

    /**
     * Get labels for broad subject categories.
     *
     * @param array|null $categories
     * @return array
     */
    protected function getBroadSubjectLabels(?array $categories): array
    {
        if (!is_array($categories)) {
            return [];
        }

        $labels = [];
        foreach ($categories as $cat) {
            $labels[$cat] = academic_options('broad_subject_categories')[$cat] ?? $cat;
        }
        return $labels;
    }

    /**
     * Log university votes.
     *
     * @param SurveyResponseSnapshot $snapshot
     * @param array $universityNames Array of university names
     * @param string $voteCategory
     * @param string $voteType 'domestic' or 'international'
     * @param array $spotlightIds
     */
    protected function logUniversityVotes(
        SurveyResponseSnapshot $snapshot,
        array $universityNames,
        string $voteCategory,
        string $voteType,
        array $spotlightIds
    ): void {
        foreach ($universityNames as $index => $universityName) {
            if (empty($universityName)) {
                continue;
            }

            // Try to find matching university in database
            $university = University::where('name', $universityName)->first();

            SurveyUniversityVote::create([
                'survey_response_snapshot_id' => $snapshot->id,
                'university_id' => $university?->id,
                'university_name' => $universityName,
                'university_country' => $university?->country,
                'university_city' => $university?->city,
                'vote_category' => $voteCategory,
                'vote_type' => $voteType,
                'is_spotlight' => $university && in_array($university->id, $spotlightIds),
                'display_position' => $index + 1,
            ]);
        }
    }

    /**
     * Log displayed universities.
     *
     * @param SurveyResponseSnapshot $snapshot
     * @param array $universityNames Array of university names that were displayed
     * @param string $displayType 'domestic' or 'international'
     * @param array $votedNames Array of university names that were voted for
     * @param array $spotlightIds
     */
    protected function logDisplayedUniversities(
        SurveyResponseSnapshot $snapshot,
        array $universityNames,
        string $displayType,
        array $votedNames,
        array $spotlightIds
    ): void {
        foreach ($universityNames as $index => $universityName) {
            if (empty($universityName)) {
                continue;
            }

            // Find matching university in database
            $university = University::where('name', $universityName)->first();

            if ($university) {
                SurveyDisplayedUniversity::create([
                    'survey_response_snapshot_id' => $snapshot->id,
                    'university_id' => $university->id,
                    'university_name' => $university->name,
                    'university_country' => $university->country,
                    'display_type' => $displayType,
                    'display_position' => $index + 1,
                    'is_spotlight' => in_array($university->id, $spotlightIds),
                    'was_voted' => in_array($universityName, $votedNames),
                ]);
            }
        }
    }

    /**
     * Capture system audit data from current request.
     *
     * @return array
     */
    protected function captureSystemAuditData(): array
    {
        $request = request();
        
        return [
            'user_id' => Auth::id(),
            'submitted_by_type' => $this->determineSubmissionType(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'device_type' => $this->detectDeviceType($request->userAgent()),
            'session_id' => $request->session()->getId(),
            'referrer_url' => $request->headers->get('referer'),
            'browser_language' => $request->getPreferredLanguage(),
            'timezone' => config('app.timezone'), // Can be enhanced with client-side timezone
        ];
    }

    /**
     * Determine submission type based on current user.
     *
     * @return string
     */
    protected function determineSubmissionType(): string
    {
        if (!Auth::check()) {
            return 'system';
        }
        
        // If user is an admin or staff member, it's admin-assisted
        $user = Auth::user();
        if (in_array($user->role, ['super_admin', 'admin', 'staff'])) {
            return 'admin_assisted';
        }
        
        // Otherwise, it's the academic themselves
        return 'academic_self';
    }

    /**
     * Detect device type from user agent string.
     *
     * @param string|null $userAgent
     * @return string
     */
    protected function detectDeviceType(?string $userAgent): string
    {
        if (!$userAgent) {
            return 'unknown';
        }
        
        $userAgent = strtolower($userAgent);
        
        // Check for mobile devices
        $mobileKeywords = ['mobile', 'android', 'iphone', 'ipod', 'blackberry', 'windows phone'];
        foreach ($mobileKeywords as $keyword) {
            if (str_contains($userAgent, $keyword)) {
                return 'mobile';
            }
        }
        
        // Check for tablets
        $tabletKeywords = ['ipad', 'tablet', 'kindle', 'playbook', 'nexus 7', 'nexus 10'];
        foreach ($tabletKeywords as $keyword) {
            if (str_contains($userAgent, $keyword)) {
                return 'tablet';
            }
        }
        
        // Default to desktop
        return 'desktop';
    }
}

