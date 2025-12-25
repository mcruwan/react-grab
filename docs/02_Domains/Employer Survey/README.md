# Employers Domain

## Overview
This domain manages Employer contacts and their engagement in the QS Employer Survey.

---

## QS Employer Survey Documentation

The QS Global Employer Survey documentation has been split into multiple files for better readability and AI agent processing:

### 📋 Quick Start
- **[SURVEY_OVERVIEW.md](./SURVEY_OVERVIEW.md)** - Start here! Contains metadata, table of contents, and links to all pages
- **[SURVEY_FLOW_DIAGRAMS.md](./SURVEY_FLOW_DIAGRAMS.md)** - Visual flow diagrams and conditional logic
- **[QS_EMPLOYER_SURVEY_COMPLETE_V2.md](./QS_EMPLOYER_SURVEY_COMPLETE_V2.md)** - Complete documentation (all 23 pages in one file)

### 📄 Individual Page Documentation (23 Pages)

**Core Employer Information (Pages 1-12):**
1. [PAGE_01_WELCOME_DEMOGRAPHICS.md](./PAGE_01_WELCOME_DEMOGRAPHICS.md) - Welcome & basic demographics
2. [PAGE_02_ROLE_CATEGORY.md](./PAGE_02_ROLE_CATEGORY.md) - Role category selection
3. [PAGE_03_MANAGEMENT_LOCATION_EDUCATION.md](./PAGE_03_MANAGEMENT_LOCATION_EDUCATION.md) - Management, location & education (conditional)
4. [PAGE_04_GRADUATION_TIMING.md](./PAGE_04_GRADUATION_TIMING.md) - Graduation timing (conditional)
5. [PAGE_05_MAIN_INDUSTRY.md](./PAGE_05_MAIN_INDUSTRY.md) - Main industry selection
6. [PAGE_06_ORGANISATION_SIZE.md](./PAGE_06_ORGANISATION_SIZE.md) - Organisation size
7. [PAGE_07_HIRING_DECISION_LEVELS.md](./PAGE_07_HIRING_DECISION_LEVELS.md) - Hiring decision levels (critical branching point)
8-9. [PAGES_08_09_MBA_REGIONAL_EXPERIENCE.md](./PAGES_08_09_MBA_REGIONAL_EXPERIENCE.md) - MBA & regional experience (complex conditional)
10. [PAGE_10_TOP_UNIVERSITIES.md](./PAGE_10_TOP_UNIVERSITIES.md) - Top universities nomination
11. [PAGE_11_DISCIPLINES_SPECIALIZATIONS.md](./PAGE_11_DISCIPLINES_SPECIALIZATIONS.md) - Disciplines with specializations
12. [PAGE_12_HIRING_FUNCTIONS.md](./PAGE_12_HIRING_FUNCTIONS.md) - Hiring functions

**Skills Assessment (Pages 13-17):**
13. [PAGE_13_SKILLS_IMPORTANCE.md](./PAGE_13_SKILLS_IMPORTANCE.md) - Skills importance rating (19 core skills)
14. [PAGE_14_SKILLS_SATISFACTION_COUNTRY.md](./PAGE_14_SKILLS_SATISFACTION_COUNTRY.md) - Skills satisfaction by country
15. [PAGE_15_MOST_ACTIVE_UNIVERSITY.md](./PAGE_15_MOST_ACTIVE_UNIVERSITY.md) - Most active recruitment university
16. [PAGE_16_SKILLS_SATISFACTION_UNIVERSITY.md](./PAGE_16_SKILLS_SATISFACTION_UNIVERSITY.md) - Skills satisfaction by university
17. [PAGE_17_INTERNATIONAL_EXPERIENCE.md](./PAGE_17_INTERNATIONAL_EXPERIENCE.md) - International study experience value

