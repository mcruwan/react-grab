# QS Global Employer Survey - Flow Diagrams

> **📊 FLOW DIAGRAMS:** Complete visual representation of the QS Global Employer Survey conditional logic and page flow

**Documentation Date:** December 25, 2025  
**Related Document:** [QS_EMPLOYER_SURVEY_COMPLETE_V2.md](./QS_EMPLOYER_SURVEY_COMPLETE_V2.md)

---

## Survey Flow Overview

The Employer Survey contains multiple conditional branches and dynamic content. See detailed flow diagrams below.

### Complete Survey Flow Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                    START: PAGE 1                                │
│              Welcome & Demographics                             │
│  • Name, Email, Company Details                                 │
│  • LinkedIn, Website                                            │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                       PAGE 2                                    │
│              Role Category Selection                            │
│  • Single selection from 7 role types                           │
│    - C-level, Director, HR/Recruitment, Manager                 │
│    - Consultant/Advisor, Analyst/Specialist                     │
│    - Administrator/Coordinator                                  │
│                                                                 │
│          *** CRITICAL DECISION POINT ***                        │
└─────────────────┬───────────────────────────────────────────────┘
                  │
        ┌─────────┴─────────┐
        │                   │
        ▼                   ▼
┌──────────────────┐  ┌──────────────────┐
│ PATH A:          │  │ PATH B:          │
│ Senior Roles     │  │ Junior Roles     │
│                  │  │                  │
│ • C-level        │  │ • Consultant     │
│ • Director       │  │ • Analyst        │
│ • HR/Recruitment │  │ • Administrator  │
│ • Manager        │  │                  │
└────────┬─────────┘  └────────┬─────────┘
         │                     │
         │                     ▼
         │            ┌────────────────────┐
         │            │  PAGE 3A           │
         │            │  Management Q+Demos│
         │            │ • "Supervise staff"│
         │            │ • Location         │
         │            │ • Gender           │
         │            │ • Education        │
         │            └────────┬───────────┘
         │                     │
         ▼                     │
┌────────────────────┐         │
│  PAGE 3B           │         │
│  Demographics Only │         │
│ • Location         │         │
│ • Gender           │         │
│ • Education        │         │
└────────┬───────────┘         │
         │                     │
         └──────┬──────────────┘
                │
                ▼
     ┌──────────────────┐
     │ Education Level  │
     │ from Page 3?     │
     └──────┬───────────┘
            │
    ┌───────┴───────────────┐
    │                       │
    ▼                       ▼
┌────────────┐      ┌────────────────┐
│ Secondary  │      │ Undergraduate/ │
│            │      │ Masters/       │
│            │      │ Doctoral/Other │
└─────┬──────┘      └────────┬───────┘
      │                      │
      │                      ▼
      │             ┌────────────────┐
      │             │    PAGE 4      │
      │             │ Graduation     │
      │             │ Timing         │
      │             │ • How long ago?│
      │             └────────┬───────┘
      │                      │
      └──────────┬───────────┘
                 │
                 ▼
┌─────────────────────────────────────────────────────────────────┐
│                       PAGE 5                                    │
│              Main Industry Selection                            │
│  • Single selection from 26 industry options                    │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                       PAGE 6                                    │
│              Organisation Size                                  │
│  • Single selection from 6 size categories                      │
│    (1-9 employees → 2500+ employees)                            │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                       PAGE 7                                    │
│            Hiring Decision Levels                               │
│  • Multiple selection from 5 options:                           │
│    - Undergraduate graduates                                    │
│    - Masters (non-business)                                     │
│    - Masters (business/MBA)                                     │
│    - Doctoral graduates                                         │
│    - Not involved                                               │
│                                                                 │
│          *** CRITICAL DECISION POINT #2 ***                     │
└─────────────────┬───────────────────────────────────────────────┘
                  │
        ┌─────────┴─────────┬─────────────────┐
        │                   │                 │
        ▼                   ▼                 ▼
