# Page 4: Graduation Timing (Conditional)

**Survey:** QS Global Employer Survey  
**Page Number:** 4 of 23  
**Navigation:** [← Page 3](./PAGE_03_MANAGEMENT_LOCATION_EDUCATION.md) | [Page 5 →](./PAGE_05_MAIN_INDUSTRY.md)

---

## Conditional Page

⚠️ **This ENTIRE PAGE is SKIPPED if "Secondary" was selected on Page 3.**

**Displayed for:** Undergraduate degree, Masters degree, Doctoral degree, Other, None

---

## Conditional Logic Flow

```
┌─────────────────────────────────────────────────────────────┐
│                    Page 4 Conditional Flow                   │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│  Page 3: Educational Attainment Selection                    │
│           │                                                  │
│           ▼                                                  │
│  ┌────────┴─────────────┐                                   │
│  ▼                      ▼                                    │
│ PATH A                PATH B                                 │
│ (1 option)            (5 options)                            │
│                                                              │
│ • Secondary           • Undergraduate degree                 │
│                       • Masters degree                       │
│                       • Doctoral degree                      │
│                       • Other                                │
│                       • None                                 │
│  │                      │                                    │
│  │                      ▼                                    │
│  │                   Page 4: Graduation Timing               │
│  │                   "How long ago did you finish            │
│  │                    your last [degree type] course?"       │
│  │                      │                                    │
│  └──────────────────────┘                                    │
│           │                                                  │
│           ▼                                                  │
│  BOTH PATHS CONVERGE:                                        │
│  → Page 5: Main Industry Selection                           │
│                                                              │
└─────────────────────────────────────────────────────────────┘
```

---

## Graduation Timing Question

**Question:** How long ago did you finish your last [degree type] course?  
**Field Type:** Radio Button (Single Selection)

**Note:** The text "[degree type]" is static and does not change based on the selection from Page 3. The question is simply asking about their last degree.

### Options

1. Less than 1 year
2. Between 1 and 5 years
3. Between 6 and 10 years
4. Between 11 and 15 years
5. Between 16 and 20 years
6. More than 20 years

---

## Navigation

- **Previous:** [Page 3: Management, Location & Education](./PAGE_03_MANAGEMENT_LOCATION_EDUCATION.md)
- **Next:** [Page 5: Main Industry Selection](./PAGE_05_MAIN_INDUSTRY.md)
- **Back to Overview:** [Survey Overview](./SURVEY_OVERVIEW.md)

