# SS Data - Documentation Improvement Plan

> **Created**: January 9, 2026  
> **Purpose**: Restructure documentation for clarity, completeness, and future scalability  
> **Status**: Planning Phase

---

## Executive Summary

This plan restructures the SS Data documentation to achieve three primary goals:

1. **Unified Documentation**: One set of docs that works equally well for humans and AI agents
2. **Self-Contained Understanding**: Anyone (human or AI) can understand the full system by reading documentation alone
3. **Future Scalability**: Documentation structure that grows cleanly as features are added

### Core Principle

> **"If it's clear enough for an AI agent to understand without reading code, it's clear enough for any developer."**

We maintain ONE documentation set with these qualities:
- Explicit and complete (no assumed knowledge)
- Structured with tables, lists, and examples
- Cross-referenced between domains
- Field-level detail where needed

---

## Current State Analysis

### What Works Well
- Domain-specific documentation exists for most features
- `GUIDELINES.md` provides solid coding standards
- `AI_PROMPT_INTEGRATION.md` is comprehensive for that feature

### Gaps Identified

| Gap | Impact |
|-----|--------|
| No single "System Overview" document explaining the *why* | AI agents can't understand business context |
| Domain docs assume prior knowledge | Missing connections between domains |
| Survey wizard documentation is fragmented | Hard to understand the 14/23 page flows |
| No data model diagram or relationships summary | Agents must read code to understand schema |
| No "How Features Connect" documentation | Domains appear isolated |
| Options system not well documented | Core pattern but poorly explained |
| Employer Survey less documented than Academic | Inconsistent coverage |
| No API/Route reference | Agents must grep code for endpoints |

---

## Proposed Documentation Structure

```
docs/
├── README.md                              # NEW: Quick navigation + reading order
│
├── 00_Overview/                           # NEW: Start here - system understanding
│   ├── SYSTEM_OVERVIEW.md                 # What is SS Data, why it exists, how it works
│   ├── BUSINESS_CONTEXT.md                # QS Rankings explained, survey methodology
│   ├── DATA_MODEL.md                      # Complete entity relationships + schema
│   ├── DOMAIN_MAP.md                      # How all domains connect and interact
│   └── GLOSSARY.md                        # Terms, abbreviations, concepts
│
├── 01_System/                             # Technical foundations
│   ├── ARCHITECTURE.md                    # Technical architecture (existing, updated)
│   ├── GUIDELINES.md                      # Coding standards (existing)
│   ├── CODE_PATTERNS.md                   # NEW: Common patterns + examples
│   ├── DEPLOYMENT.md                      # Deployment guide
│   ├── PERFORMANCE.md                     # Performance optimization
│   ├── SECURITY.md                        # NEW: Auth, roles, data protection
│   └── AI_INTEGRATION.md                  # AI prompt system (existing, renamed)
│
├── 02_Domains/                            # Feature domains
│   ├── Universities/
│   │   └── README.md                      # Complete domain doc (consolidated)
│   │
│   ├── Academics/
│   │   └── README.md                      # Complete domain doc (consolidated)
│   │
│   ├── Employers/
│   │   └── README.md                      # Complete domain doc (expand existing)
│   │
│   ├── Surveys/
│   │   ├── README.md                      # Domain overview + models + routes
│   │   ├── ACADEMIC_SURVEY.md             # Complete 14-page wizard reference
│   │   ├── EMPLOYER_SURVEY.md             # Complete 23-page wizard reference
│   │   └── SPOTLIGHT_SYSTEM.md            # Spotlight injection explained
│   │
│   ├── Settings/
│   │   ├── README.md                      # Domain overview
│   │   └── OPTIONS_SYSTEM.md              # Comprehensive options guide
│   │
│   ├── Planning/
│   │   └── README.md                      # QS Plan domain (new)
│   │
│   ├── Auth/
│   │   └── README.md                      # Roles, permissions, auth flow
│   │
│   ├── Legacy_Import/
│   │   └── README.md                      # Existing (sufficient)
│   │
│   └── Utilities/
│       └── README.md                      # Dashboard, logging, commands
│
├── 03_Reference/                          # Technical reference
│   ├── ROUTES.md                          # Complete route listing by domain
│   ├── MODELS.md                          # All models with relationships
│   ├── SERVICES.md                        # All services explained
│   └── DATABASE_SCHEMA.md                 # Tables, columns, relationships
│
└── 99_Archive/                            # Historical/deprecated
    └── [old documents]
```

