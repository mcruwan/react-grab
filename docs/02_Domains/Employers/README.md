# Employers Domain

## Overview
This domain manages Employer contacts and their engagement in the QS Employer Survey.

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