**Occupational Skills Deep Dive (Pages 18-21):**
18. [PAGE_18_OCCUPATIONAL_CATEGORIES.md](./PAGE_18_OCCUPATIONAL_CATEGORIES.md) - Occupational categories (41+ options)
19. [PAGE_19_OCCUPATION_SKILLS_SELECTION.md](./PAGE_19_OCCUPATION_SKILLS_SELECTION.md) - Occupation-specific skills (200+ filtered)
20. [PAGE_20_SKILLS_SATISFACTION_BY_COUNTRY.md](./PAGE_20_SKILLS_SATISFACTION_BY_COUNTRY.md) - Skills satisfaction by country (filtered)
21. [PAGE_21_SKILLS_SATISFACTION_BY_UNIVERSITY.md](./PAGE_21_SKILLS_SATISFACTION_BY_UNIVERSITY.md) - Skills satisfaction by university (filtered)

**Survey Completion (Pages 22-23):**
22. [PAGE_22_CONTACT_PREFERENCES.md](./PAGE_22_CONTACT_PREFERENCES.md) - Contact preferences & consent
23. [PAGE_23_THANK_YOU.md](./PAGE_23_THANK_YOU.md) - Survey completion

### 📚 Documentation Structure

```
docs/02_Domains/Employer Survey/
├── README.md                                     # This file - Domain overview
├── SURVEY_OVERVIEW.md                           # Quick start with all links
├── SURVEY_FLOW_DIAGRAMS.md                      # Flow diagrams
├── QS_EMPLOYER_SURVEY_COMPLETE_V2.md            # Complete file (all 23 pages)
│
├── PAGE_01_WELCOME_DEMOGRAPHICS.md              # Individual page docs
├── PAGE_02_ROLE_CATEGORY.md                     # (23 page files total)
├── PAGE_03_MANAGEMENT_LOCATION_EDUCATION.md
├── ... (remaining page files)
└── PAGE_23_THANK_YOU.md
```

**Benefits of Split Structure:**
- ✅ Each file is 40-180 lines (AI-optimal)
- ✅ Fast semantic search for specific pages
- ✅ Easy parallel processing by AI agents
- ✅ Clear page-based organization
- ✅ Complete file also available for full context

---

## Domain Overview

## Employers

Employers are organizations that hire graduates. Each employer has:
- Basic information (name, website, organization size)
- Location (country, state/province)
- Status tracking
- Multiple contacts

## Employer Contacts

Employer contacts are individuals who work at employers and can participate in QS surveys.

### Contact Information Inheritance

**Country Field**: Employer contacts automatically inherit the country from their employer. When creating or editing a contact:
- The country field is **not shown** in the form
- The country is **automatically set** from the employer's country when the contact is created
- If the contact's employer is changed, the country is **automatically updated** to match the new employer
- **If an employer's country is changed**, all associated contacts are **automatically updated** with the new country

This ensures data consistency and reduces redundant data entry, as contacts should always be in the same country as their employer.

### Contact Fields

Personal Information:
- Given name (required)
- Family name (required)
- Email (primary)
- LinkedIn URL
- Gender
- Country (auto-populated from employer)

Education:
- Highest education level
- Graduated from university
- Masters graduation timing

Status:
- Status (active/inactive/do_not_contact)
- Consent status (pending/granted/denied/withdrawn)
- Manages staff (yes/no)

Survey Participation:
- Industries
- Hiring decision levels
- Recruitment regions
- Graduate business programs
- Preferred disciplines
- Hiring functions
- Occupational categories
- Contact preferences

### Email Management

Each contact can have multiple email addresses tracked separately in the `employer_contact_emails` table. The primary email is denormalized to the `employer_contacts.email` field for quick access.

## Technical Implementation

### Models
- `App\Models\Employer` - Employer organizations
- `App\Models\EmployerContact` - Individual contacts at employers
- `App\Models\EmployerContactEmail` - Email addresses for contacts
- `App\Models\EmployerContactStatus` - Status options
- `App\Models\EmployerConsentStatus` - Consent status options

### Observer
`App\Observers\EmployerContactObserver` handles:
- Auto-populating country from employer on create
- Auto-updating country when employer changes
- Activity logging
- Cache management

`App\Observers\EmployerObserver` handles:
- Auto-updating all contact countries when employer's country changes
