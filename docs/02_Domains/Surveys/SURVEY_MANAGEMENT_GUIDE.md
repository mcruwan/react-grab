# Survey Management Guide

> User-facing documentation explaining what the QS Survey Management system does and how to use it.

---

## 1. Purpose & Objective

### What Problem Does This Solve?

When academics fill out the QS Academic Reputation Survey independently, they often:
- Answer questions inconsistently
- Provide incomplete or inaccurate profile information
- Miss important fields that affect vote weighting
- Result in **low survey effectiveness**

### The Solution

The Survey Management module provides a **guided survey experience** where:
- Academic profiles are pre-populated with verified data from our database
- Academics follow the guided wizard alongside the actual QS survey
- Data is consistent and optimized for maximum vote weight effectiveness
- All responses are tracked and auditable

### Business Objective

**Maximize the effectiveness of QS Academic Reputation Survey responses** by ensuring academics provide accurate, consistent, and optimized data that carries the highest possible vote weight in the QS World University Rankings.

---

## 2. How It Works - The Complete Workflow

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                        SURVEY MANAGEMENT WORKFLOW                            │
├─────────────────────────────────────────────────────────────────────────────┤
│                                                                              │
│  STEP 1: ACADEMICS IN DATABASE                                              │
│  ├── Academics are created/imported into the system                         │
│  └── Their profiles contain pre-verified data (university, subjects, etc.)  │
│                                                                              │
│  STEP 2: CREATE SURVEY CAMPAIGN                                             │
│  ├── Create a new QS Survey (e.g., "QS AR 2027")                            │
│  └── Set year, type (academic/employer), status                             │
│                                                                              │
│  STEP 3: ADD PARTICIPANTS                                                   │
│  ├── Add academics to the survey (from database)                            │
│  ├── Can include previous year participants                                 │
│  └── Each added academic becomes a "participation" record                   │
│                                                                              │
│  STEP 4: QS SENDS SURVEY LINKS                                              │
│  ├── QS sends unique survey URLs to academics' email addresses              │
│  └── These are the actual Qualtrics survey links                            │
│                                                                              │
│  STEP 5: ADD SURVEY LINKS TO SYSTEM                                         │
│  ├── Use "Add Survey Link" page to attach URLs to participants              │
│  └── Search by email, find participant, add their unique URL                │
│                                                                              │
│  STEP 6: GUIDED SURVEY EXECUTION                                            │
│  ├── Academic clicks "Start" button in system                               │
│  ├── Opens guided wizard alongside actual QS survey                         │
│  ├── Pre-populated data guides them to fill survey correctly                │
│  └── Ensures consistency between our data and their QS responses            │
│                                                                              │
│  STEP 7: COMPLETION & TRACKING                                              │
│  ├── Survey marked as completed                                             │
│  └── All responses logged for analytics                                     │
│                                                                              │
└─────────────────────────────────────────────────────────────────────────────┘
```

---

## 3. The Survey Detail Page (`/qs-surveys/{id}`)

When you open a specific survey (e.g., `/qs-surveys/5`), you see a **left sidebar navigation** with all management sections and a **main content area** showing the current section.

### Navigation Sidebar

| Section | Purpose |
|---------|---------|
| **Overview** | Survey statistics and summary |
| **Participations** | List of all participants in this survey |
| **Add Participants** | Add new academics to the survey |
| **Add Survey Link** | Attach QS survey URLs to participants |
| **Responses** | View completed survey responses |
| **Check IP** | Verify IP addresses (fraud prevention) |
| **Edit Survey** | Modify survey settings |
| **Plan** | Quota planning by region/country - see [Plan Section Guide](./PLAN_SECTION_GUIDE.md) |
| **Analytics** | Email statistics, university analytics |
| **Survey Log** | Activity audit trail |

---

## 4. Participations Page

**Location:** `/qs-surveys/{id}` (main view)

### What It Shows

A table listing **all academics registered for this survey**, including:
- Participant name and university
- Participant type (Academic or Employer Contact)
- Country
- Status (Pending, In Progress, Completed)
- IP Address (if started)
- Survey URL(s)
- Progress through wizard
- Start button to begin guided survey

### Participant Sources

| Source | Description |
|--------|-------------|
| **Previous Year** | Academics who participated in earlier surveys, manually re-added |
| **New Participants** | Freshly added academics for this survey |

> **Note:** Participants must be **manually added** to each survey. Being in the database does not automatically register them for a survey.

### Previous Year Badge

Participants who have records in previous year surveys are marked with a **"Previous"** badge, helping identify returning participants.

### Available Filters

| Filter | Options |
|--------|---------|
| **Search** | Search by name, email, university, IP address |
| **Year Filter** | All Years, Current Year Only, Previous Years |
| **Status Filter** | All, Pending, In Progress, Completed |
| **URL Filter** | All, With URL, Without URL |
| **Country Filter** | Filter by participant's country |
| **Type Filter** | All, Academics, Employer Contacts |

### Per-Participant Actions

| Action | Description |
|--------|-------------|
| **Start** | Begin the guided survey wizard |
| **Add URL** | Attach a survey link to this participant |
| **Update Status** | Change status manually |
| **Remove** | Remove participant from survey |

---

## 5. Add Participants Page

**Location:** `/qs-surveys/{id}/participants/add-academics`

### Purpose

Add academics from the database to this survey campaign.

### How It Works

1. Browse or search available academics (those not already in this survey)
2. Filter by university, country, subject, etc.
3. Select academics to add
4. Submit to create participation records

### Result

Selected academics appear in the **Participations** list with status "Pending".

---

## 6. Add Survey Link Page

**Location:** `/qs-surveys/{id}/add-link-page`

### Purpose

When QS sends survey URLs to academics' email addresses, those URLs need to be attached to the corresponding participants in our system.

### How It Works

1. **Search by Email** - Enter the academic's email address
2. **Find Participant** - System shows matching participant(s)
3. **Add URL** - Paste the unique QS survey URL
4. **Save** - URL is attached to the participation record

### Why This Matters

- Links the actual QS survey to our guided experience
- Enables tracking of which participants have received their links
- Allows filtering participants by "With URL" / "Without URL"

### URL Statuses

| Status | Meaning |
|--------|---------|
| **Active** | Currently valid link |
| **Used** | Survey completed with this link |
| **Broken** | Link reported as not working |
| **Expired** | Link expired before use |

---

## 7. The Guided Survey Wizard (Start Button)

**Triggered by:** Clicking "Start" button on a participant row

### Purpose

Runs a guided survey experience that **mirrors the actual QS survey** page by page.

### How It Works

1. Admin/user clicks "Start" on a participant
2. System opens the survey wizard
3. **The academic opens the actual QS survey link** in another window
4. Both are completed **side by side**:
   - Our wizard shows pre-populated data from the database
   - Academic copies/confirms the data into the actual QS survey
5. Ensures responses match our optimized profile data

### Why Run Both Together?

| Our Wizard | Actual QS Survey |
|------------|------------------|
| Shows correct, pre-verified answers | Captures the official response |
| Guides the academic step-by-step | Contributes to QS Rankings |
| Logs what was displayed/selected | External system we cannot modify |

### Wizard Pages (Academic Survey)

| Pages | Content |
|-------|---------|
| 1-3 | Profile & Subject Selection |
| 4-5 | Broad Category Voting (Domestic + International) |
| 6 | Influence Factors |
| 7-8 | Subject-Specific Voting |
| 9-11 | Education Level, Social Engagement |
| 12-14 | Contact Preferences, Completion |

---

## 8. Responses Page

**Location:** `/qs-surveys/{id}/responses`

### Purpose

View all **completed** survey responses and their voting data.

### What It Shows

- Completed participants
- Their voting selections
- Response timestamps
- Duration taken

---

## 9. Check IP Page

**Location:** `/qs-surveys/{id}/check-ip-page`

### Purpose

Verify IP addresses to detect potential fraud or duplicate submissions.

### Use Case

- Check if an IP has been used by multiple participants
- Identify suspicious patterns
- Ensure survey integrity

---

## 10. Edit Survey Page

**Location:** `/qs-surveys/{id}/edit`

### Purpose

Modify survey campaign settings.

### Editable Fields

| Field | Description |
|-------|-------------|
| Name | Campaign name (e.g., "QS AR 2027") |
| Type | Academic or Employer |
| Year | Survey year |
| Start Date | Campaign start date |
| End Date | Campaign end date |
| Status | Draft, Active, Closed |
| Description | Campaign description |

---

## 11. Analytics Section

### Email Statistics
**Location:** `/qs-surveys/{id}/analytics/email-statistics`

Statistics about email domains and patterns of participants.

### Universities Analytics
**Location:** `/qs-surveys/{id}/analytics/universities`

Breakdown of participation by university.

---

## 12. Survey Log

**Location:** `/qs-surveys/{id}/activity-log`

### Purpose

Complete audit trail of all actions taken on this survey.

### Logged Events

- Survey created/updated
- Participants added/removed
- Survey URLs added/updated/deleted
- Status changes
- Wizard progression

---

## 13. Overview Page

**Location:** `/qs-surveys/{id}/overview`

### Purpose

Dashboard showing survey statistics at a glance.

### Statistics Shown

- Total participants
- Completed count
- In-progress count
- Pending count
- Unique universities represented
- Breakdown by participant type (Academic vs Employer)

---

## Quick Reference

### Typical Workflow

1. **Create Survey** → `/qs-surveys/create`
2. **Add Participants** → Survey → Add Participants
3. **Wait for QS to send survey links**
4. **Add Survey Links** → Survey → Add Survey Link (search by email)
5. **Start Guided Surveys** → Survey → Participations → Start button
6. **Monitor Progress** → Survey → Overview / Participations
7. **Review Responses** → Survey → Responses

### Key Concepts

| Term | Definition |
|------|------------|
| **Participation** | An academic's registration for a specific survey |
| **Survey URL** | The unique QS Qualtrics link sent to an academic |
| **Guided Wizard** | Our system that runs alongside the actual QS survey |
| **Previous Year Participant** | Academic who was in an earlier year's survey |

---

## Related Documentation

- **[Survey Domain Technical Reference](./README.md)** - Models, routes, technical details
- **[Academic Survey Pages](../Academic%20Survey/SURVEY_OVERVIEW.md)** - Page-by-page survey documentation
- **[Spotlight System](./SPOTLIGHT_SYSTEM.md)** - Priority university injection

---

*Last Updated: January 2026*
