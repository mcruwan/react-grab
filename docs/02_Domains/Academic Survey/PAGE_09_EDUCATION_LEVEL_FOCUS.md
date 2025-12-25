# Page 9: Education Level Focus

**Survey:** QS Global Academic Survey  
**Page Number:** 9 of 13  
**Navigation:** [Pages 7-8](./PAGES_07_08_SUBJECT_SPECIFIC_VOTING.md) ← → [Page 10: Business Schools](./PAGE_10_BUSINESS_SCHOOLS.md) OR [Page 11: Social Engagement](./PAGE_11_SOCIAL_ENGAGEMENT.md)

⚠️ **Critical Decision Point:** This page determines the next page flow

---

## Role-Specific Question

**In your role as [Job Classification from Page 1], what level of education are you primarily focused on?** [Radio Button]

*Note: The question text dynamically displays the job classification selected in Page 1 (e.g., "Vice-President / Deputy Vice-Chancellor", "Professor / Associate Professor", etc.)*

---

## Education Level Options

- Undergraduate
- Masters
- Doctoral Degree (PhD, DBA)
- Executive or Continuing Education
- All
- Other

---

## Conditional Logic - Next Page Determination

| Selection | Next Page Flow |
|-----------|---------------|
| **Masters** or **All** | → Page 10 (Business Schools) → Page 11 (Social Engagement) → Page 12 |
| **Undergraduate**, **Doctoral Degree**, **Executive or Continuing Education**, **Other** | → Page 11 (Social Engagement) → Page 12 |

---

## Page Impact

**Important:**
- This is a **critical decision point** that determines the next page shown
- The question text adapts based on job classification from Page 1
- "Masters" and "All" selections trigger an additional Business Schools voting page (Page 10)
- All other selections skip directly to Social Engagement questions (Page 11)
- All paths eventually converge at Page 11 (Social Engagement)

---

## Flow Diagram

```
Page 9: Education Level Focus
         |
         ▼
    ┌─────┴──────┐
    ▼            ▼
Masters/All   Other selections
    │              │
    ▼              │
Page 10:           │
Business Schools   │
    │              │
    └──────┬───────┘
           ▼
      Page 11:
   Social Engagement
           │
           ▼
      Page 12:
Survey Completion
```

---

## Navigation

- **Previous:** [Pages 7-8: Subject-Specific Voting](./PAGES_07_08_SUBJECT_SPECIFIC_VOTING.md)
- **Next (if Masters/All):** [Page 10: Business Schools](./PAGE_10_BUSINESS_SCHOOLS.md)
- **Next (if other):** [Page 11: Social Engagement](./PAGE_11_SOCIAL_ENGAGEMENT.md)
- **Back to Overview:** [Survey Overview](./SURVEY_OVERVIEW.md)

