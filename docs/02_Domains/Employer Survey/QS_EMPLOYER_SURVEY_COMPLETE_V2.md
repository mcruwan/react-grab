# QS Global Employer Survey - Complete Documentation (V2)

> **📋 DOCUMENT STATUS:** This is the complete and verified documentation of the QS Global Employer Survey
> 
> **Original Document:** `QS_EMPLOYER_SURVEY_COMPLETE.md` (Version 1 - preserved for reference)
> 
> **Documentation Date:** December 25, 2025
> **Documentation Method:** Page-by-page cross-checking against live Qualtrics survey

---

## Data-to-Page Mapping Reference

This section maps all dropdown/option datasets to the pages where they are used in the survey.

### Core Employer Data Options

| **Data Set** | **Page(s)** | **Field Type** | **Options Count** | **Database Table** |
|--------------|-------------|----------------|-------------------|-------------------|
| **Role Categories** | Page 2 | Radio (Single) | 7 options | `role_categories` |
| **Countries** | Page 3 | Dropdown (Required) | 200+ countries | `countries` |
| **US States/Territories** | Page 3 (Conditional) | Dropdown (Required) | 54 states/territories | Static list |
| **China Provinces** | Page 3 (Conditional) | Dropdown | 25 provinces | Static list |
| **Gender** | Page 3 | Radio (Single) | 4 options | `genders` |
| **Education Levels** | Page 3 | Radio (Single) | 6 options | `education_levels` |
| **Graduation Timing** | Page 4 (Conditional) | Radio (Single) | 6 options | `masters_graduation_timings` |
| **Industries** | Page 5 | Radio (Single) | 27 options | `industries` |
| **Organization Sizes** | Page 6 | Radio (Single) | 6 options | `organization_sizes` |
| **Hiring Decision Levels** | Page 7 | Checkbox (Multiple) | 5 options | `hiring_decision_levels` |
| **Graduate Business Programs** | Page 8 (Conditional - MBA path) | Checkbox (Multiple) | 14 options | `graduate_business_programs` |
| **Recruitment Regions** | Page 8/9 | Checkbox (Multiple) | 7 regions | `recruitment_regions` |
| **Universities** | Page 10, Page 15 | Autocomplete (Multiple/Single) | 1000+ universities | `universities` |
| **Disciplines** | Page 11 | Checkbox (Multiple) | 54 disciplines | `subjects` |
| **Engineering Specializations** | Page 11 (Conditional) | Checkbox (Multiple) | 8 options | Static list |
| **Performing Arts Fields** | Page 11 (Conditional) | Checkbox (Multiple) | 6 options | Static list |
| **Art & Design Fields** | Page 11 (Conditional) | Checkbox (Multiple) | 9 options | Static list |
| **Computer Science Specializations** | Page 11 (Conditional) | Checkbox (Multiple) | 11 options | Static list |
| **Business & Administration Fields** | Page 11 (Conditional) | Checkbox (Multiple) | 18 options | Static list |
| **Hiring Functions** | Page 12 | Checkbox (Multiple) | 16 options | `hiring_functions` |
| **Core Skills (19)** | Pages 13, 14, 16 | Radio Matrix | 19 skills | Static list |
| **Occupational Categories** | Page 18 | Checkbox (Multiple) | 41 categories | `occupational_categories` |
| **Occupation-Specific Skills** | Page 19 (Conditional) | Checkbox (Multiple) | 200+ skills (filtered) | Static list |
| **Contact Preferences** | Page 22 | Checkbox (Multiple) | 3 options | Static list |

### Notes on Conditional Logic

- **Page 3**: US States shown only if "United States" selected; China Provinces shown only if "China Mainland" selected
- **Page 4**: Shown only if Education Level is NOT "Secondary"
- **Page 8**: Shows Graduate Business Programs if MBA selected on Page 7; otherwise shows Regional Experience
- **Page 9**: Shows Regional Experience ONLY for MBA path (after Page 8)
- **Page 10**: International universities filtered by regions selected on Page 8/9
- **Page 11**: Specialization fields shown conditionally based on discipline selections
- **Page 19**: Skills list dynamically filtered based on occupational categories selected on Page 18
- **Pages 20-21**: Skills shown are filtered based on Page 19 selections

---

## Document Metadata

**Survey Type:** Employer Reputation Survey  
**Total Pages:** 23  
**Survey Purpose:** Contributes to QS World University Rankings® (15% weight)  
**Conditional Logic:** Yes - Multiple branching paths based on selections  
**Platform:** Qualtrics  
**Documentation Date:** December 25, 2025

---

## Survey Flow Overview

The Employer Survey contains multiple conditional branches and dynamic content. 

📊 **For complete flow diagrams and visual representations of all conditional logic, see:**  
**[SURVEY_FLOW_DIAGRAMS.md](./SURVEY_FLOW_DIAGRAMS.md)**

This includes:
- Complete 23-page survey flow diagram
- Detailed conditional logic diagrams for all branching paths
- Dynamic filtering flow explanations

---

## Table of Contents

