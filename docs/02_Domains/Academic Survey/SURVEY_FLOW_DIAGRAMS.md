# Academic Survey Flow Diagrams

This document provides a comprehensive visual overview of the QS Global Academic Survey's conditional logic and page flow. It is a supplementary document to the main [QS Global Academic Survey - Complete Documentation (V2)](QS_ACADEMIC_SURVEY_COMPLETE_V2.md).

---

## Survey Flow Overview

The Academic Survey contains multiple conditional branches. See detailed flow diagrams below.

### Complete Survey Flow Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                    START: PAGE 1                                │
│              Welcome & Personal Details                         │
│  • Name, Email, Demographics, Job Classification                │
│  • Country/Territory [triggers location conditionals]           │
│  • Institution Search, Years in Academia                        │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                       PAGE 2                                    │
│              Knowledge Specification                            │
│  • Regional Knowledge (11 options)                              │
│  • Broad Subject Categories (select up to 2)                    │
│    - Arts & Humanities                                          │
│    - Engineering & Technology                                   │
│    - Life Sciences & Medicine                                   │
│    - Natural Sciences                                           │
│    - Social Sciences & Management                               │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                       PAGE 3                                    │
│               Specific Subjects                                 │
│  • Select up to 2 subjects (62 options)                         │
│  • Conditional Specialization Sections:                         │
│    ├─ Drama; Dance & Performing Arts → 6 sub-fields            │
│    ├─ Computer Science → 11 sub-fields                         │
│    ├─ Art & Design → 8 sub-fields                              │
│    └─ Business & Management Studies → 14 sub-fields            │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│             CONDITIONAL BRANCH #1                               │
│        Broad Category Voting (Pages 4-5)                        │
│                                                                 │
│  Based on PAGE 2 selections, show 0-2 voting pages:            │
│                                                                 │
│  ┌─────────────────────────────────────────────────────┐       │
│  │ PAGE 4: Life Sciences & Medicine                    │       │
│  │ (if selected in Page 2)                             │       │
│  │ • 10 domestic universities                          │       │
│  │ • 30 international universities                     │       │
│  └─────────────────────────────────────────────────────┘       │
│                                                                 │
│  ┌─────────────────────────────────────────────────────┐       │
│  │ PAGE 5: Social Sciences & Management                │       │
│  │ (if selected in Page 2)                             │       │
│  │ • 10 domestic universities                          │       │
│  │ • 30 international universities                     │       │
│  └─────────────────────────────────────────────────────┘       │
│                                                                 │
│  [Similar pages for Arts & Humanities, Engineering,            │
│   Natural Sciences if selected]                                │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                       PAGE 6                                    │
│            Influence Factors Rating                             │
│  • 13 factors rated 1-5 (No Influence → Strong Influence)       │
│  • Research only - NOT used in rankings                         │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│             CONDITIONAL BRANCH #2                               │
│       Subject-Specific Voting (Pages 7-8)                       │
│                                                                 │
│  Based on PAGE 3 selections, show 0-2 voting pages:            │
│                                                                 │
│  ┌─────────────────────────────────────────────────────┐       │
│  │ PAGE 7: Accounting & Finance                        │       │
│  │ (if selected in Page 3)                             │       │
│  │ • Up to 10 leading institutions                     │       │
│  └─────────────────────────────────────────────────────┘       │
│                                                                 │
│  ┌─────────────────────────────────────────────────────┐       │
│  │ PAGE 8: Agriculture & Forestry                      │       │
│  │ (if selected in Page 3)                             │       │
│  │ • Up to 10 leading institutions                     │       │
│  └─────────────────────────────────────────────────────┘       │
│                                                                 │
│  [Similar pages for each of 60 other subjects if selected]     │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                       PAGE 9                                    │
│             Education Level Focus                               │
│  • Question text varies by Job Classification (Page 1)          │
│  • 6 options: Undergraduate, Masters, Doctoral,                 │
│    Executive/Continuing, All, Other                             │
│                                                                 │
│          *** CRITICAL DECISION POINT ***                        │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  │
        ┌─────────┴─────────┐
        │                   │
        ▼                   ▼
┌──────────────────┐  ┌──────────────────┐
│ If: Masters OR   │  │ If: Undergraduate│
│     All          │  │     Doctoral     │
│                  │  │     Executive    │
│                  │  │     Other        │
└────────┬─────────┘  └────────┬─────────┘
         │                     │
         ▼                     │
┌─────────────────────────────┐│
│       PAGE 10               ││
│    Business Schools         ││
│ • Up to 10 nominations      ││
└────────┬────────────────────┘│
         │                     │
         └──────┬──────────────┘
                │
                ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 14                                      │