┌──────────────┐   ┌──────────────┐  ┌──────────────┐
│ "Not         │   │ MBA Selected │  │ Other Levels │
│  involved"   │   │ (with or     │  │ Selected     │
│              │   │  without     │  │ (no MBA)     │
│              │   │  others)     │  │              │
└──────┬───────┘   └──────┬───────┘  └──────┬───────┘
       │                  │                 │
       │                  ▼                 │
       │         ┌────────────────┐         │
       │         │    PAGE 8      │         │
       │         │ Graduate Bus.  │         │
       │         │ Programs       │         │
       │         │ • MBA types    │         │
       │         └────────┬───────┘         │
       │                  │                 │
       │                  ▼                 ▼
       │         ┌────────────────┐  ┌──────────────┐
       │         │    PAGE 9      │  │   PAGE 8     │
       │         │ Regional Exp.  │  │ Regional Exp.│
       │         │ (after MBA)    │  │ (direct)     │
       │         └────────┬───────┘  └──────┬───────┘
       │                  │                 │
       └──────────────────┴─────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 10                                      │
│           Top Universities Nomination                           │
│  • 10 domestic universities (autocomplete)                      │
│  • 30 international universities (autocomplete)                 │
│  • Filtered by regional experience from Page 7/8/9              │
│                                                                 │
│          *** ALL PATHS CONVERGE HERE ***                        │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 11                                      │
│    Discipline Selection & Specializations                       │
│  • Optional text area for additional universities               │
│  • 54 main disciplines (checkboxes)                             │
│  • Conditional Specializations (appear if parent selected):     │
│    ├─ Engineering → 8 specializations                           │
│    ├─ Performing Arts → 6 specializations                       │
│    ├─ Art & Design → 9 specializations                          │
│    ├─ Computer Science → 11 specializations                     │
│    └─ Business & Administration → 17 specializations            │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 12                                      │
│              Hiring Functions                                   │
│  • 16 function checkboxes (Consultancy, Finance, IT, etc.)      │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 13                                      │
│          Skills Importance Rating                               │
│  • 19 skills rated as matrix:                                   │
│    - Not important / Important / Very important                 │
│  • Skills: Ethics, Critical thinking, Leadership, etc.          │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 14                                      │
│     Skills Satisfaction Rating (Country-based)                  │
│  • Same 19 skills rated as matrix:                              │
│    - Not satisfied / Satisfied / Very satisfied                 │
│  • "For graduates of universities in [COUNTRY]..."             │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 15                                      │
│       Most Active Recruitment University                        │
│  • Single university selection (autocomplete search)            │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 16                                      │
│  Skills Satisfaction Rating (Most Active University)            │
│  • Same 19 skills rated as matrix:                              │
│    - Not satisfied / Satisfied / Very satisfied                 │
│  • "Based on the university you most actively recruit from"     │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 17                                      │
│         International Study Experience                          │
│  • Yes / No radio button                                        │
│  • "Do you actively seek or attribute value to international    │
│    study experience when recruiting graduates?"                 │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 18                                      │
│         Occupational Categories Selection                       │
│  • 41 occupational categories (checkboxes)                      │
│  • Account Manager, Data Scientists, Engineers, etc.            │
│                                                                 │
│          *** DETERMINES PAGE 19 CONTENT ***                     │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 19                                      │
│         Skills Selection by Occupation                          │
│  • 200+ skills (checkboxes) - DYNAMICALLY FILTERED             │
│  • Skills shown based on Page 18 selections                     │
│  • Accounting, AI, Engineering, Data Science skills, etc.       │
│                                                                 │
│          *** DETERMINES PAGES 20-21 CONTENT ***                 │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 20                                      │
│   Skills Satisfaction by Country - DYNAMIC                      │
│  • Only skills selected on Page 19 are shown                    │
│  • Matrix: Not satisfied / Satisfied / Very satisfied           │
│  • "For graduates of universities in [COUNTRY]..."             │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 21                                      │
│   Skills Satisfaction by Most Active Uni - DYNAMIC             │
│  • Only skills selected on Page 19 are shown                    │
│  • Matrix: Not satisfied / Satisfied / Very satisfied           │
│  • "Based on university you most actively recruit from"         │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 22                                      │
│         Contact Preferences and Consent                         │
│  • 3 optional consent checkboxes:                               │
│    - Receive insights from QS                                   │
│    - Further research contact                                   │
│    - Future survey participation                                │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 23                                      │
│          Survey Completion / Thank You                          │
│  • Survey Complete ✓                                            │
└─────────────────────────────────────────────────────────────────┘
```

---

## Detailed Conditional Logic Diagrams

### 1. Page 2-3: Role Category → Demographics Flow

```
┌──────────────────────────────────────┐
│  PAGE 2: Role Category Selection     │
└───────────┬──────────────────────────┘
            │
            ├────────────────────────────────────────┐
            │                                        │
            ▼                                        ▼
   ┌────────────────────┐              ┌────────────────────┐
   │ PATH A:            │              │ PATH B:            │
   │ Senior Roles       │              │ Junior Roles       │
   │                    │              │                    │
   │ • C-level          │              │ • Consultant/      │
   │ • Director         │              │   Advisor          │
   │ • HR/Recruitment   │              │ • Analyst/         │
   │ • Manager          │              │   Specialist       │
   │                    │              │ • Administrator/   │
   │                    │              │   Coordinator      │
   └────────┬───────────┘              └────────┬───────────┘
            │                                   │
            ▼                                   ▼
   ┌────────────────────┐              ┌────────────────────┐
   │ PAGE 3 SHOWS:      │              │ PAGE 3 SHOWS:      │
   │                    │              │                    │
   │ Demographics Only: │              │ 1. Management Q:   │
   │ • Location*        │              │    "Does your      │
   │ • Gender           │              │    role involve    │
   │ • Education*       │              │    supervising     │
   │ • Institution      │              │    staff?"         │
   │                    │              │    - Yes / No      │
   │                    │              │                    │
   │                    │              │ 2. Demographics:   │
   │                    │              │    • Location*     │
   │                    │              │    • Gender        │
   │                    │              │    • Education*    │
   │                    │              │    • Institution   │
   └────────────────────┘              └────────────────────┘
