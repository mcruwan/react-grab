# Employers Domain

> Employer organizations and contacts for QS Employer Reputation Surveys.

---

## 1. Overview

The **Employers** domain manages employer organizations and their contacts who participate in QS Employer Reputation Surveys. Unlike the Academics domain which links to universities, employers are standalone organizations with contacts that can participate in the 23-page employer survey.

**Key Responsibilities:**
- Managing employer organization profiles
- Managing employer contacts (individuals at organizations)
- Handling multiple email addresses per contact
- Tracking survey eligibility and participation
- Automatic country inheritance from employer to contacts

---

## 2. Key Concepts

| Term | Definition |
|------|------------|
| **Employer** | Organization that hires graduates (company, government, NGO) |
| **Employer Contact** | Individual at an employer who takes the survey |
| **Country Inheritance** | Contacts automatically inherit country from their employer |
| **Hiring Decision Levels** | Levels at which contact makes hiring decisions (critical branching point) |
| **Role Category** | Contact's role type (used for survey flow) |

---

## 3. Data Model

### Models

| Model | Table | Purpose |
|-------|-------|---------|
| `Employer` | `employers` | Organization record |
| `EmployerContact` | `employer_contacts` | Individual contact |
| `EmployerContactEmail` | `employer_contact_emails` | Multiple emails per contact |
| `EmployerContactStatus` | `employer_contact_statuses` | Status options |
| `EmployerConsentStatus` | `employer_consent_statuses` | Consent status options |

### Key Fields - Employer

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `name` | string | Organization name |
| `website_url` | string | Company website |
| `organization_size` | string | Company size category |
| `main_industry` | string | Primary industry |
| `country` | string | HQ country |
| `status` | string | active/inactive |
| `source_recruitment_method` | string | How record was created |
| `notes` | text | Notes |
| `deleted_at` | timestamp | Soft delete |

### Key Fields - EmployerContact

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `employer_id` | bigint | FK to employers |
| `given_name` | string | First name |
| `family_name` | string | Last name |
| `email` | string | Primary email (denormalized) |
| `role_category` | string | QS Survey Page 2 role |
| `linkedin_url` | string | LinkedIn profile |
| `country` | string | Auto-inherited from employer |
| `state_province` | string | State/province |
| `gender` | string | Gender |
| `highest_education` | string | Education level |
| `graduated_from_university_id` | bigint | FK to universities |
| `masters_graduation_timing` | string | When completed masters |
| `manages_staff` | boolean | Has direct reports |
| `hiring_decision_levels` | json | Array of decision levels |
| `recruitment_regions` | json | Regions they recruit from |
| `graduate_business_programs` | json | Business programs considered |
| `preferred_disciplines` | json | Academic disciplines preferred |
| `hiring_functions` | json | Functions they hire for |
| `occupational_categories` | json | Occupational categories |
| `status` | string | active/inactive/do_not_contact |
| `consent_status` | string | Survey consent status |

### Survey Response Fields (on Contact)

| Field | Type | Description |
|-------|------|-------------|
| `domestic_university_votes` | json | Domestic university votes |
| `international_university_votes` | json | International university votes |
| `business_school_votes` | json | Business school votes |
| `skills_importance_ratings` | json | 19 core skills ratings |
| `skills_satisfaction_domestic` | json | Satisfaction by country |
| `occupation_skills_selected` | json | Selected occupation skills |

### Relationships

```
Employer
├── hasMany → EmployerContact
└── morphMany → ActivityLog

EmployerContact
├── belongsTo → Employer
├── belongsTo → University (graduated_from)
├── belongsTo → University (primary_recruitment)
├── hasMany → EmployerContactEmail
├── morphMany → QsSurveyParticipation (as participant)
└── morphMany → ActivityLog
```

---

## 4. Features

### Country Inheritance

Contacts automatically inherit country from their employer.

**Behavior:**
- Country field is **not shown** in contact forms
- Country is **auto-set** when contact is created
- Country is **auto-updated** when contact's employer changes
- When employer's country changes, **all contacts are updated**

**Implementation:**
- `EmployerContactObserver::creating()` - Sets initial country
- `EmployerContactObserver::updating()` - Updates if employer changed
- `EmployerObserver::updated()` - Cascades country to all contacts

### Email Management

Contacts can have multiple email addresses.

**Features:**
- One-to-many relationship via `employer_contact_emails`
- Primary email denormalized to `employer_contacts.email` for quick access
- Status tracking (active/inactive/bounced)

