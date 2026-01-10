# System Overview

> **SS Data** is a Laravel application that manages university data, academic/employer profiles, and conducts simulated QS World University Ranking surveys.

---

## What is SS Data?

SS Data is an **Academic Survey Management System** with three core functions:

1. **Data Registry**: Centralized database of universities and their faculty/employer contacts
2. **Profile Optimization**: Create academic/employer profiles optimized for QS survey vote weighting
3. **Survey Simulation**: Conduct surveys that replicate the actual QS ranking survey experience

---

## Why Does It Exist?

### The Problem
The QS World University Rankings are based on academic and employer reputation surveys. These surveys:
- Have complex multi-page wizards (14 pages for academic, 23 for employer)
- Weight votes differently based on respondent characteristics
- Require careful data collection and validation

### The Solution
SS Data provides:
- A system to manage survey participants (academics and employers)
- A complete simulation of the QS survey experience
- Tools to optimize profiles for maximum vote weight
- Analytics on survey responses and participation

---

## How It Works

### High-Level Flow

```
┌─────────────────────────────────────────────────────────────────────┐
│                         SS DATA SYSTEM                               │
├─────────────────────────────────────────────────────────────────────┤
│                                                                       │
│  1. DATA COLLECTION                                                  │
│     ├── Universities: Import/create institution records              │
│     ├── Academics: Create faculty profiles (manual or AI-generated) │
│     └── Employers: Create employer contacts                          │
│                                                                       │
│  2. SURVEY CAMPAIGN                                                  │
│     ├── Create QS Survey campaign (e.g., "Academic Survey 2025")    │
│     ├── Add participants (academics or employers)                    │
│     └── Generate unique survey URLs                                  │
│                                                                       │
│  3. SURVEY EXECUTION                                                 │
│     ├── Participant accesses survey wizard                          │
│     ├── Progresses through pages (voting, preferences)               │
│     ├── Spotlight universities injected into voting pages           │
│     └── Responses logged (JSON + relational tables)                 │
│                                                                       │
│  4. ANALYTICS                                                        │
│     ├── Track participation status                                   │
│     ├── Analyze voting patterns                                      │
│     └── Monitor spotlight exposure                                   │
│                                                                       │
└─────────────────────────────────────────────────────────────────────┘
```

---

## Core Domains

SS Data is organized into these functional domains:

| Domain | Purpose | Primary Models |
|--------|---------|----------------|
| **Universities** | Institution registry, rankings, completeness tracking | `University`, `UniversityRanking` |
| **Academics** | Faculty profiles for academic surveys | `Academic`, `AcademicEmail` |
| **Employers** | Employer contacts for employer surveys | `Employer`, `EmployerContact` |
| **Surveys** | Campaign management, wizard, response tracking | `QsSurvey`, `QsSurveyParticipation` |
| **Settings** | System configuration, options, AI prompts | `AppSetting`, `AiPrompt` |
| **Planning** | Survey quotas and regional targets | `QsPlan`, `QsPlanRegion` |
| **Auth** | User authentication and roles | `User` |

---

## Key Features

### 1. Multi-Provider University Rankings
Store and display rankings from multiple providers:
- QS World University Rankings
- Times Higher Education (THE)
- Academic Ranking of World Universities (ARWU)

### 2. Data Completeness Scoring
Universities are automatically scored on data completeness:
- `minimal`: Only name
- `basic`: Name + country + 1 other field
- `partial`: Basic + additional information
- `complete`: Full profile with statistics

### 3. AI-Assisted Data Enrichment
AI integration via OpenRouter for:
- University data lookup
- Academic profile generation
- Cultural name generation
- Subject area suggestions

### 4. Survey Wizard
Complete multi-page survey experience:
- **Academic Survey**: 14 pages (demographics → voting → social engagement)
- **Employer Survey**: 23 pages (complex conditional branching)

### 5. Spotlight System
Prioritize specific universities in survey voting pages:
- Define spotlight universities per survey
- Inject them into voting displays
- Track exposure and selections

### 6. Dual Response Storage
Survey responses stored two ways:
- **JSON**: `voting_data` field for in-progress flexibility
- **Relational**: Normalized tables for completed survey analytics

---

## User Roles

| Role | Access Level |
|------|--------------|
| **Super Admin** | Full access: settings, user management, database backup, destructive operations |
| **Admin** | Operational: CRUD for universities/academics/surveys, no system settings |
| **Manager** | View-only: Cannot create, edit, or delete data |

---

## Technology Stack

| Component | Technology | Version |
|-----------|------------|---------|
| Backend Framework | Laravel | 12.x |
| PHP Version | PHP | 8.2+ |
| Database | MySQL/MariaDB | 8.0+ |
| Frontend Templates | Blade | - |
| CSS Framework | Tailwind CSS | 4.0 |
| JavaScript | Alpine.js | 3.x |
| Build Tool | Vite | 7.x |
| AI Integration | OpenRouter API | - |
| Error Tracking | Sentry | - |

---

## Directory Structure

```
SS_Data/
├── app/
│   ├── Console/Commands/     # Artisan commands
│   ├── Http/Controllers/     # Request handlers
│   ├── Models/               # Eloquent models
│   ├── Observers/            # Model observers
│   └── Services/             # Business logic
├── database/
│   ├── migrations/           # Schema definitions
│   └── seeders/              # Data seeders
├── resources/
│   └── views/                # Blade templates
├── routes/
│   └── web.php               # Route definitions
├── docs/                     # Documentation (you are here)
└── public/                   # Public assets
```

---

## Quick Reference

### Common Operations

| Task | Location |
|------|----------|
| Add a university | `/universities/create` |
| Add an academic | `/academics/create` |
| Create a survey | `/qs-surveys/create` |
| Add participant to survey | Survey detail page → Add Participants |
| Run survey wizard | Access via unique survey URL |
| Manage settings | `/settings` (Super Admin only) |

### Key Controllers

| Controller | Purpose |
|------------|---------|
| `UniversityController` | University CRUD, import, AI lookup |
| `AcademicController` | Academic profiles, email management |
| `EmployerController` | Employer and contact management |
| `QsSurveyController` | Survey campaigns, wizard, participants |
| `SettingsController` | System configuration |

### Key Services

| Service | Purpose |
|---------|---------|
| `OptionsService` | Cached dropdown options retrieval |
| `AcademicGeneratorService` | AI profile generation |
| `SpotlightService` | Spotlight university management |
| `AiPromptService` | AI prompt rendering and versioning |

---

## Next Steps

- **[Business Context](./BUSINESS_CONTEXT.md)**: Understand QS Rankings and vote weighting
- **[Domain Map](./DOMAIN_MAP.md)**: See how domains connect
- **[Data Model](./DATA_MODEL.md)**: Explore the database structure