```

### 2. Page 3-4-5: Education Level → Graduation Timing Flow

```
┌──────────────────────────────────────┐
│  PAGE 3: Education Attainment        │
│  Selected                            │
└───────────┬──────────────────────────┘
            │
            ├────────────────────────────────────────┐
            │                                        │
            ▼                                        ▼
   ┌────────────────────┐              ┌────────────────────┐
   │ User selects:      │              │ User selects:      │
   │ "Secondary"        │              │ • Undergraduate    │
   │                    │              │ • Masters          │
   │                    │              │ • Doctoral         │
   │                    │              │ • Other            │
   │                    │              │ • None             │
   └────────┬───────────┘              └────────┬───────────┘
            │                                   │
            │ Skip to Page 5                    │
            │                                   ▼
            │                          ┌────────────────────┐
            │                          │ PAGE 4:            │
            │                          │ Graduation Timing  │
            │                          │                    │
            │                          │ "How long ago did  │
            │                          │  you finish your   │
            │                          │  last [degree]     │
            │                          │  course?"          │
            │                          │                    │
            │                          │ • <1 year          │
            │                          │ • 1-5 years        │
            │                          │ • 6-10 years       │
            │                          │ • 11-15 years      │
            │                          │ • 16-20 years      │
            │                          │ • >20 years        │
            │                          └────────┬───────────┘
            │                                   │
            └────────────┬──────────────────────┘
                         │
                         ▼
            ┌────────────────────────────┐
            │       PAGE 5:              │
            │  Main Industry Selection   │
            │  (All paths converge)      │
            └────────────────────────────┘
