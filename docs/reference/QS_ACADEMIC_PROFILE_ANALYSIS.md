# QS Academic Profile - Field Analysis

## Document Purpose

This document analyzes the academic profile fields in the system to identify:
1. **Required Fields** - Directly used by the QS Academic Survey
2. **Internal Fields** - System operational/management fields
3. **Extra Fields** - Not used by the survey (may be redundant or for other purposes)

---

## Implementation Status

> **UPDATE (2024-12-20):** 16 extra fields have been removed from the academics table. The profile is now streamlined for QS survey completion.

| Action | Status |
|--------|--------|
| Analysis completed | ✅ Done |
| Extra fields removed from model | ✅ Done |
| Form views updated | ✅ Done |
| Show views updated | ✅ Done |
| Database migration executed | ✅ Done |
| **Total fields removed** | **16** |

---

## Executive Summary

| Category | Count | Status |
|----------|-------|--------|
| **Survey-Required Fields** | 28 | ✅ Essential for survey completion |
| **Internal/Operational Fields** | 7 | ✅ Essential for system management |
| **Extra Profile Fields** | 0 | ✅ Removed (16 fields deleted) |
| **Legacy Fields** | 0 | ✅ Removed |
| **Total Fields** | 35 | Optimized for survey |

---

## Detailed Field Analysis

### Category 1: Survey-Required Fields (26 fields)

These fields map directly to QS Academic Survey questions and are essential.

| Field | Survey Page | Survey Question | Status |
|-------|-------------|-----------------|--------|
| `given_name` | Page 1 | Given Name | ✅ Required |
| `family_name` | Page 1 | Family Name | ✅ Required |
| `emails` (table) | Page 1 | Email Address | ✅ Required |
| `department` | Page 1 | Department | ✅ Required |
| `job_title` | Page 1 | Job Title | ✅ Required |
| `orcid_id` | Page 1 | ORCID iD | ✅ Optional |
| `gender` | Page 1 | Gender | ✅ Optional |
| `job_classification` | Page 1 | Job Classification | ✅ Required |
| `country` | Page 1 | Country/Territory | ✅ Required |
| `state_province` | Page 1 | State/Province (USA/China) | ✅ Conditional |
| `university_id` | Page 1 | Your Institution | ✅ Required |
| `years_in_academia` | Page 1 | Number of years in academia | ✅ Optional |
| `regional_knowledge_main` | Page 2 | Regional Knowledge (Main) | ✅ Required |
| `regional_knowledge_sub` | Page 2 | Regional Knowledge (Sub) | ✅ Optional |
| `broad_subject_categories` | Page 2 | Broad Subject Categories (max 2) | ✅ Required |
| `specific_subject_1` | Page 3 | Specific Subjects (1st) | ✅ Required |
| `specific_subject_2` | Page 3 | Specific Subjects (2nd) | ✅ Optional |
| `subject_sub_specializations` | Page 3 | Sub-specializations (conditional) | ✅ Conditional |
| `education_level_focus` | Page 9 | Education Level Focus | ✅ Required |
| `social_climate_impact` | Page 10A | Climate change statement | ✅ Required |
| `social_disability_support` | Page 10A | Disability support statement | ✅ Required |
| `social_lgbt_equality` | Page 10A | LGBT+ equality statement | ✅ Required |
| `social_gender_equality` | Page 10A | Gender equality statement | ✅ Required |
| `social_ethical_conduct` | Page 10A | Ethical conduct statement | ✅ Required |
| `social_positive_impact` | Page 10A | Positive impact statement | ✅ Required |
| `contact_pref_insights` | Page 12 | Receive QS insights | ✅ Optional |
| `contact_pref_research` | Page 12 | Be contacted for research | ✅ Optional |
| `contact_pref_future_surveys` | Page 13 | Participate in future surveys | ✅ Optional |
| `optional_section_online_learning` | Page 11 | Online Learning section | ✅ Optional |
| `optional_section_student_flow` | Page 11 | Student flow section | ✅ Optional |
| `optional_section_student_experience` | Page 11 | Student experience section | ✅ Optional |

---

### Category 2: Internal/Operational Fields (7 fields)

These fields are NOT part of the survey but are essential for system management.

| Field | Purpose | Status |
|-------|---------|--------|
| `status` | Academic profile status (draft, active, inactive, do_not_contact) | ✅ Essential |
| `source_recruitment_method` | How the academic was sourced | ✅ Essential |
| `consent_status` | GDPR/privacy consent tracking | ✅ Essential |
| `last_contacted_date` | Contact history tracking | ✅ Essential |
| `survey_participation_count` | Number of surveys completed | ✅ Essential |
| `notes` | Internal notes about the academic | ✅ Essential |
| `deleted_at` | Soft delete timestamp | ✅ Essential |

---

### Category 3: Removed Fields (16 fields) ✅

> **COMPLETED:** These fields have been removed from the database on 2024-12-20.

