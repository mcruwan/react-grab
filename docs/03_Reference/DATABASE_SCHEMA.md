# Database Schema Reference

> Complete table definitions for SS Data.

---

## Primary Tables

### universities

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `name` | varchar(255) | No | Institution name |
| `country` | varchar(100) | Yes | Country name |
| `city` | varchar(100) | Yes | City |
| `established_year` | int | Yes | Year founded |
| `website_url` | varchar(255) | Yes | Official website |
| `type` | varchar(50) | Yes | Public/Private/etc |
| `status` | varchar(50) | No | active/inactive |
| `data_source` | varchar(50) | Yes | manual/import/ai |
| `total_students` | int | Yes | Student count |
| `total_faculty` | int | Yes | Faculty count |
| `international_students_count` | int | Yes | Intl students |
| `international_faculty_count` | int | Yes | Intl faculty |
| `research_output` | varchar(255) | Yes | Research level |
| `subject_strengths` | text | Yes | Subject areas |
| `description` | text | Yes | Description |
| `data_completeness` | enum | No | minimal/basic/partial/complete |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |
| `deleted_at` | timestamp | Yes | Soft delete |

**Indexes**: `name` (fulltext), `country`, `status`, `data_completeness`

---

### academics

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `university_id` | bigint | Yes | FK to universities |
| `given_name` | varchar(100) | No | First name |
| `family_name` | varchar(100) | No | Last name |
| `gender` | varchar(20) | Yes | Gender |
| `country` | varchar(10) | Yes | Country code |
| `state_province` | varchar(100) | Yes | State (USA/China) |
| `department` | varchar(255) | Yes | Department |
| `job_title` | varchar(255) | Yes | Position title |
| `job_classification` | varchar(100) | Yes | Classification |
| `academic_rank` | varchar(100) | Yes | Rank |
| `years_in_academia` | int | Yes | Experience |
| `education_level_focus` | varchar(50) | Yes | Undergrad/Postgrad |
| `regional_knowledge_main` | varchar(100) | Yes | Main region |
| `regional_knowledge_sub` | varchar(100) | Yes | Sub-region |
| `broad_subject_categories` | json | Yes | Array of categories |
| `specific_subject_1` | varchar(100) | Yes | Primary subject |
| `specific_subject_2` | varchar(100) | Yes | Secondary subject |
| `research` | boolean | Yes | Active researcher |
| `teaching` | boolean | Yes | Active teacher |
| `h_index` | int | Yes | H-index score |
| `publications_count` | int | Yes | Publication count |
| `status` | varchar(50) | Yes | Status |
| `consent_status` | varchar(50) | Yes | Consent |
| `source_recruitment_method` | varchar(50) | Yes | manual/ai_generated |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |
| `deleted_at` | timestamp | Yes | Soft delete |

**Foreign Keys**: `university_id` → `universities.id`

---

### academic_emails

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `academic_id` | bigint | No | FK to academics |
| `email` | varchar(255) | No | Email address |
| `status` | varchar(50) | No | active/inactive/bounced |
| `verified_at` | timestamp | Yes | Verification time |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |
| `deleted_at` | timestamp | Yes | Soft delete |

**Unique**: `email`  
**Foreign Keys**: `academic_id` → `academics.id`

---

### employers

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `name` | varchar(255) | No | Company name |
| `website_url` | varchar(255) | Yes | Website |
| `organization_size` | varchar(50) | Yes | Size category |
| `main_industry` | varchar(100) | Yes | Industry |
| `country` | varchar(10) | Yes | Country code |
| `status` | varchar(50) | Yes | Status |
| `notes` | text | Yes | Notes |
| `source_recruitment_method` | varchar(50) | Yes | Source |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |
| `deleted_at` | timestamp | Yes | Soft delete |

---

### employer_contacts

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `employer_id` | bigint | No | FK to employers |
| `given_name` | varchar(100) | No | First name |
| `family_name` | varchar(100) | No | Last name |
| `email` | varchar(255) | Yes | Primary email |
| `role_category` | varchar(100) | Yes | Role type |
| `linkedin_url` | varchar(255) | Yes | LinkedIn |
| `country` | varchar(10) | Yes | Auto from employer |
| `gender` | varchar(20) | Yes | Gender |
| `highest_education` | varchar(100) | Yes | Education level |
| `graduated_from_university_id` | bigint | Yes | FK to universities |
| `manages_staff` | boolean | Yes | Has reports |
| `hiring_decision_levels` | json | Yes | Array |
| `recruitment_regions` | json | Yes | Array |
| `preferred_disciplines` | json | Yes | Array |
| `hiring_functions` | json | Yes | Array |
| `occupational_categories` | json | Yes | Array |
| `status` | varchar(50) | Yes | Status |
| `consent_status` | varchar(50) | Yes | Consent |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |
| `deleted_at` | timestamp | Yes | Soft delete |