```

### 3. Page 7-8-9: Hiring Levels → Regional Experience Flow (COMPLEX)

```
┌─────────────────────────────────────────────────────────────┐
│         PAGE 7: Hiring Decision Levels                      │
│         (User can select multiple)                          │
└───────────┬─────────────────────────────────────────────────┘
            │
            │ User selections analyzed:
            │
    ┌───────┴───────────────┬─────────────────┬───────────────┐
    │                       │                 │               │
    ▼                       ▼                 ▼               ▼
┌────────────┐      ┌────────────┐   ┌────────────┐  ┌────────────┐
│ SCENARIO 1 │      │ SCENARIO 2 │   │ SCENARIO 3 │  │ SCENARIO 4 │
│            │      │            │   │            │  │            │
│ Selected:  │      │ Selected:  │   │ Selected:  │  │ Selected:  │
│ "Not       │      │ MBA + Other│   │ MBA Only   │  │ Non-MBA    │
│ involved"  │      │ levels     │   │            │  │ levels     │
│            │      │            │   │            │  │ only       │
└─────┬──────┘      └─────┬──────┘   └─────┬──────┘  └─────┬──────┘
      │                   │                │               │
      │ Skip to Page 10   │                │               │
      │                   │                │               │
      │                   ▼                ▼               │
      │          ┌────────────────┐ ┌──────────────┐      │
      │          │    PAGE 8      │ │   PAGE 8     │      │
      │          │ Graduate Bus.  │ │ Graduate Bus.│      │
      │          │ Programs:      │ │ Programs:    │      │
      │          │ • MBA          │ │ • MBA        │      │
      │          │ • Executive MBA│ │ • Exec MBA   │      │
      │          │ • Online MBA   │ │ • Online MBA │      │
      │          │ • + 10 more    │ │ • + 10 more  │      │
      │          └────────┬───────┘ └──────┬───────┘      │
      │                   │                │              │
      │                   ▼                ▼              ▼
      │          ┌────────────────┐ ┌──────────────┐ ┌──────────────┐
      │          │    PAGE 9      │ │   PAGE 9     │ │   PAGE 8     │
      │          │ Regional Exp.  │ │ Regional Exp.│ │ Regional Exp.│
      │          │ (after MBA pg) │ │ (after MBA)  │ │ (direct)     │
      │          │                │ │              │ │              │
      │          │ Regions:       │ │ Regions:     │ │ Regions:     │
      │          │ • US & Canada  │ │ • US & Can   │ │ • US & Can   │
      │          │ • W/N Europe   │ │ • W/N Europe │ │ • W/N Europe │
      │          │ • Middle East  │ │ • Mid East   │ │ • Mid East   │
      │          │ • Africa       │ │ • Africa     │ │ • Africa     │
      │          │ • Latin Am.    │ │ • Latin Am.  │ │ • Latin Am.  │
      │          │ • C/E Europe   │ │ • C/E Europe │ │ • C/E Europe │
      │          │ • Asia/AU/NZ   │ │ • Asia/AU/NZ │ │ • Asia/AU/NZ │
      │          │ • All Regions  │ │ • All Regions│ │ • All Regions│
      │          └────────┬───────┘ └──────┬───────┘ └──────┬───────┘
      │                   │                │               │
      └───────────────────┴────────────────┴───────────────┘
                          │
                          ▼
             ┌────────────────────────────┐
             │       PAGE 10:             │
             │  Top Universities          │
             │  (All paths converge)      │
             │                            │
             │  • 10 domestic unis        │
             │  • 30 international unis   │
             │  • Filtered by regions     │
             │    selected in Pages 7-9   │
             └────────────────────────────┘

