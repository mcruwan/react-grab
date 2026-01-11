# Plan Section Guide

> Documentation for the Survey Plan feature - quota planning by region, country, and university.

---

## 1. Purpose & Objective

### What Is the Plan Section?

The Plan section is a **quota planning tool** that helps you:
- Set targets for how many academics need to be added to the survey
- Organize targets by **region** → **country** → **university**
- Track progress toward those targets
- Ensure geographic diversity in survey participation

### Why Plan?

When running a QS Academic Reputation Survey campaign, you need academics from diverse geographic regions. The Plan helps you:
1. **Set a total target** (e.g., 600 academics)
2. **Distribute across regions** (e.g., 150 per region)
3. **Allocate to countries** based on university availability
4. **Select specific universities** to source academics from
5. **Track progress** as you add academics to the survey

---

## 2. Key Concepts

### Hierarchy

```
Plan
├── Region (e.g., Asia Pacific)
│   ├── Country (e.g., India)
│   │   ├── University (e.g., IIT Delhi)
│   │   ├── University (e.g., IIT Bombay)
│   │   └── ...
│   ├── Country (e.g., Sri Lanka)
│   │   ├── University (e.g., University of Colombo)
│   │   └── ...
│   └── ...
├── Region (e.g., Europe)
│   └── ...
└── ...
```

### Quotas at Each Level

| Level | Quota Meaning |
|-------|---------------|
| **Plan Total** | Overall target (e.g., 600 academics) |
| **Region** | Target for that region (e.g., Asia Pacific = 200) |
| **Country** | Target for that country (e.g., India = 50, Sri Lanka = 10) |

**Note:** Country quotas should ideally add up to the region quota. The system provides balancing suggestions but this is optional.

### Progress

**Progress = Number of academics added to the survey** from the plan's universities.

This is tracked at the planning stage - it counts academics in the Participations list, not survey completions.

---

## 3. QS Methodology Regions

The system uses QS methodology regions:

| Region | Countries (Examples) |
|--------|----------------------|
| **Asia Pacific** | China, Japan, India, Singapore, Malaysia, etc. |
| **Europe** | UK, Germany, France, Italy, Spain, etc. |
| **North America** | USA, Canada |
| **Latin America** | Brazil, Mexico, Argentina, Chile, etc. |
| **Middle East & Africa** | UAE, Saudi Arabia, South Africa, Egypt, etc. |
| **Oceania** | Australia, New Zealand |

When you add a country to the plan, it's automatically grouped into the correct region.

---

## 4. Workflow