1. [Page 1: Welcome & Demographics](#page-1-welcome--demographics)
2. [Page 2: Role Category Selection](#page-2-role-category-selection)
3. [Page 3: Demographics with Conditional Management Question](#page-3-demographics-with-conditional-management-question)
4. [Page 4: Graduation Timing (Conditional)](#page-4-graduation-timing-conditional)
5. [Page 5: Main Industry Selection](#page-5-main-industry-selection)
6. [Page 6: Organisation Size](#page-6-organisation-size)
7. [Page 7: Hiring Decision Levels](#page-7-hiring-decision-levels)
8. [Page 8: Conditional Hiring Experience (Regional & MBA)](#page-8-conditional-hiring-experience-regional--mba)
9. [Page 9: Regional Experience (Conditional - MBA Path)](#page-9-regional-experience-conditional---mba-path-only)
10. [Page 10: Top Universities Nomination](#page-10-top-universities-nomination)
11. [Page 11: Discipline Selection with Conditional Specializations](#page-11-discipline-selection-with-conditional-specializations)
12. [Page 12: Hiring Functions](#page-12-hiring-functions)
13. [Page 13: Skills Importance Rating](#page-13-skills-importance-rating)
14. [Page 14: Skills Satisfaction Rating](#page-14-skills-satisfaction-rating)
15. [Page 15: Most Active Recruitment University](#page-15-most-active-recruitment-university)
16. [Page 16: Most Active University Skills Satisfaction](#page-16-most-active-university-skills-satisfaction)
17. [Page 17: International Study Experience](#page-17-international-study-experience)
18. [Page 18: Occupational Categories Selection](#page-18-occupational-categories-selection)
19. [Page 19: Skills Selection by Occupation](#page-19-skills-selection-by-occupation)
20. [Page 20: Skills Satisfaction Rating by Country](#page-20-skills-satisfaction-rating-by-country)
21. [Page 21: Skills Satisfaction Rating by Most Active University](#page-21-skills-satisfaction-rating-by-most-active-university)
22. [Page 22: Contact Preferences and Consent](#page-22-contact-preferences-and-consent)
23. [Page 23: Survey Completion / Thank You](#page-23-survey-completion--thank-you)

---

## Page 1: Welcome & Demographics

### Welcome Message

Thank you for taking part in the annual QS Global Employer Survey. Each year over 20,000 employers take part in the largest survey of its kind. Forming part of the **QS World University Rankings®**, your views are crucial to the future of universities and graduates.

In this edition, we have a special section dedicated to skills development with the aim of helping universities and employers in bridging the skills gaps.

We thank you in advance for taking the time to share your views.

---

### Demographics

**Section Header:** Demographics  
**Privacy Notice:** Personal information will not be shared with third parties and your responses will only ever be used in de-identifiable form.

**Fields:**

1. **First Name** [Text Input]

2. **Last Name** [Text Input]

3. **Company/Organisation** [Text Input]

4. **Email Address** [Text Input]  
   *Help Text: Please provide a valid professional email address for verification purposes.*

5. **LinkedIn profile** [Text Input]

6. **Organisation Website** [Text Input]

---

## Page 2: Role Category Selection

**📊 Data Source:** `role_categories` (7 options)

### Role Selection

**Question:** Please select the category that best reflects your role

**Field Type:** Radio Button (Single Selection)

**Options:**

1. C-level (eg. CEO, CFO, CTO, COO, etc)
2. Director
3. Human Resources / Recruitment
4. Manager
5. Consultant / Advisor
6. Analyst / Specialist
7. Administrator / Coordinator

**Navigation:** After selection, clicking "Next" proceeds to Page 3 where conditional demographics are shown.

---

## Page 3: Demographics with Conditional Management Question

### Conditional Logic Flow

```
┌─────────────────────────────────────────────────────────────┐
│                    Page 3 Conditional Flow                   │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│  Page 2: Role Category Selected                              │
│           │                                                  │
│           ▼                                                  │
│  ┌────────┴─────────────┐                                   │
│  ▼                      ▼                                    │
│ PATH A                PATH B                                 │
│ (4 roles)             (3 roles)                              │
│                                                              │
│ • C-level             • Consultant / Advisor                 │
│ • Director            • Analyst / Specialist                 │
│ • HR / Recruitment    • Administrator / Coordinator          │
│ • Manager                                                    │
│  │                      │                                    │
│  │                      ▼                                    │
│  │                   Management Question                     │
│  │                   (Does your current role involve         │
│  │                    managing or supervising staff?)        │
│  │                      │                                    │
│  └──────────────────────┘                                    │
│           │                                                  │
│           ▼                                                  │
│  BOTH PATHS SHOW:                                            │
│  → Location (with conditional State/Province)                │
│  → Gender                                                    │
│  → Educational Attainment                                    │
│  → Institution Graduated From                                │
│                                                              │
└─────────────────────────────────────────────────────────────┘
```

---

## Page 3 (Continued): Management Question - Path B Only

**Displayed for:** Consultant / Advisor, Analyst / Specialist, Administrator / Coordinator

**Note:** This question is SKIPPED for C-level, Director, HR/Recruitment, and Manager roles.

### Management Role

**Question:** Does your current role involve managing or supervising staff?  
**Field Type:** Radio Button (Single Selection)

**Options:**

1. Yes
2. No

---

## Page 3 (Continued): Demographics - All Paths

### Location

**Field Label:** Location *  
**Field Type:** Required Dropdown  
**Help Text:** Please select the country/territory you are most familiar with in terms of Higher Education:

**Countries List:**

Afghanistan, Albania, Algeria, Andorra, Angola, Anguilla, Antarctica, Antigua and Barbuda, Argentina, Armenia, Aruba, Australia, Austria, Azerbaijan, Bahamas, Bahrain, Bangladesh, Barbados, Belarus, Belgium, Belize, Benin, Bhutan, Bolivia, Bosnia and Herzegovina, Botswana, Brazil, British Indian Ocean Territory, Brunei Darussalam, Bulgaria, Burkina Faso, Burundi, Cambodia, Cameroon, Canada, Cape Verde, Cayman Islands, Central African Republic, Chad, Chile, China Mainland, Colombia, Comoros, Costa Rica, Croatia, Cuba, Curaçao, Cyprus, Czech Republic, Democratic Republic of the Congo, Denmark, Djibouti, Dominica, Dominican Republic, Ecuador, Egypt, El Salvador, Equatorial Guinea, Eritrea, Estonia, Eswatini, Ethiopia, Fiji, Finland, France, French Guiana, French Polynesia, Gabon, Gambia, Georgia, Germany, Ghana, Gibraltar, Greece, Greenland, Grenada, Guatemala, Guernsey, Guinea, Guyana, Haiti, Honduras, Hong Kong SAR, Hungary, Iceland, India, Indonesia, Iran, Iraq, Ireland, Israel, Italy, Ivory Coast, Jamaica, Japan, Jordan, Kazakhstan, Kenya, Kosovo, Kuwait, Kyrgyzstan, Laos, Latvia, Lebanon, Liberia, Libya, Liechtenstein, Lithuania, Luxembourg, Macau SAR, Macedonia, Madagascar, Malawi, Malaysia, Maldives, Mali, Malta, Mauritania, Mauritius, Mayotte, Mexico, Moldova, Monaco, Mongolia, Montenegro, Morocco, Mozambique, Myanmar, Namibia, Nepal, Netherlands, Netherlands Antilles, New Zealand, Nicaragua, Niger, Nigeria, North Korea, Norway, Oman, Pakistan, Palestine (State of), Panama, Papua New Guinea, Paraguay, Peru, Philippines, Poland, Portugal, Puerto Rico, Qatar, Romania, Russia, Rwanda, Saint Barthelemy, Saint Kitts and Nevis, Saint Lucia, Saint Vincent and the Grenadines, Samoa, Saudi Arabia, Senegal, Serbia, Seychelles, Sierra Leone, Singapore, Slovakia, Slovenia, Somalia, South Africa, South Korea, South Sudan, Spain, Sri Lanka, Sudan, Suriname, Sweden, Switzerland, Syria, Taiwan, Tajikistan, Tanzania, Thailand, Timor - Leste, Togo, Tonga, Trinidad and Tobago, Tunisia, Turkey, Turkmenistan, Turks and Caicos Islands, Uganda, Ukraine, United Arab Emirates, United Kingdom, United States, Uruguay, Uzbekistan, Venezuela, Vietnam, Virgin Islands [British], Yemen, Zambia, Zimbabwe, Other

---

#### Conditional: Country Specification

**Trigger:** If "Other" is selected in Location dropdown  
**Field Label:** Please specify the country / territory name:  
**Field Type:** Text Input

---

#### Conditional: State/Territory (USA)

**Trigger:** If "United States" is selected in Location dropdown  
**Field Label:** State/Territory *  
**Field Type:** Required Dropdown  
**Help Text:** Please select the state/territory you are located in.

**Options:**

AL - Alabama, AK - Alaska, AZ - Arizona, AR - Arkansas, CA - California, CO - Colorado, CT - Connecticut, DE - Delaware, FL - Florida, GA - Georgia, HI - Hawaii, ID - Idaho, IL - Illinois, IN - Indiana, IA - Iowa, KS - Kansas, KY - Kentucky, LA - Louisiana, ME - Maine, MD - Maryland, MA - Massachusetts, MI - Michigan, MN - Minnesota, MS - Mississippi, MO - Missouri, MT - Montana, NE - Nebraska, NV - Nevada, NH - New Hampshire, NJ - New Jersey, NM - New Mexico, NY - New York, NC - North Carolina, ND - North Dakota, OH - Ohio, OK - Oklahoma, OR - Oregon, PA - Pennsylvania, RI - Rhode Island, SC - South Carolina, SD - South Dakota, TN - Tennessee, TX - Texas, UT - Utah, VT - Vermont, VA - Virginia, WA - Washington, WV - West Virginia, WI - Wisconsin, WY - Wyoming, AS - American Samoa, DC - District of Columbia, GU - Guam, MP - Northern Mariana Islands

---

#### Conditional: Province (China)

**Trigger:** If "China Mainland" is selected in Location dropdown  
**Field Label:** Please select the province you are located in.  
**Field Type:** Dropdown

**Options:**

Anhui (安徽), Beijing (北京), Chongqing (重庆), Fujian (福建), Guangdong (广东), Guangxi & Hainan (广西及海南), Guizhou (贵州), Hebei (河北), Heilongjiang, Henan (河南), Hubei (湖北), Hunan (湖南), Jiangsu (江苏), Jiangxi (江西), Jilin (吉林), Liaoning (辽宁), Shaanxi (陕西), Shandong (山东), Shanghai (上海), Shanxi (山西), Sichuan (四川), Tianjin (天津), Yunnan (云南), Zhejiang (浙江), Other (其他)

---

### Gender

**Field Label:** Gender  
**Field Type:** Radio Button (Single Selection)  
**Help Text:** Answers to this question are for additional demographic information purpose and will be published in aggregate form only.

**Options:**

1. Female
2. Male
3. Other
4. Prefer not to say

---

### Educational Attainment

**Question:** Please indicate your highest educational attainment:  
**Field Type:** Radio Button (Single Selection)

**Options:**

1. Secondary
2. Undergraduate degree
3. Masters degree
4. Doctoral degree
5. Other
6. None

---

### Institution Graduated From

**Field Label:** Please type in the institution from which you most recently graduated  
**Field Type:** Autocomplete Dropdown (Searchable)  
**Help Text:** Select your institution. Please skip this question in case you have not completed a degree course.

**Functionality:**
- Searchable university list
- User can type to filter results
- If no match found, can enter custom institution name

---

## Page 4: Graduation Timing (Conditional)

### Conditional Logic Flow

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

## Page 4 (Continued): Graduation Timing Question

**Displayed for:** Undergraduate degree, Masters degree, Doctoral degree, Other, None

**Note:** This ENTIRE PAGE is SKIPPED if "Secondary" was selected on Page 3. Secondary education goes directly from Page 3 to Page 5.

### Graduation Timing

**Question:** How long ago did you finish your last [degree type] course?  
**Field Type:** Radio Button (Single Selection)

**Note:** The text "[degree type]" is static and does not change based on the selection from Page 3. The question is simply asking about their last degree.

**Options:**

1. Less than 1 year
2. Between 1 and 5 years
3. Between 6 and 10 years
4. Between 11 and 15 years
5. Between 16 and 20 years
6. More than 20 years

---

## Page 5: Main Industry Selection

### Main Industry Selection

**Field Label:** Main Industry  
**Field Type:** Radio Button (Single Selection)

**Options:**

1. Agriculture / Fishing / Forestry
2. Construction / Real Estate
3. Consulting / Professional Services
4. Consumer Goods
5. Defence / Security / Rescue
6. Education
7. Engineering
8. Entertainment / Leisure
9. Finance / Banking
10. Government / Public sector
11. Health / Medical
12. Hospitality / Travel / Tourism
13. HR / Recruitment / Training
14. Law
15. Logistics / Transportation
16. Manufacturing
17. Media / Advertising
18. Metals / Mining
19. Non-profit / Charity
20. Oil & Gas
21. Pharma / Biotech
22. R&D / Science
23. Renewable energy
24. Retail / Wholesale
25. Technology
26. Telecoms
27. Utilities

---

## Page 6: Organisation Size

### Organisation Size

**Question:** How large is your organisation?  
**Field Type:** Radio Button (Single Selection)

**Options:**

1. Micro business (1-9 employees)
2. Small business (10 – 99 employees)
3. Medium sized business (100 – 499 employees)
4. Mid-Large sized business (500 - 999 employees)
5. Enterprise business (1000 - 2499 employees)
6. Large Enterprise (more than 2500 employees)

---

## Page 7: Hiring Decision Levels

**Note:** Page 7 is a CRITICAL branching point. Selections here determine what appears on Page 8 and beyond.

### Hiring Decision Involvement

**Question:** Please identify the levels of hiring decisions you have been involved with in the last five years  
**Field Type:** Checkbox (Multiple Selection)

**Options:**

1. First Degree / Undergraduate graduates
2. Masters graduates (non-business)
3. Masters graduates (graduate business school, including MBA)
4. Doctoral Degree graduates (PhD, DBA)
5. I am not involved in any hiring decision

---

## Page 8: Conditional Hiring Experience (Regional & MBA)

**Note:** This page has COMPLEX conditional logic with multiple possible combinations.

### Conditional Logic Flow

```
┌─────────────────────────────────────────────────────────────────┐
│                  Page 8-10 Conditional Flow                      │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  Page 7: Hiring Decision Levels Selected                         │
│           │                                                      │
│           ▼                                                      │
│                                                                  │
│  ┌────────────────────┬──────────────────────┬──────────────┐  │
│  ▼                    ▼                      ▼              │  │
│ MBA Selected       Non-MBA Selected      Not Involved       │  │
│ (Option 3)         (Options 1,2,4)       (Option 5)        │  │
│                                                              │  │
│  │                    │                      │              │  │
│  ▼                    ▼                      │              │  │
│ Page 8:            Page 8:                   │              │  │
│ Graduate           Regional                  │              │  │
│ Business           Experience                │              │  │
│ Programs                                     │              │  │
│  │                    │                      │              │  │
│  ▼                    │                      │              │  │
│ Page 9:              │                      │              │  │
│ Regional             │                      │              │  │
│ Experience           │                      │              │  │
│  │                    │                      │              │  │
│  └────────────────────┴──────────────────────┘              │  │
│           │                                                 │  │
│           ▼                                                 │  │
│  ALL PATHS CONVERGE AT PAGE 10                              │  │
│  → Top Universities Nomination                              │  │
│    (10 domestic + 30 international)                         │  │
│                                                              │  │
│  KEY INSIGHT: Everyone nominates universities, but           │  │
│  international list is filtered by regional selections       │  │
│  (or unfiltered if "Not involved" selected)                 │  │
│                                                              │  │
└─────────────────────────────────────────────────────────────────┘
```

---

## Page 8 (Option A): Graduate Business Programs

**Displayed for:** Anyone who selected "Masters graduates (graduate business school, including MBA)" on Page 7

**Note:** If MBA is selected, Page 8 shows Graduate Business Programs, then Page 9 ALWAYS shows Regional Experience. This is an additional step for MBA path.

### Graduate Business Programs Selection

**Question:** Please identify the types of graduate business programs you have or would consider recruiting talent from:  
**Help Text:** Please tick all that apply  
**Field Type:** Checkbox (Multiple Selection)

**Options:**

1. MBA
2. Executive MBA
3. Online MBA
4. Masters of Accountancy
5. Masters in Business Analytics
6. Masters in Finance
7. Masters in Healthcare
8. Masters in Human Resources Management
9. Masters in Innovation / Entrepreneurship
10. Masters in Management / International Management
11. Masters in Marketing
12. Masters in Supply Chain Management
13. Masters in Sustainability
14. Other

---

## Page 8 (Option B): Regional Experience

**Displayed for:** Anyone who selected one or more of:
- First Degree / Undergraduate graduates
- Masters graduates (non-business)
- Doctoral Degree graduates (PhD, DBA)

**Note:** If MBA was NOT selected, Page 8 shows Regional Experience directly (no Page 9 needed).

### Regional Experience Selection

**Section Header:** Regional Experience

**Question:** Please specify the regions from which you will recruit this year or have experience of recruiting from in the last five years *  
**Help Text:** Regions you specify now will define your array of choices when nominating International Universities.  
**Field Type:** Checkbox (Multiple Selection)

**Options:**

1. US & Canada
2. Western & Northern Europe
3. Middle East & Africa
4. All Regions
5. Latin America & Caribbean
6. Central & Eastern Europe
7. Asia, Australia & New Zealand

---

## Page 9: Regional Experience (Conditional - MBA Path Only)

**Displayed for:** ONLY those who selected "Masters graduates (graduate business school, including MBA)" on Page 7

**Note:** This page shows the exact same Regional Experience question as Page 8 Option B. Everyone must answer this question, but MBA path gets it on Page 9 instead of Page 8.

### Regional Experience Selection

**Section Header:** Regional Experience

**Question:** Please specify the regions from which you will recruit this year or have experience of recruiting from in the last five years *  
**Help Text:** Regions you specify now will define your array of choices when nominating International Universities.  
**Field Type:** Checkbox (Multiple Selection)

**Options:**

1. US & Canada
2. Western & Northern Europe
3. Middle East & Africa
4. All Regions
5. Latin America & Caribbean
6. Central & Eastern Europe
7. Asia, Australia & New Zealand

---

## Page 10: Top Universities Nomination

**Note:** This is the CONVERGENCE POINT - everyone reaches this page whether they:
- Selected MBA and answered Pages 8-9
- Selected non-MBA and answered Page 8
- Selected "Not involved" and skipped Pages 8-9

### Top Universities Section

**Section Header:** Top Universities

**Introduction Text:**  
From your experience please select up to 10 domestic (Singapore) universities and up to 30 international universities that produce the best graduates.

These questions form the heart of your contribution to the **QS World University Rankings®**. Typing in to each red box should return a number of matching institutions - select the one you are looking for and type again for your next choice. Try and choose a unique part of the name for best results and please be patient - we have a big list to search through and it may take a few seconds.

---

### Leading Domestic Universities

**Field Label:** Leading Domestic Universities - Singapore *  
**Field Type:** Autocomplete Search (Multiple entries)  
**Limit:** Up to 10 universities

**Help Text:**
- Search returned too many choices - please be more specific
- Search returned no matches - please try again or press [Enter] to submit an unlisted institution

**Functionality:**
- Type to search for Singapore universities
- Searchable/filterable list
- Can select up to 10 universities
- If no match found, can press Enter to submit unlisted institution

---

### Leading International Universities

**Field Label:** Leading International Universities *  
**Field Type:** Autocomplete Search (Multiple entries)  
**Limit:** Up to 30 universities

**Note:** The available universities are filtered based on regions selected on Page 8/9. A note appears showing which regions were selected.

**Help Text:**
- NOTE: Universities beyond the regions you specified earlier may not be listed here. For reference, you selected: [list of selected regions]
- Search returned too many choices - please be more specific
- Search returned no matches - please try again or press [Enter] to submit an unlisted institution

**Functionality:**
- Type to search for international universities
- Searchable/filterable list restricted to selected regions
- Can select up to 30 universities
- If no match found, can press Enter to submit unlisted institution
- Regional filter based on Page 8/9 selections (or no filter if "Not involved" path)

---

## Page 11: Discipline Selection with Conditional Specializations

**Note:** This page has COMPLEX conditional logic - selecting certain disciplines reveals specialized sub-fields.

### Additional Universities (Text Input)

**Question:** Please list any universities your company prefers to recruit from that did not appear in our list  
**Field Type:** Text Area (Open-ended)

---

### Primary Disciplines Selection

**Question:** From which of the following disciplines does your company prefer to recruit?  
**Field Type:** Checkbox (Multiple Selection)

**Note:** Selecting specific disciplines triggers conditional specialization questions below.

**Options:** (54 total disciplines)

Accounting & Finance, Agriculture & Forestry, Anatomy & Physiology, Anthropology, Archaeology, Architecture & Built Environment, Art & Design, Astronomy, Biological Sciences, Business & Management Studies, Chemistry, Classics & Ancient History, Communication & Media Studies, Computer Science & Info Systems, Dentistry, Development Studies, Earth Sciences, Economics & Econometrics, Education, Engineering, English Language & Literature, Environmental Sciences, European studies, Fashion, Geography, History, History of: Art; Architecture; Design, Hospitality & Leisure Management, Law, Library & Information Management, Linguistics, Marine Sciences, Marketing, Materials Science, Mathematics, Medicine, Modern Languages, Music, Nursing, Performing Arts, Pharmacy, Pharmacology, Philosophy, Physics, Politics & International Studies, Psychology, Social Policy & Administration, Social Work, Sociology, Sports-related Subjects, Statistics & Operational Research, Theology, Tourism, Veterinary Science, Any Discipline, Other

---

### Conditional Specialization 1: Engineering

**Trigger:** If "Engineering" is selected above  
**Question:** From which of the following Engineering specializations does your company prefer to recruit?  
**Field Type:** Checkbox (Multiple Selection)

**Options:**
Aeronautical & Aerospace, Chemical, Civil & Structural, Electrical & Electronic, Manufacturing, Mechanical, Mineral & Mining, Any

---

### Conditional Specialization 2: Performing Arts

**Trigger:** If "Performing Arts" is selected above  
**Question:** Please select which of the Drama; Dance & Performing Arts fields does your company prefer to recruit?  
**Field Type:** Checkbox (Multiple Selection)

**Options:**
Dance, Drama, Film, Music, Other, None

---

### Conditional Specialization 3: Art & Design

**Trigger:** If "Art & Design" is selected above  
**Question:** Please select which of the Art & Design fields does your company prefer to recruit?  
**Field Type:** Checkbox (Multiple Selection)

**Options:**
Fashion design, Graphic design, Painting, Photography, Printmaking, Sculpture, User Experience Design, Other, None

---

### Conditional Specialization 4: Computer Science

**Trigger:** If "Computer Science & Info Systems" is selected above  
**Question:** From which of the following Computer Science specializations does your company prefer to recruit?  
**Field Type:** Checkbox (Multiple Selection)

**Options:**
Artificial Intelligence, Data Analytics, Data Science, Hardware and Architecture, Information Systems, Machine Learning, Software Engineering, User Experience Design, Visual Computing & Robotics, Other, Any

---

### Conditional Specialization 5: Business and Administration

**Trigger:** If "Business & Management Studies" is selected above  
**Question:** Please select which of the Business and Administration fields you are specialized in:  
**Field Type:** Checkbox (Multiple Selection)

**Options:**
Accounting, Business Analytics, Entrepreneurship / Innovation, Finance / Economics, Healthcare, Human Resources, International Trade, Law, Leadership, Management, Marketing, Operations Management, Real Estate, Strategy, Supply Chain, Sustainability Management (CSR), Technology, None

---

## Page 12: Hiring Functions

### Hiring Functions Selection

**Question:** Please specify the functions which you are engaged in hiring decisions:  
**Help Text:** Select all that apply  
**Field Type:** Checkbox (Multiple Selection)

**Options:**

1. Consultancy
2. Customer Service
3. Finance
4. Human Resources
5. Information Technology
6. Legal
7. Management
8. Marketing
9. Operations
10. Procurement
11. Public Relations
12. Quality Assurance
13. Research and Development
14. Sales
15. Supply Chain
16. None

---

## Page 13: Skills Importance Rating

### Skills & Forecast Section

**Section Header:** Skills & Forecast

**Question:** Please rate the importance of each of the skills when hiring new graduates:

**Field Type:** Radio Button Matrix (3-point scale for each skill)

**Rating Scale:**
1. Not important
2. Important
3. Very important

**Skills to Rate:** (19 skills total)

1. Ethics & Social Responsibility
2. Critical thinking
3. Entrepreneurship
4. Active learning
5. Leadership
6. Business Management
7. Ability to work in a team
8. Problem-solving
9. Communication
10. Negotiating skills & Sales
11. Creativity
12. Sustainability mindset
13. Emotional Intelligence
14. Analytical / quantitative skills
15. Language skills
16. Depth of knowledge in subject
17. Organizational skills
18. Interpersonal skills
19. Resilience & Flexibility

**Note:** Each skill has 3 radio button options (Not important, Important, Very important). Only one option can be selected per skill.

---

## Page 14: Skills Satisfaction Rating


### Page Title
"Skills Satisfaction Rating"

### Context Text
"For graduates of universities in **[COUNTRY]** that you nominated in the previous section, please rate your satisfaction level with each of the skills below:"

**Note:** [COUNTRY] is dynamically populated based on the location selected on Page 3.

### Field Structure

**Question:** Skills Satisfaction Matrix  
**Field Type:** Matrix (19 skills × 3 satisfaction levels)  
**Required:** Yes (All 19 skills must be rated)  
**Layout:** Table format with skills in rows and satisfaction levels in columns

### Satisfaction Levels (Columns)
1. Not satisfied
2. Satisfied
3. Very satisfied

### Skills List (Rows - in order shown)
1. Organizational skills
2. Emotional Intelligence
3. Ability to work in a team
4. Ethics & Social Responsibility
5. Depth of knowledge in subject
6. Communication
7. Critical thinking
8. Problem-solving
9. Leadership
10. Analytical / quantitative skills
11. Creativity
12. Sustainability mindset
13. Negotiating skills & Sales
14. Active learning
15. Entrepreneurial mindset
16. Interpersonal skills
17. Business Management
18. Language skills
19. Resilience & Flexibility

**Note:** Each skill has 3 radio button options (Not satisfied, Satisfied, Very satisfied). Only one option can be selected per skill. The order of skills differs from Page 13.

### Navigation
- **Previous:** Page 13 (Skills Importance Rating)
- **Next:** Page 15 (Most Active Recruitment University)

---

## Page 15: Most Active Recruitment University


### Page Title
"Most Active Recruitment University"

### Field Structure

**Question Label:** "Please select the university which you recruit most actively from:"  
**Field Type:** Autocomplete Search (Single Selection)  
**Required:** Yes  
**Input Type:** Text field with autocomplete dropdown

### Help Text
"Typing in the box should return a number of matching institutions - click on the one you are looking for to define your choice. Try and choose a unique part of the name for best results. If no match is found, hit [Enter] to add your institution."

### Functionality
- User types university name into search field
- Autocomplete returns matching institutions from database
- User clicks on matching institution to select it
- If no match found, user can press Enter to submit custom/unlisted institution
- Only ONE university can be selected (single selection, not multiple)

### Data Source
- Same university database used on Page 10
- Includes all universities from previously selected regions (if applicable)
- Also allows custom entry for unlisted institutions

### Validation
- Must select or enter at least one university
- Cannot proceed without making a selection

### Navigation
- **Previous:** Page 14 (Skills Satisfaction Rating)
- **Next:** Page 16 (Most Active University Skills Satisfaction)

---

## Page 16: Most Active University Skills Satisfaction


### Page Title
"Most Active University Skills Satisfaction"

### Context Text
"Rate your satisfaction level with each of the skills below based on the university you most actively recruit from:"

**Note:** This refers to the single university selected on Page 15.

### Field Structure

**Question:** Skills Satisfaction Matrix (for specific university)  
**Field Type:** Matrix (19 skills × 3 satisfaction levels)  
**Required:** Yes (All 19 skills must be rated)  
**Layout:** Table format with skills in rows and satisfaction levels in columns

### Satisfaction Levels (Columns)
1. Not satisfied
2. Satisfied
3. Very satisfied

### Skills List (Rows - in order shown)
1. Ethics & Social Responsibility
2. Entrepreneurial mindset
3. Organizational skills
4. Business Management
5. Negotiating skills & Sales
6. Emotional Intelligence
7. Depth of knowledge in subject
8. Active learning
9. Analytical / quantitative skills
10. Sustainability mindset
11. Resilience & Flexibility
12. Creativity
13. Communication
14. Ability to work in a team
15. Critical thinking
16. Problem-solving
17. Interpersonal skills
18. Leadership
19. Language skills

**Note:** Each skill has 3 radio button options (Not satisfied, Satisfied, Very satisfied). Only one option can be selected per skill. The order of skills is different from both Page 13 and Page 14.

### Key Difference from Page 14
- **Page 14:** Rates satisfaction for graduates from all universities in a country/region
- **Page 16:** Rates satisfaction for graduates from the single most active recruitment university

### Navigation
- **Previous:** Page 15 (Most Active Recruitment University)
- **Next:** Page 17 (International Study Experience)

---

## Page 17: International Study Experience


### Page Title
"International Study Experience"

### Field Structure

**Question:** "Do you actively seek or attribute value to an international study experience when recruiting graduates?"  
**Field Type:** Radio Button (Single Selection)  
**Required:** Yes  

### Options
1. Yes
2. No

### Navigation
- **Previous:** Page 16 (Most Active University Skills Satisfaction)
- **Next:** Page 18 (Occupational Categories)

---

## Page 18: Occupational Categories Selection


### Page Title
"Occupational Categories Selection"

### Introductory Text
"In this final section, you are invited to share which roles matter most to your company and how they connect to skills demands. By completing this part, you'll receive **exclusive access to a benchmark report**, allowing you to compare your results with those of peers across your industry."

### Field Structure

**Question:** "From the list below, please select all the occupational categories relevant to your recruitment:"  
**Field Type:** Checkboxes (Multiple Selection)  
**Required:** At least one selection required  
**Layout:** Multi-column grid layout

### Occupational Categories (41 options, in order shown)
1. Account Manager
2. Computer Network Architects
3. Logisticians
4. Actuaries
5. Data Scientists
6. Management Consultants
7. Aerospace Engineers
8. Database Administrators
9. Manufacturing Engineers
10. AI Developers
11. Digital Marketing Specialist
12. Market Research Analysts and Marketing Specialists
13. AI Security Specialists
14. Electrical Engineers
15. Mechanical Engineers
16. AI Strategists
17. Electronics Engineers
18. Project Management Specialists
19. Automation Change Managers
20. Engineering Managers
21. Public Relations Specialists
22. Automotive Engineers
23. Financial and Investment Analysts
24. R&D Engineers
25. B2C Sales Managers
26. Financial Managers
27. Sales Engineers
28. Biomedical Engineers
29. Financial Risk Specialists
30. Software Developers
31. Business Development Specialists
32. Health Services Managers
33. Software Quality Assurance Analysts and Testers
34. Business Intelligence Analysts
35. Human Resources Specialists
36. Validation Engineers
37. Compliance Managers
38. Industrial Engineers
39. None
40. Computer and Information Research Scientists
41. Information Security Analysts

**Note:** Multiple selections allowed. "None" option is included as last option.

### Special Feature
- Benchmark Report Incentive: Users who complete this section receive exclusive access to a benchmark report comparing their results with industry peers

### Navigation
- **Previous:** Page 17 (International Study Experience)
- **Next:** Page 19 (Skills Selection by Occupation)

---

## Page 19: Skills Selection by Occupation


### Page Title
"Skills Selection by Occupation"

### Conditional Logic
**IMPORTANT:** The skills shown on this page are dynamically filtered based on the occupational categories selected on Page 18. Different occupations result in different skill lists being displayed.

### Field Structure

**Question:** "Based on the occupations you selected, please identify the skills which you consider the most important when hiring graduates"  
**Field Type:** Checkboxes (Multiple Selection)  
**Required:** At least one selection required  
**Layout:** Multi-column grid layout (alphabetically sorted)

### Skills List (Complete list when all occupations are selected - 200+ skills)

**Note:** This is the complete skills list shown when all occupational categories are selected on Page 18. In practice, only relevant skills for selected occupations are displayed.

Skills are presented alphabetically in a multi-column layout:

Account Management, Accounting, Actuarial Science, Aerospace Engineering, Agile Methodology, AI Technology, Amazon Web Services, Angular, Artificial Intelligence, AutoCAD, Automotive Engineering, Automotive Service, Biomedical Engineering, Biomedical Instrumentation, Biomedical Sciences, Biotechnology, Border Gateway Protocol, Budget Management, Business Acumen, Business Administration, Business Analytics, Business Development, C, C++, CAD, Cash Flow Management, Certified Information Privacy Professional Certification, Change Management Strategy, Chemical Engineering, Chemistry, Circuit Design, Civil Engineering, Cloud Security, ComplianceQuest, Computer Engineering, Computer Science, Conflict Resolution, Construction Management, Content Marketing, CRM Software, CSS, Customer Relationship Management, Customer Service, Cybersecurity, Data Analysis, Data Analytics, Data Entry, Data Management, Data Modeling, Data Science, Data Visualization, Data Warehouse, Database Administration, Database Design, Database Security, Deep Learning, Digital Marketing, Docker, Economics, Electrical Engineering, Electrical Testing, Electronics, Electronics Engineering, Engineering Design, ERP Systems, Finance, Financial Analysis, Financial Audit, Financial Management, Financial Modeling, Financial Planning, Financial Reporting, Firewall, Forecasting, FPGA Design Software, Fraud Analysis, Generative Artificial Intelligence, General Data Protection Regulation, Genetics, Git, Google Analytics, Google Cloud Platform, Google Search Console, Graphic Design, Healthcare Administration, Healthcare Management, HTML, Human Resource Management, Human Resources, HVAC, Information Security, Information Technologies, Inventory Management, Inventory Management Systems, Java, JavaScript, Jenkins, Jira, Juniper, Key Performance Indicators, Lean Manufacturing, Linux, Logistics, Machine Learning, Malicious Traffic Network Management, Manufacturing, Manufacturing Engineering, Market Research, Marketing, Materials Science, Mathematics, MATLAB, Mechanical Design, Mechanical Engineering, Medical Imaging, Medical Terminology, Microsoft Azure, Microsoft BI, Microsoft Excel, Microsoft Office, Microsoft Outlook, Microsoft PowerPoint, Microsoft SQL, Microsoft VBA, Microsoft Windows, Microsoft Word, Natural Language Processing, Negotiation, Network Engineering, Network Security, Node.js, Open Source Routing Protocols, Oracle Data Cloud, Patient Care Management, Performance Management, Physics, Physiology, Point of Sale System, PostgreSQL, Predictive Modeling, Pricing Analysis, Process Engineering, Product Design, Product Development Lifecycle, Project Analysis, Project Management, Project Planning, Python, PyTorch, Quality Assurance, Quality Management, R, React, Recruiting Process, RESTful API, Risk Analysis, Risk Assessment, Risk Management, Robotics, Root Cause Analysis, Sales, Sales Management, Sales Strategy, Salesforce, SAP, SAS Software, Search Engine Algorithms, Security Architecture, Selenium, SEO, SEO Audit, Signal Processing, Six Sigma, Social Media Analytics, Social Media Management, Social Media Marketing, Social Media Platform, Software Development, Software Development Life Cycle, Software Testing, SolidWorks, SQL, SQL Server, Statistical Analysis, Statistics, Supply Chain, Supply Chain Management, Systems Engineering, Tableau, TCP/IP Models, Tensorflow, Test Automation, Troubleshoot Errors, UIpath, Underwriting, Verilog, VHDL, Warehouse Management, Warehouse Management System, Web Analytics, Website Audits, WordPress

**Total Skills:** 200+ options (exact count depends on occupation selections)

### Conditional Behavior
- Skills displayed are filtered based on Page 18 occupational category selections
- Selecting more occupations on Page 18 results in more skills being shown on Page 19
- Selecting fewer/specific occupations shows only relevant skills for those roles

### Navigation
- **Previous:** Page 18 (Occupational Categories Selection)
- **Next:** Page 20 (Skills Satisfaction Rating by Country)

---

## Page 20: Skills Satisfaction Rating by Country


### Page Title
"Skills Satisfaction Rating by Country"

### Conditional Logic
**IMPORTANT:** The skills shown on this page are dynamically filtered based on the skills selected on Page 19. Only the skills chosen on Page 19 are displayed for satisfaction rating.

### Context Text
"For graduates of universities in **[COUNTRY]** that you nominated in the previous section, please rate your satisfaction level with each of the skills below:"

**Note:** [COUNTRY] is dynamically populated based on the location selected on Page 3.

### Field Structure

**Question:** Skills Satisfaction Matrix (for selected skills)  
**Field Type:** Matrix (N skills × 3 satisfaction levels)  
**Required:** Yes (All displayed skills must be rated)  
**Layout:** Table format with skills in rows and satisfaction levels in columns

### Satisfaction Levels (Columns)
1. Not satisfied
2. Satisfied
3. Very satisfied

### Skills Display Logic
- Only skills selected on Page 19 are shown
- Skills appear in the same order as selected/displayed on Page 19
- Number of rows varies based on Page 19 selections (can be 1 to 200+ skills)

### Example (when "Account Management" and "Financial Management" are selected)
1. Account Management
2. Financial Management

**Note:** Each skill has 3 radio button options (Not satisfied, Satisfied, Very satisfied). Only one option can be selected per skill.

### Footer
- "Problems? Contact support.qs.com" link displayed

### Navigation
- **Previous:** Page 19 (Skills Selection by Occupation)
- **Next:** Page 21 (Skills Satisfaction Rating by Most Active University)

---

## Page 21: Skills Satisfaction Rating by Most Active University


### Page Title
"Skills Satisfaction Rating by Most Active University"

### Conditional Logic
**IMPORTANT:** The skills shown on this page are dynamically filtered based on the skills selected on Page 19. Only the skills chosen on Page 19 are displayed for satisfaction rating.

### Context Text
"Rate your satisfaction level with each of the skills below based on the university you most actively recruit from:"

**Note:** This refers to the single university selected on Page 15.

### Field Structure

**Question:** Skills Satisfaction Matrix (for most active university)  
**Field Type:** Matrix (N skills × 3 satisfaction levels)  
**Required:** Yes (All displayed skills must be rated)  
**Layout:** Table format with skills in rows and satisfaction levels in columns

### Satisfaction Levels (Columns)
1. Not satisfied
2. Satisfied
3. Very satisfied

### Skills Display Logic
- Only skills selected on Page 19 are shown
- Skills appear in the same order as selected/displayed on Page 19
- Number of rows varies based on Page 19 selections (can be 1 to 200+ skills)

### Example (when "Account Management" and "Financial Management" are selected)
1. Account Management
2. Financial Management

**Note:** Each skill has 3 radio button options (Not satisfied, Satisfied, Very satisfied). Only one option can be selected per skill.

### Key Difference from Page 20
- **Page 20:** Rates satisfaction for graduates from universities in a country/region (for selected occupation skills)
- **Page 21:** Rates satisfaction for graduates from the single most active recruitment university (for selected occupation skills)

### Footer
- "Problems? Contact support.qs.com" link displayed

### Navigation
- **Previous:** Page 20 (Skills Satisfaction Rating by Country)
- **Next:** Page 22 (Contact Preferences and Consent)

---

## Page 22: Contact Preferences and Consent


### Page Title
"Contact Preferences and Consent"

### Section Heading
"Further Information:"

### Introductory Text
"Your details will not be passed to any third parties without your consent. Please tick the boxes below if you wish to be contacted by us:"

### Field Structure

**Field Type:** Checkboxes (Multiple Selection - Optional)  
**Required:** No (All options are opt-in)  
**Layout:** Vertical list with large clickable areas

### Contact Preference Options
1. "Yes, I would like to receive further insights from QS"
2. "Yes, I would like to be contacted for further research"
3. "Yes, I would like to participate in future editions of this survey"

**Note:** 
- All options are optional (users can select none, one, or multiple)
- Checkboxes have yellow/orange color scheme matching QS branding
- Each option has a light gray background for emphasis

### Footer
- "Problems? Contact support.qs.com" link displayed

### Navigation
- **Previous:** Page 21 (Skills Satisfaction Rating by Most Active University)
- **Next:** Page 23 (Survey Completion / Thank You)

---

## Page 23: Survey Completion / Thank You


### Page Title
"Survey Completion"

### Content

**Main Message:**
"Thank you for taking the time to complete the QS Global Employer Survey. Your responses will contribute to the QS World University Rankings, QS Sustainability Rankings and other analytical outputs that we publish throughout the year."

**Closing:**
"Kind regards,  
QS"

### Page Characteristics
- Final page of the survey
- No form fields or inputs
- No navigation buttons (survey is complete)
- Clean, simple thank you message
- Acknowledges contribution to multiple QS rankings and publications

### Survey Flow Complete
This marks the end of the 23-page QS Global Employer Survey.

---

## Survey Summary

### Total Pages: 23

**Pages 1-12: Core Employer Information**
1. Demographics & Contact Info
2. Role Category
3. Management Role, Location, Gender, Education (Conditional)
4. Graduation Timing (Conditional)
5. Main Industry
6. Organization Size
7. Hiring Decision Levels
8. Graduate Business Programs / Regional Experience (Conditional)
9. Regional Experience (Conditional - MBA path)
10. Top Universities Nomination
11. Discipline Selection
12. Hiring Functions

**Pages 13-17: Skills & Experience Assessment**
13. Skills Importance Rating (19 core skills)
14. Skills Satisfaction by Country (19 core skills)
15. Most Active Recruitment University Selection
16. Skills Satisfaction by University (19 core skills)
17. International Study Experience Value

**Pages 18-21: Occupational Skills Deep Dive**
18. Occupational Categories Selection (41+ categories)
19. Occupation-Specific Skills Selection (200+ skills, filtered)
20. Skills Satisfaction by Country (selected occupation skills)
21. Skills Satisfaction by University (selected occupation skills)

**Pages 22-23: Closing**
22. Contact Preferences & Consent
23. Thank You / Completion

---

## Version History

### Version 2 (December 25, 2025)
- Created verified version based on live survey cross-checking
- Corrected conditional logic flows throughout survey
- All 23 pages documented and verified
- Complete survey flow mapped from start to finish

### Version 1 (Original)
- Initial documentation created from survey observation
- Some conditional logic may not have been fully captured
- Preserved in `QS_EMPLOYER_SURVEY_COMPLETE.md` for reference

---

**Documentation Complete: December 25, 2025**

---

## Version History

### Version 2 (December 25, 2025)
- Created verified version based on live survey cross-checking
- Corrected conditional logic flows
- Page 1 verified and migrated from V1

### Version 1 (Original)
- Initial documentation created from survey observation
- Some conditional logic may not have been fully captured
- Preserved in `QS_EMPLOYER_SURVEY_COMPLETE.md` for reference