DETAILED LOGIC:
┌─────────────────────────────────────────────────────────────┐
│ IF "Not involved" selected:                                │
│ ─────────────────────────────────────────────────────────── │
│ Page 7 → Skip to Page 10                                    │
│                                                             │
│ IF MBA + Other hiring levels selected:                     │
│ ─────────────────────────────────────────────────────────── │
│ Page 7 → Page 8 (MBA Programs) → Page 9 (Regional) → P10   │
│                                                             │
│ IF MBA Only selected:                                      │
│ ─────────────────────────────────────────────────────────── │
│ Page 7 → Page 8 (MBA Programs) → Page 9 (Regional) → P10   │
│                                                             │
│ IF Non-MBA hiring levels only:                            │
│ ─────────────────────────────────────────────────────────── │
│ Page 7 → Page 8 (Regional Experience directly) → Page 10   │
│                                                             │
│ *** ALL PATHS CONVERGE AT PAGE 10 ***                     │
└─────────────────────────────────────────────────────────────┘
```

### 4. Page 11: Discipline Selection with Conditional Specializations

```
┌─────────────────────────────────────────────────────────────┐
│               PAGE 11: Main Disciplines                     │
│                 (54 checkboxes)                             │
└───────────┬─────────────────────────────────────────────────┘
            │
            │ User selects disciplines...
            │
    ┌───────┴───────────────────────────────────────┐
    │                                               │
    ▼                                               ▼
┌────────────────────────────┐    ┌────────────────────────────┐
│ If "Engineering"           │    │ If "Performing Arts"       │
│ selected                   │    │ selected                   │
└────────┬───────────────────┘    └────────┬───────────────────┘
         │                                 │
         ▼                                 ▼
┌────────────────────────────┐    ┌────────────────────────────┐
│ SHOW: Engineering Spec.    │    │ SHOW: Performing Arts Spec.│
│ • Aeronautical & Aerospace │    │ • Dance                    │
│ • Chemical                 │    │ • Drama                    │
│ • Civil & Structural       │    │ • Film                     │
│ • Electrical & Electronic  │    │ • Music                    │
│ • Mechanical               │    │ • Other                    │
│ • Mineral & Mining         │    │ • None                     │
│ • Manufacturing            │    └────────────────────────────┘
│ • Any                      │
└────────────────────────────┘    ┌────────────────────────────┐
                                  │ If "Art & Design"          │
    ┌────────────────────────┐    │ selected                   │
    │ If "Computer Science"  │    └────────┬───────────────────┘
    │ selected               │             │
    └────────┬───────────────┘             ▼
             │                    ┌────────────────────────────┐
             ▼                    │ SHOW: Art & Design Spec.   │
    ┌────────────────────────┐    │ • Fashion design           │
    │ SHOW: Computer Sci.      │    │ • Graphic design           │
    │ • AI                   │    │ • Painting                 │
    │ • Data Analytics       │    │ • Photography              │
    │ • Data Science         │    │ • Printmaking              │
    │ • Hardware & Arch      │    │ • Sculpture                │
    │ • Information Systems  │    │ • UX Design                │
    │ • Machine Learning     │    │ • Other                    │
    │ • Software Engineering │    │ • None                     │
    │ • UX Design            │    └────────────────────────────┘
    │ • Visual Computing     │
    │ • Other                │    ┌────────────────────────────┐
    │ • None                 │    │ If "Business & Management" │
    └────────────────────────┘    │ selected                   │
                                  └────────┬───────────────────┘
                                           │
                                           ▼
                                  ┌────────────────────────────┐
                                  │ SHOW: Business Spec.       │
                                  │ • Accounting               │
                                  │ • Management               │
                                  │ • Business Analytics       │
                                  │ • Marketing                │
                                  │ • Operations Management    │
                                  │ • Finance / Economics      │
                                  │ • Real Estate              │
                                  │ • Healthcare               │
                                  │ • Strategy                 │
                                  │ • Human Resources          │
                                  │ • Supply Chain             │
                                  │ • International Trade      │
                                  │ • Sustainability (CSR)     │
                                  │ • Law                      │
                                  │ • Technology               │
                                  │ • Leadership               │
                                  │ • None                     │
                                  └────────────────────────────┘