**Foreign Keys**: `employer_id` → `employers.id`

---

## Survey Tables

### qs_surveys

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `name` | varchar(255) | No | Campaign name |
| `survey_type` | varchar(50) | No | academic/employer |
| `year` | int | No | Survey year |
| `status` | varchar(50) | No | draft/active/closed |
| `start_date` | date | Yes | Start date |
| `end_date` | date | Yes | End date |
| `description` | text | Yes | Description |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |

---

### qs_survey_participations

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `qs_survey_id` | bigint | No | FK to qs_surveys |
| `participant_type` | varchar(255) | No | Polymorphic type |
| `participant_id` | bigint | No | Polymorphic ID |
| `academic_email_id` | bigint | Yes | FK to academic_emails |
| `status` | varchar(50) | No | pending/in_progress/completed |
| `current_page` | int | No | Current wizard page |
| `voting_data` | json | Yes | In-progress data |
| `ip_address` | varchar(45) | Yes | Respondent IP |
| `user_agent` | text | Yes | Browser info |
| `device_type` | varchar(50) | Yes | Device category |
| `session_id` | varchar(255) | Yes | Session ID |
| `started_at` | timestamp | Yes | Start time |
| `completed_at` | timestamp | Yes | Completion time |
| `total_duration_seconds` | int | Yes | Duration |
| `conducted_by_user_id` | bigint | Yes | FK to users |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |

**Foreign Keys**: `qs_survey_id` → `qs_surveys.id`, `conducted_by_user_id` → `users.id`

---

### participation_survey_urls

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `qs_survey_participation_id` | bigint | No | FK |
| `url` | varchar(255) | No | Unique URL |
| `sequence` | int | No | Version number |
| `status` | varchar(50) | No | active/used/broken/expired |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |

---

### survey_response_snapshots

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `qs_survey_participation_id` | bigint | No | FK |
| `page_number` | int | No | Page number |
| `snapshot_data` | json | No | Complete state |
| `created_at` | timestamp | Yes | |

---

## Planning Tables

### qs_plans

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `qs_survey_id` | bigint | No | FK to qs_surveys |
| `name` | varchar(255) | No | Plan name |
| `status` | varchar(50) | No | draft/active/completed |
| `description` | text | Yes | Description |
| `notes` | text | Yes | Notes |
| `copied_from_id` | bigint | Yes | FK to qs_plans |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |

---

### qs_plan_regions

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `qs_plan_id` | bigint | No | FK to qs_plans |
| `region_slug` | varchar(100) | No | Region identifier |
| `region_name` | varchar(255) | No | Display name |
| `target_quota` | int | No | Target responses |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |

---

### qs_plan_countries

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `qs_plan_id` | bigint | No | FK to qs_plans |
| `qs_plan_region_id` | bigint | No | FK to qs_plan_regions |
| `country_code` | varchar(10) | No | Country code |
| `target_quota` | int | No | Target responses |
| `is_accepted` | boolean | No | Suggestion accepted |
| `notes` | text | Yes | Notes |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |

---

### qs_plan_universities

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `qs_plan_id` | bigint | No | FK to qs_plans |
| `qs_plan_country_id` | bigint | No | FK to qs_plan_countries |
| `university_id` | bigint | No | FK to universities |
| `is_preselected` | boolean | No | Pre-selected flag |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |

---

## Ranking Tables

### university_rankings

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `university_id` | bigint | No | FK to universities |
| `ranking_provider_id` | bigint | No | FK to ranking_providers |
| `year` | int | No | Ranking year |
| `world_ranking` | int | Yes | Global rank |
| `regional_ranking` | int | Yes | Regional rank |
| `overall_score` | decimal | Yes | Overall score |
| `metrics_data` | json | Yes | Provider-specific metrics |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |

---

### ranking_providers

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `code` | varchar(50) | No | qs/the/arwu |
| `name` | varchar(255) | No | Display name |
| `metrics_config` | json | Yes | Metrics definition |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |

---

## Spotlight Tables

