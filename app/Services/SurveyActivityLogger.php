<?php

namespace App\Services;

use App\Models\Academic;
use App\Models\QsSurvey;
use App\Models\QsSurveyParticipation;
use App\Models\SurveyActivityLog;
use App\Models\ParticipationSurveyUrl;
use Illuminate\Support\Facades\Auth;

class SurveyActivityLogger
{
    /**
     * Log a survey activity.
     *
     * @param QsSurvey $survey
     * @param string $action
     * @param string $description
     * @param array $metadata
     * @param int|null $participantId
     * @return SurveyActivityLog
     */
    public function log(
        QsSurvey $survey,
        string $action,
        string $description,
        array $metadata = [],
        ?int $participantId = null
    ): SurveyActivityLog {
        return SurveyActivityLog::create([
            'qs_survey_id' => $survey->id,
            'user_id' => Auth::id(),
            'participant_id' => $participantId,
            'action' => $action,
            'description' => $description,
            'metadata' => $metadata,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    // =========================================================================
    // SURVEY MANAGEMENT
    // =========================================================================

    /**
     * Log survey creation.
     *
     * @param QsSurvey $survey
     * @return SurveyActivityLog
     */
    public function logSurveyCreated(QsSurvey $survey): SurveyActivityLog
    {
        return $this->log(
            $survey,
            'survey_created',
            "Survey created: {$survey->name}",
            [
                'survey_name' => $survey->name,
                'survey_type' => $survey->type,
                'survey_year' => $survey->year,
                'status' => $survey->status,
            ]
        );
    }

    /**
     * Log survey update.
     *
     * @param QsSurvey $survey
     * @param array $changes
     * @return SurveyActivityLog
     */
    public function logSurveyUpdated(QsSurvey $survey, array $changes): SurveyActivityLog
    {
        $changedFields = implode(', ', array_keys($changes));
        
        return $this->log(
            $survey,
            'survey_updated',
            "Survey updated: {$changedFields}",
            [
                'changes' => $changes,
                'changed_fields' => array_keys($changes),
            ]
        );
    }

    /**
     * Log survey deletion.
     *
     * @param QsSurvey $survey
     * @return SurveyActivityLog
     */
    public function logSurveyDeleted(QsSurvey $survey): SurveyActivityLog
    {
        return $this->log(
            $survey,
            'survey_deleted',
            "Survey deleted: {$survey->name}",
            [
                'survey_name' => $survey->name,
                'survey_type' => $survey->type,
                'survey_year' => $survey->year,
            ]
        );
    }

    /**
     * Log survey status change.
     *
     * @param QsSurvey $survey
     * @param string $oldStatus
     * @param string $newStatus
     * @return SurveyActivityLog
     */
    public function logSurveyStatusChanged(QsSurvey $survey, string $oldStatus, string $newStatus): SurveyActivityLog
    {
        return $this->log(
            $survey,
            'survey_status_changed',
            "Survey status changed from {$oldStatus} to {$newStatus}",
            [
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
            ]
        );
    }

    // =========================================================================
    // PARTICIPANT MANAGEMENT
    // =========================================================================

    /**
     * Log participants added.
     *
     * @param QsSurvey $survey
     * @param int $count
     * @param array $academicIds
     * @return SurveyActivityLog
     */
    public function logParticipantsAdded(QsSurvey $survey, int $count, array $academicIds = []): SurveyActivityLog
    {
        return $this->log(
            $survey,
            'participants_added',
            "{$count} participant(s) added to survey",
            [
                'count' => $count,
                'academic_ids' => $academicIds,
            ]
        );
    }

    /**
     * Log participant removed.
     *
     * @param QsSurvey $survey
     * @param QsSurveyParticipation $participation
     * @return SurveyActivityLog
     */
    public function logParticipantRemoved(QsSurvey $survey, QsSurveyParticipation $participation): SurveyActivityLog
    {
        $academic = $participation->participant;
        $name = $academic ? $academic->full_name : 'Unknown';
        
        return $this->log(
            $survey,
            'participant_removed',
            "Participant removed: {$name}",
            [
                'participant_id' => $participation->participant_id,
                'participant_name' => $name,
                'status' => $participation->status,
            ],
            $participation->participant_id
        );
    }

    /**
     * Log participant status changed.
     *
     * @param QsSurvey $survey
     * @param QsSurveyParticipation $participation
     * @param string $oldStatus
     * @param string $newStatus
     * @return SurveyActivityLog
     */
    public function logParticipantStatusChanged(
        QsSurvey $survey,
        QsSurveyParticipation $participation,
        string $oldStatus,
        string $newStatus
    ): SurveyActivityLog {
        $academic = $participation->participant;
        $name = $academic ? $academic->full_name : 'Unknown';
        
        return $this->log(
            $survey,
            'participant_status_changed',
            "Participant {$name} status changed from {$oldStatus} to {$newStatus}",
            [
                'participant_name' => $name,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
            ],
            $participation->participant_id
        );
    }

    /**
     * Log participant details updated.
     *
     * @param QsSurvey $survey
     * @param QsSurveyParticipation $participation
     * @param array $changes
     * @return SurveyActivityLog
     */
    public function logParticipantUpdated(
        QsSurvey $survey,
        QsSurveyParticipation $participation,
        array $changes
    ): SurveyActivityLog {
        $academic = $participation->participant;
        $name = $academic ? $academic->full_name : 'Unknown';
        
        return $this->log(
            $survey,
            'participant_updated',
            "Participant {$name} details updated",
            [
                'participant_name' => $name,
                'changes' => $changes,
            ],
            $participation->participant_id
        );
    }

    // =========================================================================
    // SURVEY URL MANAGEMENT
    // =========================================================================

    /**
     * Log survey URL added.
     *
     * @param QsSurvey $survey
     * @param QsSurveyParticipation $participation
     * @param ParticipationSurveyUrl $surveyUrl
     * @return SurveyActivityLog
     */
    public function logSurveyUrlAdded(
        QsSurvey $survey,
        QsSurveyParticipation $participation,
        ParticipationSurveyUrl $surveyUrl
    ): SurveyActivityLog {
        $academic = $participation->participant;
        $name = $academic ? $academic->full_name : 'Unknown';
        
        return $this->log(
            $survey,
            'survey_url_added',
            "Survey URL added for {$name}",
            [
                'participant_name' => $name,
                'url' => $surveyUrl->url,
                'status' => $surveyUrl->status,
                'sequence' => $surveyUrl->sequence,
            ],
            $participation->participant_id
        );
    }

    /**
     * Log survey URL updated.
     *
     * @param QsSurvey $survey
     * @param QsSurveyParticipation $participation
     * @param ParticipationSurveyUrl $surveyUrl
     * @param array $changes
     * @return SurveyActivityLog
     */
    public function logSurveyUrlUpdated(
        QsSurvey $survey,
        QsSurveyParticipation $participation,
        ParticipationSurveyUrl $surveyUrl,
        array $changes
    ): SurveyActivityLog {
        $academic = $participation->participant;
        $name = $academic ? $academic->full_name : 'Unknown';
        
        return $this->log(
            $survey,
            'survey_url_updated',
            "Survey URL updated for {$name}",
            [
                'participant_name' => $name,
                'url' => $surveyUrl->url,
                'changes' => $changes,
            ],
            $participation->participant_id
        );
    }

    /**
     * Log survey URL deleted.
     *
     * @param QsSurvey $survey
     * @param QsSurveyParticipation $participation
     * @param string $url
     * @return SurveyActivityLog
     */
    public function logSurveyUrlDeleted(
        QsSurvey $survey,
        QsSurveyParticipation $participation,
        string $url
    ): SurveyActivityLog {
        $academic = $participation->participant;
        $name = $academic ? $academic->full_name : 'Unknown';
        
        return $this->log(
            $survey,
            'survey_url_deleted',
            "Survey URL deleted for {$name}",
            [
                'participant_name' => $name,
                'url' => $url,
            ],
            $participation->participant_id
        );
    }

    /**
     * Log duplicate URL detected.
     *
     * @param QsSurvey $survey
     * @param string $url
     * @param string $existingParticipantName
     * @param string $attemptedParticipantName
     * @return SurveyActivityLog
     */
    public function logDuplicateUrlDetected(
        QsSurvey $survey,
        string $url,
        string $existingParticipantName,
        string $attemptedParticipantName
    ): SurveyActivityLog {
        return $this->log(
            $survey,
            'duplicate_url_detected',
            "Duplicate URL detected - Already assigned to {$existingParticipantName}",
            [
                'url' => $url,
                'existing_participant' => $existingParticipantName,
                'attempted_participant' => $attemptedParticipantName,
            ]
        );
    }

    // =========================================================================
    // SURVEY EXECUTION
    // =========================================================================

    /**
     * Log survey started.
     *
     * @param QsSurvey $survey
     * @param Academic $academic
     * @param string|null $ipAddress
     * @return SurveyActivityLog
     */
    public function logSurveyStarted(QsSurvey $survey, Academic $academic, ?string $ipAddress = null): SurveyActivityLog
    {
        return $this->log(
            $survey,
            'survey_started',
            "{$academic->full_name} started survey",
            [
                'participant_name' => $academic->full_name,
                'participant_email' => $academic->primary_email,
                'ip_address' => $ipAddress,
            ],
            $academic->id
        );
    }

    /**
     * Log survey completed.
     *
     * @param QsSurvey $survey
     * @param QsSurveyParticipation $participation
     * @return SurveyActivityLog
     */
    public function logSurveyCompleted(QsSurvey $survey, QsSurveyParticipation $participation): SurveyActivityLog
    {
        $academic = $participation->participant;
        $name = $academic ? $academic->full_name : 'Unknown';
        
        return $this->log(
            $survey,
            'survey_completed',
            "{$name} completed survey",
            [
                'participant_name' => $name,
                'duration_seconds' => $participation->total_duration_seconds,
                'completed_at' => $participation->completed_at?->toIso8601String(),
            ],
            $participation->participant_id
        );
    }

    /**
     * Log IP address check.
     *
     * @param QsSurvey $survey
     * @param string $ipAddress
     * @param bool $isUsed
     * @param string|null $usedByParticipant
     * @return SurveyActivityLog
     */
    public function logIpCheckPerformed(
        QsSurvey $survey,
        string $ipAddress,
        bool $isUsed,
        ?string $usedByParticipant = null
    ): SurveyActivityLog {
        $description = $isUsed
            ? "IP address checked: {$ipAddress} - Already used by {$usedByParticipant}"
            : "IP address checked: {$ipAddress} - Available";
        
        return $this->log(
            $survey,
            'ip_check_performed',
            $description,
            [
                'ip_address' => $ipAddress,
                'is_used' => $isUsed,
                'used_by_participant' => $usedByParticipant,
            ]
        );
    }

    /**
     * Log IP warning shown.
     *
     * @param QsSurvey $survey
     * @param string $ipAddress
     * @param string $usedByParticipant
     * @param bool $confirmed
     * @return SurveyActivityLog
     */
    public function logIpWarningShown(
        QsSurvey $survey,
        string $ipAddress,
        string $usedByParticipant,
        bool $confirmed
    ): SurveyActivityLog {
        $action = $confirmed ? 'confirmed and proceeded' : 'shown';
        
        return $this->log(
            $survey,
            'ip_warning_shown',
            "IP already used warning {$action} for {$ipAddress}",
            [
                'ip_address' => $ipAddress,
                'used_by_participant' => $usedByParticipant,
                'confirmed' => $confirmed,
            ]
        );
    }

    // =========================================================================
    // EMAIL SEARCH & LEGACY IMPORT
    // =========================================================================

    /**
     * Log email search performed.
     *
     * @param QsSurvey $survey
     * @param string $email
     * @param bool $found
     * @param string|null $source
     * @return SurveyActivityLog
     */
    public function logEmailSearchPerformed(
        QsSurvey $survey,
        string $email,
        bool $found,
        ?string $source = null
    ): SurveyActivityLog {
        $description = $found
            ? "Email search: {$email} - Found in {$source}"
            : "Email search: {$email} - Not found";
        
        return $this->log(
            $survey,
            'email_search_performed',
            $description,
            [
                'email' => $email,
                'found' => $found,
                'source' => $source,
            ]
        );
    }

    /**
     * Log legacy data imported.
     *
     * @param QsSurvey $survey
     * @param string $email
     * @param int $academicId
     * @param bool $universityCreated
     * @param int|null $universityId
     * @return SurveyActivityLog
     */
    public function logLegacyDataImported(
        QsSurvey $survey,
        string $email,
        int $academicId,
        bool $universityCreated,
        ?int $universityId = null
    ): SurveyActivityLog {
        return $this->log(
            $survey,
            'legacy_data_imported',
            "Legacy data imported for {$email}",
            [
                'email' => $email,
                'academic_id' => $academicId,
                'university_created' => $universityCreated,
                'university_id' => $universityId,
            ],
            $academicId
        );
    }
}










