---

## Execution Plan

### Phase 1: Foundation Documents (Priority: Critical)

These documents unlock understanding of everything else.

- [ ] **1.1** Create `docs/README.md` - Navigation hub with reading order
- [ ] **1.2** Create `00_Overview/SYSTEM_OVERVIEW.md` - What, Why, How
- [ ] **1.3** Create `00_Overview/BUSINESS_CONTEXT.md` - QS Rankings explained
- [ ] **1.4** Create `00_Overview/DATA_MODEL.md` - Entity relationships
- [ ] **1.5** Create `00_Overview/DOMAIN_MAP.md` - How domains interact
- [ ] **1.6** Create `00_Overview/GLOSSARY.md` - Terminology reference

### Phase 2: System Documentation (Priority: High)

Technical foundations and patterns.

- [ ] **2.1** Update `01_System/ARCHITECTURE.md` - Add missing details
- [ ] **2.2** Create `01_System/CODE_PATTERNS.md` - Common patterns with examples
- [ ] **2.3** Create `01_System/SECURITY.md` - Auth, roles, middleware
- [ ] **2.4** Rename AI prompt guide to `01_System/AI_INTEGRATION.md`

### Phase 3: Domain Documentation (Priority: High)

Consolidate and complete all domain docs using standard template.

- [ ] **3.1** Consolidate Universities domain into single comprehensive README
- [ ] **3.2** Consolidate Academics domain into single comprehensive README
- [ ] **3.3** Expand Employers domain documentation
- [ ] **3.4** Consolidate Surveys domain + create ACADEMIC_SURVEY.md & EMPLOYER_SURVEY.md
- [ ] **3.5** Create Planning domain documentation (new)
- [ ] **3.6** Update Settings domain with OPTIONS_SYSTEM.md
- [ ] **3.7** Update Auth domain with complete permissions
- [ ] **3.8** Update Utilities domain with commands

### Phase 4: Reference Documentation (Priority: Medium)

Technical reference materials.

- [ ] **4.1** Create `03_Reference/ROUTES.md` - All routes by domain
- [ ] **4.2** Create `03_Reference/MODELS.md` - All models + relationships
- [ ] **4.3** Create `03_Reference/SERVICES.md` - Service layer reference
- [ ] **4.4** Create `03_Reference/DATABASE_SCHEMA.md` - Complete schema

### Phase 5: Cleanup & Finalization (Priority: Low)

- [ ] **5.1** Move deprecated docs to `99_Archive/`
- [ ] **5.2** Update all internal links
- [ ] **5.3** Delete old `INDEX.md` (replaced by `README.md`)
- [ ] **5.4** Final review and consistency check

---

## Document Templates

### Domain README Template

Each domain should follow this comprehensive structure:

```markdown
# [Domain Name]

## 1. Overview
One paragraph: What this domain does, why it exists, and its role in the system.

## 2. Key Concepts
| Term | Definition |
|------|------------|
| Concept A | Clear definition |
| Concept B | Clear definition |

## 3. Data Model

### Models
| Model | Table | Purpose |
|-------|-------|---------|
| University | universities | Central institution record |

### Key Fields
| Field | Type | Description | Example |
|-------|------|-------------|---------|
| name | string | Institution name | "Harvard University" |

### Relationships
```
University
├── hasMany → Academics
├── hasMany → UniversityRankings
└── belongsToMany → Subjects
```

## 4. Features

### Feature Name
**Purpose**: What it does  
**How it works**: Step-by-step  
**Related files**: Controller, Service, Views  

## 5. Routes
| Method | Route | Controller@Method | Purpose |
|--------|-------|-------------------|--------|
| GET | /universities | UniversityController@index | List all |

## 6. Common Operations

### Creating a [Entity]
1. Step one
2. Step two
```php
// Code example
```

## 7. Connections to Other Domains
- **Surveys**: Universities appear in voting pages
- **Academics**: Academics belong to universities

## 8. Files Reference
| Type | Path |
|------|------|
| Model | app/Models/University.php |
| Controller | app/Http/Controllers/UniversityController.php |
| Views | resources/views/universities/ |
```