### Survey Response Storage

Unlike Academics, EmployerContact stores many survey response fields directly on the model, not just in `voting_data` JSON. This supports the complex 23-page survey.

---

## 5. Routes

### Employer Management

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/employers` | List employers |
| GET | `/employers/create` | Create form |
| POST | `/employers` | Create employer |
| GET | `/employers/{id}` | View details |
| GET | `/employers/{id}/edit` | Edit form |
| PUT | `/employers/{id}` | Update employer |
| DELETE | `/employers/{id}` | Soft delete |
| GET | `/employers/{id}/confirm-delete` | Delete confirmation |

### Contact Management

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/employer-contacts` | List contacts |
| GET | `/employer-contacts/create` | Create form |
| POST | `/employer-contacts` | Create contact |
| GET | `/employer-contacts/{id}` | View details |
| GET | `/employer-contacts/{id}/edit` | Edit form |
| PUT | `/employer-contacts/{id}` | Update contact |
| DELETE | `/employer-contacts/{id}` | Soft delete |
| GET | `/employer-contacts/{id}/quick-view` | AJAX modal |
| GET | `/employer-contacts/{id}/participation` | Survey history |

### Email Routes

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/employer-contacts/{id}/emails` | List emails |
| POST | `/employer-contacts/{id}/emails` | Add email |
| PUT | `/employer-contacts/{id}/emails/{email}` | Update email |
| DELETE | `/employer-contacts/{id}/emails/{email}` | Delete email |

### API Routes

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/api/employers/search` | Search employers |
| GET | `/api/employer-contacts/search` | Search contacts |

---

## 6. Common Operations

### Creating an Employer

```php
$employer = Employer::create([
    'name' => 'Acme Corporation',
    'country' => 'US',
    'main_industry' => 'technology',
    'organization_size' => 'large',
    'status' => 'active',
]);
```

### Creating a Contact

```php
$contact = EmployerContact::create([
    'employer_id' => $employer->id,
    'given_name' => 'John',
    'family_name' => 'Doe',
    'email' => 'john@acme.com',
    'status' => 'active',
    // country is auto-set by Observer
]);
```

### Filtering Contacts

```php
$contacts = EmployerContact::with('employer')
    ->active()
    ->search($searchTerm)
    ->whereHas('employer', fn($q) => $q->where('country', 'US'))
    ->paginate(25);
```

---

## 7. Connections to Other Domains

| Domain | Relationship |
|--------|--------------|
| **Universities** | Contacts link to graduation university and recruitment university |
| **Surveys** | Contacts become survey participants via polymorphic relationship |
| **Settings** | Options for industries, sizes, statuses, hiring levels, etc. |

---

## 8. Files Reference

| Type | Path |
|------|------|
| Model | `app/Models/Employer.php` |
| Model | `app/Models/EmployerContact.php` |
| Model | `app/Models/EmployerContactEmail.php` |
| Controller | `app/Http/Controllers/EmployerController.php` |
| Controller | `app/Http/Controllers/EmployerContactController.php` |
| Observer | `app/Observers/EmployerObserver.php` |
| Observer | `app/Observers/EmployerContactObserver.php` |
| Views | `resources/views/employers/` |
| Views | `resources/views/employer-contacts/` |

---

## 9. Permissions

| Action | Manager | Admin | Super Admin |
|--------|---------|-------|-------------|
| View | ✓ | ✓ | ✓ |
| Create | ✗ | ✓ | ✓ |
| Edit | ✗ | ✓ | ✓ |
| Delete | ✗ | ✓ | ✓ |
| Manage Emails | ✗ | ✓ | ✓ |

---

## 10. Related Survey Documentation

The Employer Survey wizard documentation:

- **[Employer Survey Overview](../Surveys/EMPLOYER_SURVEY.md)** - Complete 23-page wizard reference
- **[Survey Flow Diagrams](./SURVEY_FLOW_DIAGRAMS.md)** - Visual flow diagrams

### Individual Page Documentation

For detailed page-by-page documentation, see the `Employer Survey/` folder:
- Pages 1-6: Demographics, role, education, industry
- Page 7: Hiring decision levels (critical branching point)
- Pages 8-9: MBA and regional experience (conditional)
- Page 10: Top universities nomination
- Pages 11-12: Disciplines and hiring functions
- Pages 13-17: Skills assessment
- Pages 18-21: Occupational skills deep dive
- Pages 22-23: Contact preferences and completion