### Typical Workflow Order

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                           PLAN WORKFLOW                                      │
├─────────────────────────────────────────────────────────────────────────────┤
│                                                                              │
│  STEP 1: CREATE PLAN                                                        │
│  ├── Give the plan a name                                                   │
│  ├── Optionally copy from a previous year's plan                            │
│  └── Set description/notes                                                  │
│                                                                              │
│  STEP 2: SET REGION QUOTAS                                                  │
│  ├── Decide total target (e.g., 600)                                        │
│  └── Distribute across regions (e.g., 150 each for 4 regions)               │
│                                                                              │
│  STEP 3: ADD COUNTRIES                                                      │
│  ├── Select countries within each region                                    │
│  └── Countries are automatically grouped by region                          │
│                                                                              │
│  STEP 4: SET COUNTRY QUOTAS                                                 │
│  ├── Allocate based on university availability                              │
│  ├── India (many universities) → higher quota                               │
│  └── Sri Lanka (fewer universities) → lower quota                           │
│                                                                              │
│  STEP 5: ADD UNIVERSITIES                                                   │
│  ├── Select specific universities within each country                       │
│  ├── These are "target universities" to source academics from               │
│  └── Mark key universities as "preselected" for easy tracking               │
│                                                                              │
│  STEP 6: ADD ACADEMICS TO SURVEY                                            │
│  ├── Go to "Add Participants" in the survey                                 │
│  ├── Select academics from the planned universities                         │
│  └── Progress is tracked automatically                                      │
│                                                                              │
└─────────────────────────────────────────────────────────────────────────────┘
```

---

## 5. Plan Pages

### 5.1 Plan Overview

**Location:** `/qs-surveys/{id}/plan`

Shows:
- Plan summary and statistics
- Progress by region
- Total progress vs target
- Quick links to manage countries and universities

### 5.2 Countries Page

**Location:** `/qs-surveys/{id}/plan/countries`

This is the **main planning page** where you:

#### Add Countries
1. Select a country from the dropdown
2. Set initial quota (optional)
3. Click "Add Country"

The country is automatically placed in the correct QS region.

#### Set Quotas
- **Region quota**: Click on region header to set target
- **Country quota**: Edit each country's target quota

#### Quota Balancing
The system shows if country quotas don't match region quota:
- **Gap shown** when sum of country quotas ≠ region target
- **Suggestions available** to redistribute evenly
- **Optional** - you can distribute as you see fit

#### Per-Country Actions
| Action | Description |
|--------|-------------|
| **Edit Quota** | Change target number |
| **Add Notes** | Add planning notes |
| **Remove** | Remove country from plan |

### 5.3 Universities Page

**Location:** `/qs-surveys/{id}/plan/universities`

Manage which universities to source academics from.

#### Add Universities
1. Select a country (filter)
2. Search for universities in that country
3. Click to add university to plan

#### University Information Shown
- University name and city
- QS ranking (if available)
- Number of academics in database
- Number of academics with previous survey participation
- Data completeness score

#### Filters
| Filter | Purpose |
|--------|---------|
| **Country** | Filter by plan country |
| **Search** | Search by university name |
| **Status** | In Survey / Not in Survey |
| **Preselected** | Yes / No / All |

#### Preselected Flag

**What is Preselected?**

A convenience flag to mark universities that are priority targets. When you add a new university specifically for this survey, mark it as "preselected" so you can:
- Filter to see only preselected universities
- Quickly identify priority institutions
- Track which universities were specifically targeted

**Usage:** When you import or add a new university that you specifically want in this survey, mark it as preselected. This helps when returning to the plan later.

### 5.4 Progress Page

**Location:** `/qs-surveys/{id}/plan/progress`

Dashboard showing:
- Overall progress vs target
- Progress by region (with percentages)
- Progress by country
- Visual progress bars

---

## 6. Copy from Previous Plan

### Purpose

Save time by copying last year's plan structure.

### What Gets Copied

| Copied | Not Copied |
|--------|------------|
| ✅ Regions and quotas | ❌ Progress (starts at 0) |
| ✅ Countries and quotas | ❌ Plan status (set to Draft) |
| ✅ Universities | |
| ✅ Notes | |

### How to Copy

1. Go to Plan section (when no plan exists)
2. Select "Copy from existing plan"
3. Choose source plan (e.g., QS AR 2026)
4. Give new plan a name
5. Click Initialize

After copying, adjust quotas as needed for the new year.

---

## 7. Example Scenario

### Goal: 600 Academics for QS AR 2027

**Step 1: Distribute by Region**

| Region | Target |
|--------|--------|
| Asia Pacific | 200 |
| Europe | 150 |
| North America | 100 |
| Latin America | 80 |
| Middle East & Africa | 50 |
| Oceania | 20 |
| **Total** | **600** |

**Step 2: Allocate by Country (Asia Pacific Example)**

| Country | Universities Available | Target |
|---------|------------------------|--------|
| India | 50+ | 60 |
| China | 40+ | 50 |
| Japan | 30+ | 30 |
| South Korea | 25+ | 25 |
| Singapore | 6 | 10 |
| Malaysia | 15+ | 15 |
| Others | Various | 10 |
| **Total** | | **200** |

**Step 3: Select Universities (India Example)**

| University | Academics in DB | Target |
|------------|-----------------|--------|
| IIT Delhi | 25 | 6 |
| IIT Bombay | 30 | 6 |
| IISc Bangalore | 20 | 6 |
| University of Delhi | 15 | 6 |
| ... (more) | ... | ... |
| **Total** | | **60** |

**Step 4: Add Academics**

Go to Participations → Add Participants → Select academics from these universities.

---

## 8. Data Models

### QsPlan
- Links to a specific survey
- Has name, status (draft/active/completed), description, notes
- Can be copied from another plan

### QsPlanRegion
- Belongs to a plan
- Has region slug (e.g., `asia_pacific`)
- Has target quota

### QsPlanCountry
- Belongs to a plan and region
- Has country code, target quota, notes
- `is_accepted` flag for quota balancing

### QsPlanUniversity
- Belongs to a plan and country
- Links to University model
- `is_preselected` flag for priority tracking
- Has notes

---

## 9. Routes Reference

| Route | Method | Description |
|-------|--------|-------------|
| `/qs-surveys/{id}/plan` | GET | Plan overview |
| `/qs-surveys/{id}/plan/initialize` | POST | Create new plan |
| `/qs-surveys/{id}/plan/countries` | GET | Countries management |
| `/qs-surveys/{id}/plan/countries` | POST | Add country |
| `/qs-surveys/{id}/plan/universities` | GET | Universities management |
| `/qs-surveys/{id}/plan/universities` | POST | Add university |
| `/qs-surveys/{id}/plan/progress` | GET | Progress dashboard |

---

## 10. Tips

1. **Start with regions** - Set region quotas first to establish the overall structure
2. **Consider university availability** - Countries with more universities can have higher quotas
3. **Use previous year data** - Copy from last year's plan and adjust
4. **Track preselected** - Mark priority universities to stay organized
5. **Check progress regularly** - Monitor the Progress page as you add academics
6. **Balance is optional** - Country quotas don't have to exactly match region quota

---

## Related Documentation

- **[Survey Management Guide](./SURVEY_MANAGEMENT_GUIDE.md)** - Overall survey system documentation
- **[QS Regions Configuration](../../../config/qs_regions.php)** - Region and country mappings

---

*Last Updated: January 2026*
