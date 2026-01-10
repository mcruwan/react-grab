# SS Data Documentation

> **Academic Survey Management System**  
> Laravel application for managing university data, academic profiles, and conducting QS World University Ranking surveys.

---

## Quick Start - Reading Order

**New to this codebase?** Read in this order:

1. **[System Overview](./00_Overview/SYSTEM_OVERVIEW.md)** - What SS Data is and why it exists
2. **[Business Context](./00_Overview/BUSINESS_CONTEXT.md)** - Understanding QS Rankings and survey methodology
3. **[Domain Map](./00_Overview/DOMAIN_MAP.md)** - How the application's parts connect
4. **[Data Model](./00_Overview/DATA_MODEL.md)** - Database entities and relationships

Then dive into specific domains as needed.

---

## Documentation Structure

```
docs/
├── 00_Overview/          # Start here - understand the full system
├── 01_System/            # Technical foundations (architecture, patterns, security)
├── 02_Domains/           # Feature-specific documentation
├── 03_Reference/         # Technical reference (routes, models, services)
└── 99_Archive/           # Historical/deprecated documents
```

---

## Overview Documents

| Document | Purpose |
|----------|---------|
| [System Overview](./00_Overview/SYSTEM_OVERVIEW.md) | What, why, and how of SS Data |
| [Business Context](./00_Overview/BUSINESS_CONTEXT.md) | QS Rankings, survey methodology, vote weighting |
| [Data Model](./00_Overview/DATA_MODEL.md) | All entities, relationships, and schema |
| [Domain Map](./00_Overview/DOMAIN_MAP.md) | How domains interact with each other |
| [Glossary](./00_Overview/GLOSSARY.md) | Terms, abbreviations, and concepts |

---

## System Documentation

| Document | Purpose |
|----------|---------|
| [Architecture](./01_System/ARCHITECTURE.md) | Technical architecture and stack |
| [Guidelines](./01_System/GUIDELINES.md) | Coding standards and conventions |
| [Code Patterns](./01_System/CODE_PATTERNS.md) | Common patterns with examples |
| [Security](./01_System/SECURITY.md) | Authentication, roles, permissions |
| [AI Integration](./01_System/AI_INTEGRATION.md) | AI prompt management system |
| [Deployment](./01_System/DEPLOYMENT.md) | Deployment and environment setup |
| [Performance](./01_System/PERFORMANCE.md) | Performance optimization |

---

## Domain Documentation

### Primary Domains

| Domain | Purpose | Key Models |
|--------|---------|------------|
| [Universities](./02_Domains/Universities/README.md) | Institution registry, rankings, data management | `University`, `UniversityRanking` |
| [Academics](./02_Domains/Academics/README.md) | Faculty profiles for academic surveys | `Academic`, `AcademicEmail` |
| [Employers](./02_Domains/Employers/README.md) | Employer contacts for employer surveys | `Employer`, `EmployerContact` |
| [Surveys](./02_Domains/Surveys/README.md) | Survey campaigns, wizard, response tracking | `QsSurvey`, `QsSurveyParticipation` |

### Supporting Domains

| Domain | Purpose |
|--------|---------|
| [Settings](./02_Domains/Settings/README.md) | System configuration, API keys, options |
| [Planning](./02_Domains/Planning/README.md) | Survey quotas and target planning |
| [Auth](./02_Domains/Auth/README.md) | User authentication and roles |
| [Legacy Import](./02_Domains/Legacy_Import/README.md) | Historical data migration |
| [Utilities](./02_Domains/Utilities/README.md) | Dashboard, logging, commands |

### Survey Wizard References

| Document | Pages | Purpose |
|----------|-------|---------|
| [Academic Survey](./02_Domains/Surveys/ACADEMIC_SURVEY.md) | 14 pages | Complete academic survey wizard |
| [Employer Survey](./02_Domains/Surveys/EMPLOYER_SURVEY.md) | 23 pages | Complete employer survey wizard |
| [Spotlight System](./02_Domains/Surveys/SPOTLIGHT_SYSTEM.md) | - | Priority university injection |

---

## Reference Documentation

| Document | Purpose |
|----------|---------|
| [Routes](./03_Reference/ROUTES.md) | All API endpoints by domain |
| [Models](./03_Reference/MODELS.md) | All Eloquent models with relationships |
| [Services](./03_Reference/SERVICES.md) | Service layer reference |
| [Database Schema](./03_Reference/DATABASE_SCHEMA.md) | Complete table definitions |

---

## Technology Stack

| Layer | Technology |
|-------|------------|
| Backend | Laravel 12 (PHP 8.2+) |
| Database | MySQL / MariaDB |
| Frontend | Blade + Tailwind CSS 4.0 + Alpine.js |
| Build | Vite 7 |
| AI | OpenRouter API (Claude, GPT-4, Gemini) |

---

## Key Directories

| Path | Purpose |
|------|---------|
| `app/Models/` | Eloquent models |
| `app/Http/Controllers/` | Request handlers |
| `app/Services/` | Business logic services |
| `resources/views/` | Blade templates |
| `routes/web.php` | Route definitions |
| `database/migrations/` | Schema migrations |

---

## Contributing to Documentation

When adding or updating documentation:

1. **Follow the template** in [DOCUMENTATION_IMPROVEMENT_PLAN.md](./DOCUMENTATION_IMPROVEMENT_PLAN.md)
2. **Be explicit** - Assume no prior knowledge
3. **Use tables and lists** - Not prose paragraphs
4. **Include file paths** - Reference actual source files
5. **Cross-reference** - Link to related documents

---

*Last updated: January 2026*