### Documentation Writing Rules

All documentation follows these principles:

1. **Explicit over implicit**: State everything, assume no prior knowledge
2. **Structured data**: Use tables and lists over prose paragraphs
3. **Complete examples**: Show full code with context, not fragments
4. **Cross-references**: Link to related documents with relative paths
5. **Field-level detail**: List actual database columns with types
6. **Route specifics**: Include HTTP method, path, controller@method
7. **Edge cases**: Document conditional logic and exceptions
8. **File paths**: Always include paths to relevant source files

---

## Success Criteria

Documentation is complete when:

1. [ ] Anyone can explain what SS Data does by reading only `00_Overview/`
2. [ ] Anyone can modify any feature by reading only its domain docs
3. [ ] No feature requires reading source code to understand its purpose
4. [ ] All routes are documented with request/response formats
5. [ ] All models are documented with relationships
6. [ ] All services are documented with methods and usage
7. [ ] New developers can onboard using documentation alone

---

## Estimated Effort

| Phase | Documents | Est. Time |
|-------|-----------|-----------|
| Phase 1: Foundation | 6 documents | 4-6 hours |
| Phase 2: System | 4 documents | 2-3 hours |
| Phase 3: Domains | 8 domain updates | 8-12 hours |
| Phase 4: Reference | 4 documents | 3-4 hours |
| Phase 5: Cleanup | Final polish | 1-2 hours |
| **Total** | **~22 documents** | **18-27 hours** |

---

## Maintenance Guidelines

To keep documentation current as the app grows:

1. **New Feature Rule**: No feature is complete without documentation
2. **PR Checklist**: Include "docs updated" in code review
3. **Quarterly Review**: Check for stale documentation
4. **Version Tags**: Date major document updates
5. **AI Validation**: Periodically test if AI can complete tasks from docs alone

---

## Next Steps

1. Review and approve this plan
2. Begin Phase 1 (Foundation Documents)
3. Iterate based on AI agent testing

---

## Progress Tracking

### Phase 1: Foundation Documents ✅ COMPLETE
- [x] 1.1 `docs/README.md`
- [x] 1.2 `00_Overview/SYSTEM_OVERVIEW.md`
- [x] 1.3 `00_Overview/BUSINESS_CONTEXT.md`
- [x] 1.4 `00_Overview/DATA_MODEL.md`
- [x] 1.5 `00_Overview/DOMAIN_MAP.md`
- [x] 1.6 `00_Overview/GLOSSARY.md`

### Phase 2: System Documentation ✅ COMPLETE
- [x] 2.1 Update `01_System/ARCHITECTURE.md`
- [x] 2.2 Create `01_System/CODE_PATTERNS.md`
- [x] 2.3 Create `01_System/SECURITY.md`
- [x] 2.4 Rename to `01_System/AI_INTEGRATION.md`

### Phase 3: Domain Documentation ✅ COMPLETE
- [x] 3.1 Universities domain (consolidate)
- [x] 3.2 Academics domain (consolidate)
- [x] 3.3 Employers domain (expand)
- [x] 3.4 Surveys domain (consolidate + wizard docs)
- [x] 3.5 Planning domain (new)
- [x] 3.6 Settings domain (add OPTIONS_SYSTEM)
- [x] 3.7 Auth domain (expand)
- [x] 3.8 Utilities domain (expand)

### Phase 4: Reference Documentation ✅ COMPLETE
- [x] 4.1 `03_Reference/ROUTES.md`
- [x] 4.2 `03_Reference/MODELS.md`
- [x] 4.3 `03_Reference/SERVICES.md`
- [x] 4.4 `03_Reference/DATABASE_SCHEMA.md`

### Phase 5: Cleanup & Finalization ✅ COMPLETE
- [x] 5.1 Archive deprecated docs (moved to 99_Archive/)
- [x] 5.2 Update internal links (README.md updated)
- [x] 5.3 Delete old INDEX.md
- [x] 5.4 Final consistency review