│              Social Engagement                                  │
│  • 6 statements rated on 5-point Likert scale                   │
│  • Contributes to QS Sustainability Rankings (5%)               │
│                                                                 │
│  *** ALL PATHS CONVERGE HERE ***                                │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 14                                      │
│      Survey Completion & Optional Sections                      │
│  • Primary: "Submit answers and finalize survey"                │
│  • Optional: 3 additional survey sections                       │
│    (Your experience, Global students' flow, Online learning)    │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼ (if user clicks Submit)
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 14                                      │
│           Contact Preferences                                   │
│  • 3 optional contact consent checkboxes                        │
└─────────────────┬───────────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PAGE 14                                      │
│              Final Thank You                                    │
│  • Survey Complete ✓                                            │
└─────────────────────────────────────────────────────────────────┘
```

---

## Detailed Conditional Logic Diagrams

### 1. Page 1: Location Field Conditionals

```
┌──────────────────────────────────────┐
│  Country/Territory Selection         │
└───────────┬──────────────────────────┘
            │
            ├────────────────────────────────────────┐
            │                                        │
            ▼                                        ▼
   ┌────────────────────┐              ┌────────────────────┐
   │ User selects:      │              │ User selects:      │
   │ "United States"    │              │ "China Mainland"   │
   └────────┬───────────┘              └────────┬───────────┘
            │                                   │
            ▼                                   ▼
   ┌────────────────────┐              ┌────────────────────┐
   │ SHOW FIELD:        │              │ SHOW FIELD:        │
   │ State/Territory*   │              │ Province*          │
   │ (52 options)       │              │ (25 options)       │
   └────────────────────┘              └────────────────────┘
            │                                   │
            └────────────┬──────────────────────┘
                         │
                         ▼
            ┌────────────────────────────┐
            │ All other countries:       │
            │ NO additional field shown  │
            └────────────────────────────┘
```

### 2. Page 2-3: Subject Selection Flow

```
┌─────────────────────────────────────────────────────────────┐
│               PAGE 2: Broad Subject Categories              │
│                 (Select UP TO 2)                            │
└───────────┬─────────────────────────────────────────────────┘
            │
            ├─── Selections stored for Pages 4-5 generation
            │
            ▼
┌─────────────────────────────────────────────────────────────┐
│               PAGE 3: Specific Subjects                     │
│                 (Select UP TO 2 from 62)                    │
└───────────┬─────────────────────────────────────────────────┘
            │
            │
    ┌───────┴───────────────────────────────────────┐
    │                                               │
    ▼                                               ▼
┌────────────────────────────┐    ┌────────────────────────────┐
│ If "Drama; Dance &         │    │ If "Computer Science"      │
│ Performing Arts" selected  │    │ selected                   │
└────────┬───────────────────┘    └────────┬───────────────────┘
         │                                 │
         ▼                                 ▼
┌────────────────────────────┐    ┌────────────────────────────┐
│ SHOW: Specialization       │    │ SHOW: Specialization       │
│ • Dance                    │    │ • Artificial Intelligence  │
│ • Drama                    │    │ • Data Analytics           │
│ • Film                     │    │ • Data Science             │
│ • Music                    │    │ • Hardware & Architecture  │
│ • Other                    │    │ • Information Systems      │
│ • None                     │    │ • Machine Learning         │
└────────────────────────────┘    │ • Software Engineering     │
                                  │ • UX Design                │
    ┌────────────────────────┐    │ • Visual Computing         │
    │ If "Art & Design"      │    │ • Other                    │
    │ selected               │    │ • None                     │
    └────────┬───────────────┘    └────────────────────────────┘
             │
             ▼                     ┌────────────────────────────┐
    ┌────────────────────────┐    │ If "Business & Management  │
    │ SHOW: Specialization   │    │ Studies" selected          │
    │ • Fashion design       │    └────────┬───────────────────┘
    │ • Graphic design       │             │
    │ • Painting             │             ▼
    │ • Photography          │    ┌────────────────────────────┐
    │ • Printmaking          │    │ SHOW: Specialization       │
    │ • Sculpture            │    │ • Accounting               │
    │ • UX Design            │    │ • Business Analytics       │
    │ • Other                │    │ • Entrepreneurship         │
    │ • None                 │    │ • Finance/Economics        │
    └────────────────────────┘    │ • Healthcare               │
                                  │ • HR                       │
                                  │ • International Trade      │
                                  │ • Law                      │
                                  │ • Leadership               │
                                  │ • Management               │
                                  │ • Marketing                │
                                  │ • Operations Management    │
                                  │ • Real Estate              │
                                  │ • Strategy                 │
                                  │ • Supply Chain             │
                                  │ • Sustainability (CSR)     │
                                  │ • Technology               │
                                  │ • None                     │
                                  └────────────────────────────┘
```

### 3. Pages 4-5: Broad Category Voting (Conditional)

```
┌─────────────────────────────────────────────────────────────┐
│         PAGE 2: Broad Subject Categories Selected           │
│         (User can select 0, 1, or 2 categories)             │
└───────────┬─────────────────────────────────────────────────┘
            │
            │
    ┌───────┴───────────────┬─────────────────┬───────────────┐
    │                       │                 │               │
    ▼                       ▼                 ▼               ▼
┌────────────┐      ┌────────────┐   ┌────────────┐  ┌────────────┐
│ Selected:  │      │ Selected:  │   │ Selected:  │  │ Selected:  │
│ Life Sci.  │      │ Social Sci.│   │ Arts &     │  │ Engineer.  │
│ & Medicine │      │ & Mgmt     │   │ Humanities │  │ & Tech     │
└─────┬──────┘      └─────┬──────┘   └─────┬──────┘  └─────┬──────┘
      │                   │                │               │
      ▼                   ▼                ▼               ▼
┌─────────────────┐ ┌─────────────────┐ ┌──────────────┐ ┌──────────────┐
│ SHOW PAGE 4:    │ │ SHOW PAGE 5:    │ │ SHOW PAGE:   │ │ SHOW PAGE:   │
│ Life Sciences   │ │ Social Sciences │ │ Arts & Hum.  │ │ Engineering  │
│ Voting          │ │ Voting          │ │ Voting       │ │ Voting       │
│                 │ │                 │ │              │ │              │
│ • 10 domestic   │ │ • 10 domestic   │ │ • 10 dom.    │ │ • 10 dom.    │
│ • 30 intl.      │ │ • 30 intl.      │ │ • 30 intl.   │ │ • 30 intl.   │
│ • Other commend │ │ • Other commend │ │ • Other      │ │ • Other      │
└─────────────────┘ └─────────────────┘ └──────────────┘ └──────────────┘

EXAMPLES:
┌─────────────────────────────────────────────────────────────┐
│ Example 1: User selects "Life Sciences & Medicine" +       │
│            "Social Sciences & Management"                   │
│ Result: Shows Page 4 (Life Sci.) → Page 5 (Social Sci.)    │
└─────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────┐
│ Example 2: User selects only "Engineering & Technology"    │
│ Result: Shows Page 4 (Engineering) → Skip to Page 6        │
└─────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────┐
│ Example 3: User selects "Arts & Humanities" + "Natural Sci"│
│ Result: Shows Page 4 (Arts) → Page 5 (Natural Sci.)        │
└─────────────────────────────────────────────────────────────┘
```

### 4. Pages 7-8: Subject-Specific Voting (Conditional)

```
┌─────────────────────────────────────────────────────────────┐
│         PAGE 3: Specific Subjects Selected                  │
│         (User can select 0, 1, or 2 subjects)               │
└───────────┬─────────────────────────────────────────────────┘
            │
            │ For EACH selected subject, generate voting page
            │
    ┌───────┴───────────────┬─────────────────┬───────────────┐
    │                       │                 │               │
    ▼                       ▼                 ▼               ▼
┌────────────┐      ┌────────────┐   ┌────────────┐  ┌────────────┐
│ Selected:  │      │ Selected:  │   │ Selected:  │  │ Selected:  │
│ Accounting │      │ Computer   │   │ Medicine   │  │ Law        │
│ & Finance  │      │ Science    │   │            │  │            │
└─────┬──────┘      └─────┬──────┘   └─────┬──────┘  └─────┬──────┘
      │                   │                │               │
      ▼                   ▼                ▼               ▼
┌─────────────────┐ ┌─────────────────┐ ┌──────────────┐ ┌──────────────┐
│ SHOW PAGE 7:    │ │ SHOW PAGE:      │ │ SHOW PAGE:   │ │ SHOW PAGE:   │
│ Accounting &    │ │ Computer Sci.   │ │ Medicine     │ │ Law          │
│ Finance Voting  │ │ Voting          │ │ Voting       │ │ Voting       │
│                 │ │                 │ │              │ │              │
│ • Up to 10      │ │ • Up to 10      │ │ • Up to 10   │ │ • Up to 10   │
│   leading inst. │ │   leading inst. │ │   leading    │ │   leading    │
└─────────────────┘ └─────────────────┘ └──────────────┘ └──────────────┘

LOGIC:
┌─────────────────────────────────────────────────────────────┐
│ • Total of 62 possible subjects                             │
│ • User can select UP TO 2                                   │
│ • System generates 1 voting page per selected subject       │
│ • If user selects 0 subjects: Skip to Page 9               │
│ • If user selects 1 subject: Show 1 voting page            │
│ • If user selects 2 subjects: Show 2 voting pages          │
└─────────────────────────────────────────────────────────────┘
```

### 5. Page 9-10: Education Level & Business Schools Flow (CRITICAL)

```
┌─────────────────────────────────────────────────────────────┐
│                    PAGE 9                                   │
│            Education Level Focus                            │
│  Question varies by Job Classification (from Page 1)        │
└───────────┬─────────────────────────────────────────────────┘
            │
            │ User selects ONE option:
            │
    ┌───────┴───────────────┬─────────────────┬──────────────┐
    │                       │                 │              │
    ▼                       ▼                 ▼              ▼
┌───────────┐      ┌──────────────┐  ┌──────────────┐  ┌──────────┐
│ Masters   │      │ Undergraduate│  │ Doctoral     │  │ Executive│
└─────┬─────┘      └───────┬──────┘  └───────┬──────┘  └────┬─────┘
      │                    │                 │              │
      │                    │                 │              │
┌─────┴─────┐              │                 │              │
│    All    │              │                 │              │
└─────┬─────┘              │                 │              │
      │                    │                 │              │
      │                    │                 │              │
      └──────┬─────────────┴─────────────────┴──────────────┘
             │                                │
             ▼                                ▼
    ┌────────────────┐               ┌────────────────┐
    │ PATH A:        │               │ PATH B:        │
    │ Show Page 10   │               │ Skip to 11     │
    └────────┬───────┘               └────────┬───────┘
             │                                │
             ▼                                │
    ┌────────────────────────────────┐        │
    │       PAGE 10                  │        │
    │   Business Schools             │        │
    │ • Up to 10 nominations         │        │
    └────────┬───────────────────────┘        │
             │                                │
             └────────────┬───────────────────┘
                          │
                          ▼
             ┌────────────────────────────┐
             │       PAGE 11              │
             │   Social Engagement        │
             │ • 6 Likert scale questions │
             └────────────────────────────┘

DETAILED PATH LOGIC:
┌─────────────────────────────────────────────────────────────┐
│ PATH A: Masters OR All                                      │
│ ─────────────────────────────────────────────────────────── │
│ Page 9 → Page 10 (Business Schools) → Page 11 (Social)     │
│                                                             │
│ PATH B: All Other Options                                  │
│ ─────────────────────────────────────────────────────────── │
│ Page 9 → Page 11 (Social Engagement)                        │
│                                                             │
│ *** ALL PATHS CONVERGE AT PAGE 11 ***                       │
└─────────────────────────────────────────────────────────────┘

BACK BUTTON LOGIC ON PAGE 11:
┌─────────────────────────────────────────────────────────────┐
│ If user came from Page 10:                                │
│   Back button → Page 10                                     │
│                                                             │
│ If user came directly from Page 9:                         │
│   Back button → Page 9                                      │
│                                                             │
│ (Determined by checking if Page 10 data exists in URL params) │
└─────────────────────────────────────────────────────────────┘
```

### 6. Page 12: Optional Sections

```
┌─────────────────────────────────────────────────────────────┐
│                    PAGE 11                                  │
│      Survey Completion & Optional Sections                  │
└───────────┬─────────────────────────────────────────────────┘
            │
            │ User has 4 choices:
            │
    ┌───────┴───────────────┬─────────────────┬───────────────┐
    │                       │                 │               │
    ▼                       ▼                 ▼               ▼
┌────────────┐      ┌────────────┐   ┌────────────┐  ┌────────────┐
│ Submit     │      │ Optional:  │   │ Optional:  │  │ Optional:  │
│ and        │      │ Your exp.  │   │ Global     │  │ Online     │
│ finalize   │      │ as student │   │ students'  │  │ learning   │
│            │      │            │   │ flow       │  │            │
└─────┬──────┘      └─────┬──────┘   └─────┬──────┘  └─────┬──────┘
      │                   │                │               │
      ▼                   ▼                ▼               ▼
┌──────────┐     ┌────────────────┐ ┌──────────────┐ ┌──────────────┐
│ Go to    │     │ Additional     │ │ Additional   │ │ Additional   │
│ Page 12  │     │ Survey Section │ │ Survey       │ │ Survey       │
└──────────┘     │ (separate)     │ │ Section      │ │ Section      │
                 └────────┬───────┘ └──────┬───────┘ └──────┬───────┘
                          │                │                │
                          └────────────────┴────────────────┘
                                          │
                          ┌───────────────▼────────────────┐
                          │ After completing optional      │
                          │ sections, user returns to      │
                          │ Page 11 to submit              │
                          └────────────────────────────────┘
```

---

**End of Flow Diagrams**