### spotlight_universities

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `qs_survey_id` | bigint | No | FK to qs_surveys |
| `university_id` | bigint | No | FK to universities |
| `participant_type` | varchar(50) | No | academic/employer/both |
| `target_exposures` | int | No | Quota |
| `current_exposures` | int | No | Current count |
| `status` | varchar(50) | No | active/paused/completed |
| `priority` | int | Yes | Display priority |
| `notes` | text | Yes | Notes |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |

---

### spotlight_exposure_logs

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `spotlight_university_id` | bigint | No | FK |
| `participant_type` | varchar(255) | No | Polymorphic type |
| `participant_id` | bigint | No | Polymorphic ID |
| `shown_as` | varchar(50) | No | domestic/international |
| `was_selected` | boolean | Yes | Did vote for it |
| `created_at` | timestamp | Yes | |

---

## Configuration Tables

### app_settings

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `key` | varchar(255) | No | Setting key |
| `value` | text | Yes | Setting value |
| `type` | varchar(50) | No | string/boolean/json/encrypted |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |

**Unique**: `key`

---

### person_names

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `given_name` | varchar(100) | No | First name |
| `family_name` | varchar(100) | Yes | Last name |
| `country_code` | varchar(10) | No | Country |
| `gender` | varchar(20) | No | male/female/unisex |
| `source` | varchar(50) | No | manual/csv_import/ai_generated |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |

---

### ai_prompts

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `key` | varchar(255) | No | Unique key |
| `name` | varchar(255) | No | Display name |
| `description` | text | Yes | Description |
| `ai_prompt_category_id` | bigint | Yes | FK |
| `default_model_id` | varchar(255) | Yes | AI model |
| `system_message` | text | Yes | System prompt |
| `user_prompt` | text | No | User prompt |
| `variables` | json | Yes | Variable definitions |
| `usage_location` | varchar(255) | Yes | Where used |
| `is_active` | boolean | No | Active flag |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |

---

## Logging Tables

### activity_logs

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `user_id` | bigint | Yes | FK to users |
| `subject_type` | varchar(255) | No | Polymorphic type |
| `subject_id` | bigint | No | Polymorphic ID |
| `action` | varchar(50) | No | created/updated/deleted |
| `old_values` | json | Yes | Previous state |
| `new_values` | json | Yes | New state |
| `ip_address` | varchar(45) | Yes | IP address |
| `user_agent` | text | Yes | Browser info |
| `created_at` | timestamp | Yes | |

---

### users

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `name` | varchar(255) | No | Display name |
| `email` | varchar(255) | No | Login email |
| `email_verified_at` | timestamp | Yes | Verification |
| `password` | varchar(255) | No | Hashed password |
| `role` | varchar(50) | No | super_admin/admin/manager |
| `remember_token` | varchar(100) | Yes | Remember me |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |

**Unique**: `email`

---

## Option Tables (Standard Structure)

All option tables follow this pattern:

| Column | Type | Nullable | Description |
|--------|------|----------|-------------|
| `id` | bigint | No | Primary key |
| `slug` or `code` | varchar(100) | No | Unique identifier |
| `name` | varchar(255) | No | Display name |
| `sort_order` | int | No | Display order |
| `is_active` | boolean | No | Active flag |
| `created_at` | timestamp | Yes | |
| `updated_at` | timestamp | Yes | |
| `deleted_at` | timestamp | Yes | Soft delete |

**Option Tables**:
- `countries`, `regions`, `languages`
- `academic_ranks`, `academic_statuses`, `job_classifications`
- `subject_categories`, `subjects`, `subject_sub_specializations`
- `university_types`, `university_statuses`, `university_data_sources`
- `consent_statuses`, `email_statuses`
- `industries`, `organization_sizes`, `hiring_decision_levels`
- `recruitment_regions`, `hiring_functions`, `occupational_categories`
- `education_levels`, `graduate_business_programs`
- `titles`, `genders`, `social_engagement_options`

---

## Pivot Tables

### university_subjects

| Column | Type | Description |
|--------|------|-------------|
| `university_id` | bigint | FK to universities |
| `subject_id` | bigint | FK to subjects |
| `strength` | varchar(50) | strong/moderate/emerging |
| `source` | varchar(50) | manual/ai |
| `confidence` | decimal | 0.0-1.0 |
| `created_at` | timestamp | |
| `updated_at` | timestamp | |

---

## Migration Count

Total migrations: ~110 files in `database/migrations/`
