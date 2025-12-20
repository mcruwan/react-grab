# QS Academic Profile - Field Analysis

## Document Purpose

This document analyzes the academic profile fields in the system to identify:
1. **Required Fields** - Directly used by the QS Academic Survey
2. **Internal Fields** - System operational/management fields
3. **Extra Fields** - Not used by the survey (may be redundant or for other purposes)

---

## Executive Summary

| Category | Count | Status |
|----------|-------|--------|
| **Survey-Required Fields** | 26 | ✅ Essential for survey completion |
| **Internal/Operational Fields** | 7 | ✅ Essential for system management |
| **Extra Profile Fields** | 14 | ⚠️ Review for potential removal |
| **Legacy Fields** | 1 | 🔴 Should be deprecated |
| **Total Fields** | 48 | - |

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

### Category 3: Extra Profile Fields (14 fields) ⚠️

These fields are NOT used by the QS Academic Survey. Review for potential removal or repurposing.

| Field | Current Purpose | Survey Equivalent | Recommendation |
|-------|-----------------|-------------------|----------------|
| `title` | Honorific (Mr, Mrs, Prof, Dr) | Not asked in survey | ⚠️ **REVIEW** - Nice to have but not essential |
| `expertise_region` | Region of expertise | `regional_knowledge_main` covers this | 🔴 **REDUNDANT** - Remove or merge |
| `phone_number` | Contact number | Not asked in survey | ⚠️ **REVIEW** - Useful for contact but not survey |
| `preferred_language` | Language preference | Not asked in survey | ⚠️ **REVIEW** - Could be useful for multi-language surveys |
| `profile_photo` | Profile image | Not asked in survey | 🔴 **REMOVE** - Not needed for surveys |
| `academic_rank` | Internal rank classification | `job_classification` is used | 🔴 **REDUNDANT** - Survey uses job_classification |
| `location` | Physical location | `country` + `state_province` covers this | 🔴 **REDUNDANT** - Remove |
| `specialized_in` | Free-text specialization | `subject_sub_specializations` covers this | 🔴 **REDUNDANT** - Remove |
| `research` | Boolean - involved in research | Not asked in survey | ⚠️ **REVIEW** - Could be useful for auto-generation logic |
| `teaching` | Boolean - involved in teaching | Not asked in survey | ⚠️ **REVIEW** - Could be useful for auto-generation logic |
| `administration` | Boolean - involved in admin | Not asked in survey | ⚠️ **REVIEW** - Could be useful for auto-generation logic |
| `other` | Boolean - other role | Not asked in survey | ⚠️ **REVIEW** - Could be useful for auto-generation logic |
| `website_url` | Personal/university website | Not asked in survey | 🔴 **REMOVE** - Not needed for surveys |
| `linkedin_url` | LinkedIn profile | Not asked in survey | 🔴 **REMOVE** - Not needed for surveys |
| `publications_count` | Number of publications | Not asked in survey | 🔴 **REMOVE** - Not needed for surveys |
| `h_index` | H-index metric | Not asked in survey | 🔴 **REMOVE** - Not needed for surveys |
| `influenced_decision` | Text about influence | Not asked in survey | 🔴 **REMOVE** - Unclear purpose |

---

### Category 4: Legacy Fields (1 field) 🔴

| Field | Issue | Recommendation |
|-------|-------|----------------|
| `social_engagement` | Single field replaced by 6 individual fields | 🔴 **DEPRECATE** - Keep for migration, remove after data migrated |

---

## Recommendations

### High Priority - Remove Redundant Fields

| Field | Reason | Action |
|-------|--------|--------|
| `expertise_region` | Duplicates `regional_knowledge_main` | Remove after verifying no usage |
| `academic_rank` | Survey uses `job_classification` | Remove after verifying no usage |
| `location` | Country/state_province covers this | Remove after verifying no usage |
| `specialized_in` | `subject_sub_specializations` covers this | Remove after verifying no usage |

### Medium Priority - Remove Unused Fields

| Field | Reason | Action |
|-------|--------|--------|
| `profile_photo` | Not needed for surveys | Remove if no other use case |
| `website_url` | Not needed for surveys | Remove if no other use case |
| `linkedin_url` | Not needed for surveys | Remove if no other use case |
| `publications_count` | Not needed for surveys | Remove if no other use case |
| `h_index` | Not needed for surveys | Remove if no other use case |
| `influenced_decision` | Unclear purpose, not in survey | Remove if no other use case |

### Low Priority - Keep for Enhanced Functionality

| Field | Reason | Action |
|-------|--------|--------|
| `title` | Nice to have for formal communications | Keep but mark as optional |
| `phone_number` | Useful for contact outside email | Keep but mark as optional |
| `preferred_language` | Useful for multi-language support | Keep but mark as optional |
| `research`, `teaching`, `administration`, `other` | Used in auto-generation logic for Page 6 | **KEEP** - Essential for Influence Factor auto-generation |

### Deprecation - Legacy Fields

| Field | Reason | Action |
|-------|--------|--------|
| `social_engagement` | Replaced by 6 individual fields | Mark deprecated, migrate data, then remove |

---

## Field Comparison Summary

### What Survey Actually Needs vs What We Have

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

EXTRA FIELDS (Not in Survey)
├─ title                         ────► ⚠️ Review
├─ expertise_region              ────► 🔴 Redundant (regional_knowledge_main)
├─ phone_number                  ────► ⚠️ Review
├─ preferred_language            ────► ⚠️ Review
├─ profile_photo                 ────► 🔴 Remove
├─ academic_rank                 ────► 🔴 Redundant (job_classification)
├─ location                      ────► 🔴 Redundant (country/state)
├─ specialized_in                ────► 🔴 Redundant (subject_sub_specializations)
├─ research                      ────► ✅ Keep (auto-generation)
├─ teaching                      ────► ✅ Keep (auto-generation)
├─ administration                ────► ⚠️ Review
├─ other                         ────► ⚠️ Review
├─ website_url                   ────► 🔴 Remove
├─ linkedin_url                  ────► 🔴 Remove
├─ publications_count            ────► 🔴 Remove
├─ h_index                       ────► 🔴 Remove
├─ influenced_decision           ────► 🔴 Remove
└─ social_engagement             ────► 🔴 Deprecate (replaced by 6 fields)
```

---

## Next Steps

1. **Verify Field Usage** - Before removing any fields, verify they are not used elsewhere in the system (controllers, views, reports, exports)

2. **Create Migration Plan** - For fields to be removed, create a migration strategy:
   - Backup data
   - Remove from forms/views
   - Remove from model $fillable
   - Create migration to drop columns

3. **Update Forms** - Remove extra fields from `form-fields.blade.php` to simplify data entry

4. **Update Show Views** - Remove extra fields from `show.blade.php`

5. **Deprecate Legacy Field** - Mark `social_engagement` as deprecated and plan data migration to the 6 individual fields

---

## Conclusion

The academic profile currently has **14 extra fields** that are not used by the QS Academic Survey. Of these:

- **6 fields** are clearly redundant and should be removed
- **5 fields** could be removed but need verification of other use cases
- **3 fields** (research, teaching, administration) should be kept for auto-generation logic

Removing these extra fields would:
- Simplify the data entry form
- Reduce operator workload
- Focus on survey-essential data only
- Improve data quality by eliminating redundant information