| Field | Reason for Removal | Status |
|-------|-------------------|--------|
| `title` | Not in survey | ✅ REMOVED |
| `expertise_region` | Redundant with `regional_knowledge_main` | ✅ REMOVED |
| `phone_number` | Not in survey | ✅ REMOVED |
| `preferred_language` | Not in survey | ✅ REMOVED |
| `profile_photo` | Not in survey | ✅ REMOVED |
| `academic_rank` | Redundant with `job_classification` | ✅ REMOVED |
| `location` | Redundant with `country` + `state_province` | ✅ REMOVED |
| `specialized_in` | Redundant with `subject_sub_specializations` | ✅ REMOVED |
| `administration` | Not in survey | ✅ REMOVED |
| `other` | Not in survey | ✅ REMOVED |
| `website_url` | Not in survey | ✅ REMOVED |
| `linkedin_url` | Not in survey | ✅ REMOVED |
| `publications_count` | Not in survey | ✅ REMOVED |
| `h_index` | Not in survey | ✅ REMOVED |
| `influenced_decision` | Not in survey | ✅ REMOVED |
| `social_engagement` | Legacy field replaced by 6 individual fields | ✅ REMOVED |

### Retained Fields (for auto-generation)

| Field | Reason | Status |
|-------|--------|--------|
| `research` | Used for Page 6 Influence Factor auto-generation | ✅ KEPT |
| `teaching` | Used for Page 6 Influence Factor auto-generation | ✅ KEPT |

---

## Implementation Summary

### Migration Executed

**File:** `2025_12_20_134821_remove_extra_fields_from_academics_table.php`

The following changes were made:
1. **Model Updated:** Removed 16 fields from `$fillable` and `$casts` arrays
2. **Form View Updated:** Removed input fields from `form-fields.blade.php`
3. **Show View Updated:** Removed display fields from `show.blade.php`
4. **Index View Updated:** Removed filter options and display fields
5. **Database Updated:** Dropped 16 columns from `academics` table

---

## Current Field Mapping (Post-Cleanup)

### Survey Requirements → System Implementation

```
SURVEY REQUIREMENTS                    SYSTEM IMPLEMENTATION
==================                     =====================

Page 1: Personal Details
├─ Given Name                    ────► given_name ✓
├─ Family Name                   ────► family_name ✓
├─ Email                         ────► emails (table) ✓
├─ Department                    ────► department ✓
├─ Job Title                     ────► job_title ✓
├─ ORCID iD                      ────► orcid_id ✓
├─ Gender                        ────► gender ✓
├─ Job Classification            ────► job_classification ✓
├─ Country                       ────► country ✓
├─ State/Province (conditional)  ────► state_province ✓
├─ Institution                   ────► university_id ✓
└─ Years in Academia             ────► years_in_academia ✓

Page 2: Knowledge Specification
├─ Regional Knowledge (Main)     ────► regional_knowledge_main ✓
├─ Regional Knowledge (Sub)      ────► regional_knowledge_sub ✓
└─ Broad Subject Categories      ────► broad_subject_categories ✓

Page 3: Specific Subjects
├─ Specific Subject 1            ────► specific_subject_1 ✓
├─ Specific Subject 2            ────► specific_subject_2 ✓
└─ Sub-specializations           ────► subject_sub_specializations ✓

Page 6: Influence Factors (Auto-generated)
├─ Research-related ratings      ────► Uses research boolean ✓
└─ Teaching-related ratings      ────► Uses teaching boolean ✓

Page 9: Education Level
└─ Education Level Focus         ────► education_level_focus ✓

Page 10A: Social Engagement
├─ Climate Impact                ────► social_climate_impact ✓
├─ Disability Support            ────► social_disability_support ✓
├─ LGBT+ Equality                ────► social_lgbt_equality ✓
├─ Gender Equality               ────► social_gender_equality ✓
├─ Ethical Conduct               ────► social_ethical_conduct ✓
└─ Positive Impact               ────► social_positive_impact ✓

Pages 11-13: Preferences
├─ Contact: Insights             ────► contact_pref_insights ✓
├─ Contact: Research             ────► contact_pref_research ✓
├─ Contact: Future Surveys       ────► contact_pref_future_surveys ✓
├─ Optional: Online Learning     ────► optional_section_online_learning ✓
├─ Optional: Student Flow        ────► optional_section_student_flow ✓
└─ Optional: Student Experience  ────► optional_section_student_experience ✓

Internal/Operational Fields
├─ status                        ────► Profile management ✓
├─ source_recruitment_method     ────► Sourcing tracking ✓
├─ consent_status                ────► GDPR compliance ✓
├─ last_contacted_date           ────► Contact tracking ✓
├─ survey_participation_count    ────► Survey tracking ✓
└─ notes                         ────► Internal notes ✓
```

---

## Conclusion

The academic profile has been **optimized for QS survey completion**:

- **16 extra fields removed** - Eliminates data entry burden
- **35 fields remaining** - All essential for survey or system management
- **100% survey coverage** - All QS survey fields are captured
- **Simplified data entry** - Operators only enter survey-relevant data

The profile now contains only fields that are:
1. Required by the QS Academic Survey
2. Essential for system management
3. Used for auto-generation logic (research, teaching)