```

### 5. Page 18-19-20-21: Dynamic Skills Filtering Flow (CRITICAL)

```
┌─────────────────────────────────────────────────────────────┐
│         PAGE 18: Occupational Categories                    │
│         (41 occupation checkboxes)                          │
│  e.g., Data Scientists, Software Developers, Engineers...   │
└───────────┬─────────────────────────────────────────────────┘
            │
            │ User selections DETERMINE next page content
            │
            ▼
┌─────────────────────────────────────────────────────────────┐
│         PAGE 19: Skills Selection by Occupation             │
│         DYNAMICALLY FILTERED (200+ possible skills)         │
│                                                             │
│  If selected: Data Scientists, AI Developers                │
│  → Shows: AI, Machine Learning, Python, Data Science, etc.  │
│                                                             │
│  If selected: Engineers                                     │
│  → Shows: CAD, Engineering Design, Materials Science, etc.  │
│                                                             │
│  If selected: Financial Analysts                           │
│  → Shows: Financial Analysis, Accounting, Excel, etc.       │
│                                                             │
│  *** Skills shown based on Page 18 selections ***           │
└───────────┬─────────────────────────────────────────────────┘
            │
            │ User selects skills from filtered list
            │
            ▼
┌─────────────────────────────────────────────────────────────┐
│         PAGE 20: Skills Satisfaction by Country             │
│         DYNAMICALLY FILTERED (based on Page 19)             │
│                                                             │
│  ONLY the skills selected on Page 19 appear here            │
│                                                             │
│  Example:                                                   │
│  If Page 19 selected: Python, Machine Learning, Data Sci    │
│  → Page 20 shows ONLY those 3 skills for rating:           │
│     - Python: Not satisfied / Satisfied / Very satisfied    │
│     - Machine Learning: Not satisfied / Satisfied / Very    │
│     - Data Science: Not satisfied / Satisfied / Very        │
│                                                             │
│  Context: "For graduates of universities in [COUNTRY]..."  │
└───────────┬─────────────────────────────────────────────────┘
            │
            ▼
┌─────────────────────────────────────────────────────────────┐
│         PAGE 21: Skills Satisfaction by Active Uni          │
│         DYNAMICALLY FILTERED (based on Page 19)             │
│                                                             │
│  Same as Page 20 - ONLY skills from Page 19 shown           │
│                                                             │
│  Context: "Based on university you most actively recruit    │
│            from..."                                         │
└─────────────────────────────────────────────────────────────┘

DYNAMIC FILTERING LOGIC:
┌─────────────────────────────────────────────────────────────┐
│ Page 18: Employer selects occupational categories          │
│          ↓                                                  │
│ Page 19: System filters 200+ skills to show only relevant  │
│          skills for selected occupations                    │
│          ↓                                                  │
│ Pages 20-21: System shows ONLY the skills employer         │
│              selected on Page 19 for satisfaction rating    │
│                                                             │
│ Example Flow:                                               │
│ Page 18: Select "Data Scientists" + "Software Developers"  │
│ Page 19: Shows ~50 relevant skills (filtered from 200+)    │
│          Employer selects: Python, Java, Machine Learning   │
│ Page 20: Shows only Python, Java, Machine Learning         │
│ Page 21: Shows only Python, Java, Machine Learning         │
└─────────────────────────────────────────────────────────────┘
```

---

## Related Documentation

- [Complete Survey Documentation](./QS_EMPLOYER_SURVEY_COMPLETE_V2.md) - Detailed page-by-page field documentation
- [Domain Overview](./README.md) - Employers domain structure and implementation

