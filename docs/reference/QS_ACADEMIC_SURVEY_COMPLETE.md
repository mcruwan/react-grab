# QS Global Academic Survey - Complete Documentation

## Document Metadata

**Survey Type:** Academic Reputation Survey  
**Total Pages:** 13  
**Survey Purpose:** Contributes to QS World University Rankings® (30% weight)  
**Conditional Logic:** Yes - Multiple branching paths based on selections  
**Platform:** Qualtrics  
**Survey Flow:** Linear (Pages 1-3, 6, 9, 11-13) with conditional branches (Pages 4-5, 7-8, 10)

### Conditional Logic Points
- **Page 2 → Pages 4-5:** Voting pages appear for each broad subject category selected (up to 2 pages)
- **Page 3 → Pages 7-8:** Subject-specific voting pages appear for each specific subject selected (up to 2 pages)
- **Page 9 → Page 10:** Two conditional paths based on education level selection
  - **Path 1:** Undergraduate/Doctoral/Executive/Other → Page 10A (Social Engagement) → Page 11
  - **Path 2:** Masters/All → Page 10B (Business Schools) → Page 10A (Social Engagement) → Page 11

---

## Table of Contents

1. [Page 1: Welcome & Personal Details](#page-1-of-13-welcome--personal-details)
2. [Page 2: Knowledge Specification](#page-2-of-13-knowledge-specification)
3. [Page 3: Specific Subjects](#page-3-of-13-specific-subjects)
4. [Page 4: Academic Excellence Voting - Life Sciences & Medicine](#page-4-of-13-academic-excellence-voting---life-sciences--medicine) ⚠️ *Conditional - Only if "Life Sciences & Medicine" selected in Page 2*
5. [Page 5: Academic Excellence Voting - Social Sciences & Management](#page-5-of-13-academic-excellence-voting---social-sciences--management) ⚠️ *Conditional - Only if "Social Sciences & Management" selected in Page 2*
6. [Page 6: Influence Factors Rating](#page-6-of-13-influence-factors-rating)
7. [Page 7: Specific Subject Voting - Accounting & Finance](#page-7-of-13-specific-subject-voting---accounting--finance) ⚠️ *Conditional - Only if "Accounting & Finance" selected in Page 3*
8. [Page 8: Specific Subject Voting - Agriculture & Forestry](#page-8-of-13-specific-subject-voting---agriculture--forestry) ⚠️ *Conditional - Only if "Agriculture & Forestry" selected in Page 3*
9. [Page 9: Education Level Focus](#page-9-of-13-education-level-focus)
10. [Page 10: Conditional Paths](#page-10-of-13-conditional-paths) ⚠️ *Conditional - Two paths based on Page 9 selection*
    - [Page 10A: Social Engagement (Default Path)](#page-10a-social-engagement-default-path)
    - [Page 10B: Business Schools (Conditional Path)](#page-10b-business-schools-conditional-path) ⚠️ *Only if "Masters" or "All" selected in Page 9*
11. [Page 11: Survey Completion & Optional Sections](#page-11-of-13-survey-completion--optional-sections)
12. [Page 12: Further Information & Contact Preferences](#page-12-of-13-further-information--contact-preferences)
13. [Page 13: Further Information (Final)](#page-13-of-13-further-information-final)

---

## Survey Flow Diagram

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                        QS ACADEMIC SURVEY FLOW                              │
└─────────────────────────────────────────────────────────────────────────────┘

┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│   PAGE 1    │────▶│   PAGE 2    │────▶│   PAGE 3    │
│  Personal   │     │  Knowledge  │     │  Specific   │
│  Details    │     │   Spec.     │     │  Subjects   │
└─────────────┘     └──────┬──────┘     └──────┬──────┘
                           │                   │
              ┌────────────┴────────────┐     │
              ▼                         ▼     │
        ┌───────────┐             ┌───────────┐
        │  PAGE 4   │             │  PAGE 5   │
        │ Voting:   │             │ Voting:   │
        │ Life Sci  │             │ Soc Sci   │
        │ (if sel.) │             │ (if sel.) │
        └─────┬─────┘             └─────┬─────┘
              │                         │
              └───────────┬─────────────┘
                          ▼
                   ┌─────────────┐
                   │   PAGE 6    │
                   │  Influence  │
                   │   Factors   │
                   └──────┬──────┘
                          │
              ┌───────────┴───────────┐  (Based on Page 3 selections)
              ▼                       ▼
        ┌───────────┐           ┌───────────┐
        │  PAGE 7   │           │  PAGE 8   │
        │ Subject:  │           │ Subject:  │
        │ Acct&Fin  │           │ Agri&For  │
        │ (if sel.) │           │ (if sel.) │
        └─────┬─────┘           └─────┬─────┘
              │                       │
              └───────────┬───────────┘
                          ▼
                   ┌─────────────┐
                   │   PAGE 9    │
                   │  Education  │
                   │   Level     │
                   └──────┬──────┘
                          │
         ┌────────────────┼────────────────┐
         │ Masters/All    │                │ Other selections
         ▼                │                ▼
   ┌───────────┐          │          ┌───────────┐
   │ PAGE 10B  │          │          │ PAGE 10A  │
   │ Business  │──────────┘─────────▶│  Social   │
   │ Schools   │                     │Engagement │
   └───────────┘                     └─────┬─────┘
                                           │
                                           ▼
                                    ┌─────────────┐
                                    │   PAGE 11   │
                                    │ Completion  │
                                    │ + Optional  │
                                    └──────┬──────┘
                                           │
                                           ▼
                                    ┌─────────────┐
                                    │   PAGE 12   │
                                    │  Contact    │
                                    │   Prefs     │
                                    └──────┬──────┘
                                           │
                                           ▼
                                    ┌─────────────┐
                                    │   PAGE 13   │
                                    │   Final     │
                                    └─────────────┘
```

### Survey Flow Summary

| Phase | Pages | Purpose | Impact |
|-------|-------|---------|--------|
| **Profile Setup** | 1-3 | Collect academic profile, expertise areas, subject specializations | Determines conditional pages |
| **Broad Category Voting** | 4-5 | Nominate universities for broad subject categories (up to 2) | **30% of QS Rankings** |
| **Influence Factors** | 6 | Rate factors influencing nominations | Research only (not ranked) |
| **Subject-Specific Voting** | 7-8 | Nominate universities for specific subjects (up to 2) | **QS Subject Rankings** |
| **Role-Based Questions** | 9-10 | Education level focus, social engagement, business schools | Sustainability Rankings (5%) |
| **Completion** | 11-13 | Survey completion, contact preferences | Optional sections |

### Key Data Dependencies

| Early Selection | Affects | Description |
|-----------------|---------|-------------|
| Page 1: Country | Page 1 | Shows State/Province field for USA/China |
| Page 1: Job Classification | Page 9 | Question text adapts to role |
| Page 2: Broad Subject Categories | Pages 4-5 | Up to 2 voting pages appear |
| Page 2: Regional Knowledge | Pages 4-5 | Filters international university options |
| Page 3: Specific Subjects | Pages 7-8 | Up to 2 subject voting pages appear |
| Page 9: Education Level | Page 10 | Masters/All → Business Schools page |

---

## Page 1 of 13: Welcome & Personal Details

### Welcome Message

Thank you for taking part in our annual QS Global Academic Survey.

The results will be viewed by millions of people around the world.

We appreciate you taking the time to share your opinions on the world's leading universities in your field.

### Personal Details

**Privacy Notice:** Personal information will not be shared with third parties and your responses will only ever be used in de-identifiable form.

**Given Name** [Text Input]

**Family Name** [Text Input]

**Email Address** [Text Input]  
*Please provide a valid professional email address for verification purposes.*

**Department** [Text Input]

**Job Title** [Text Input]

**ORCID iD** [Text Input]

**Gender** [Radio Button]  
*Answers to this question are for additional demographic information purpose and will be published in aggregate form only.*

- Female
- Male
- Other
- Prefer not to say

**Job Classification** * [Required] [Dropdown]  
*Please select the classification that best describes your current position*

- President / Vice-Chancellor
- Vice-President / Deputy Vice-Chancellor
- Senior Administrator
- Head of Department
- Professor / Associate Professor
- Assistant Professor
- Senior Lecturer
- Lecturer
- Research Specialist
- Administrator / Functional Manager
- Research Assistant
- Teaching Assistant
- Admissions Officer
- Librarian / Library Assistant
- Other

**Country/Territory** * [Required] [Dropdown]  
*Please select the location with which you have greatest familiarity in terms of higher education and academic research.*

*Options: Full country list (Afghanistan, Albania, Algeria, Andorra, Angola, Anguilla, Antarctica, Antigua and Barbuda, Argentina, Armenia, Aruba, Australia, Austria, Azerbaijan, Bahamas, Bahrain, Bangladesh, Barbados, Belarus, Belgium, Belize, Benin, Bhutan, Bolivia, Bosnia and Herzegovina, Botswana, Brazil, British Indian Ocean Territory, Brunei Darussalam, Bulgaria, Burkina Faso, Burundi, Cambodia, Cameroon, Canada, Cape Verde, Cayman Islands, Central African Republic, Chad, Chile, China Mainland, Colombia, Comoros, Costa Rica, Croatia, Cuba, CuraÃ§ao, Cyprus, Czech Republic, Democratic Republic of the Congo, Denmark, Djibouti, Dominica, Dominican Republic, Ecuador, Egypt, El Salvador, Equatorial Guinea, Eritrea, Estonia, Eswatini, Ethiopia, Fiji, Finland, France, French Guiana, French Polynesia, Gabon, Gambia, Georgia, Germany, Ghana, Gibraltar, Greece, Greenland, Grenada, Guatemala, Guernsey, Guinea, Guyana, Haiti, Honduras, Hong Kong SAR, Hungary, Iceland, India, Indonesia, Iran, Iraq, Ireland, Israel, Italy, Ivory Coast, Jamaica, Japan, Jordan, Kazakhstan, Kenya, Kosovo, Kuwait, Kyrgyzstan, Laos, Latvia, Lebanon, Liberia, Libya, Liechtenstein, Lithuania, Luxembourg, Macau SAR, Macedonia, Madagascar, Malawi, Malaysia, Maldives, Mali, Malta, Mauritania, Mauritius, Mayotte, Mexico, Moldova, Monaco, Mongolia, Montenegro, Morocco, Mozambique, Myanmar, Namibia, Nepal, Netherlands, Netherlands Antilles, New Zealand, Nicaragua, Niger, Nigeria, North Korea, Norway, Oman, Pakistan, Palestine (State of), Panama, Papua New Guinea, Paraguay, Peru, Philippines, Poland, Portugal, Puerto Rico, Qatar, Romania, Russia, Rwanda, Saint Barthelemy, Saint Kitts and Nevis, Saint Lucia, Saint Vincent and the Grenadines, Samoa, Saudi Arabia, Senegal, Serbia, Seychelles, Sierra Leone, Singapore, Slovakia, Slovenia, Somalia, South Africa, South Korea, South Sudan, Spain, Sri Lanka, Sudan, Suriname, Sweden, Switzerland, Syria, Taiwan, Tajikistan, Tanzania, Thailand, Timor - Leste, Togo, Tonga, Trinidad and Tobago, Tunisia, Turkey, Turkmenistan, Turks and Caicos Islands, Uganda, Ukraine, United Arab Emirates, United Kingdom, United States, Uruguay, Uzbekistan, Venezuela, Vietnam, Virgin Islands [British], Yemen, Zambia, Zimbabwe, Other)*

### Conditional Location Fields

**State/Territory** * [Conditional Field] [Dropdown]  
*If USA selected:*

*Options: AL - Alabama, AK - Alaska, AZ - Arizona, AR - Arkansas, CA - California, CO - Colorado, CT - Connecticut, DE - Delaware, FL - Florida, GA - Georgia, HI - Hawaii, ID - Idaho, IL - Illinois, IN - Indiana, IA - Iowa, KS - Kansas, KY - Kentucky, LA - Louisiana, ME - Maine, MD - Maryland, MA - Massachusetts, MI - Michigan, MN - Minnesota, MS - Mississippi, MO - Missouri, MT - Montana, NE - Nebraska, NV - Nevada, NH - New Hampshire, NJ - New Jersey, NM - New Mexico, NY - New York, NC - North Carolina, ND - North Dakota, OH - Ohio, OK - Oklahoma, OR - Oregon, PA - Pennsylvania, RI - Rhode Island, SC - South Carolina, SD - South Dakota, TN - Tennessee, TX - Texas, UT - Utah, VT - Vermont, VA - Virginia, WA - Washington, WV - West Virginia, WI - Wisconsin, WY - Wyoming, AS - American Samoa, DC - District of Columbia, GU - Guam, MP - Northern Mariana Islands*

**Province** * [Conditional Field] [Dropdown]  
*If China selected:*

*Options: Anhui (å®‰å¾½), Beijing (åŒ—äº¬), Chongqing (é‡åº†), Fujian (ç¦å»º), Guangdong (å¹¿ä¸œ), Guangxi & Hainan (å¹¿è¥¿åŠæµ·å—), Guizhou (è´µå·ž), Hebei (æ²³åŒ—), Heilongjiang (é»‘é¾™æ±Ÿ), Henan (æ²³å—), Hubei (æ¹–åŒ—), Hunan (æ¹–å—), Jiangsu (æ±Ÿè‹), Jiangxi (æ±Ÿè¥¿), Jilin (å‰æž—), Liaoning (è¾½å®), Shaanxi (é™•è¥¿), Shandong (å±±ä¸œ), Shanghai (ä¸Šæµ·), Shanxi (å±±è¥¿), Sichuan (å››å·), Tianjin (å¤©æ´¥), Yunnan (äº‘å—), Zhejiang (æµ™æ±Ÿ), Other (å…¶ä»–)*

### Institution Selection

**Your Institution** * [Required] [Autocomplete Search]

*This field has a searchable list of universities. You can search for the university and select it from filtered results. If no match is found, press Enter to add your institution manually.*

- Start typing and select from filtered list
- Use distinctive search terms (e.g., "University" will return too many matches)
- If no match found, press Enter to add your institution manually
- Search returned too many choices - please be more specific
- Search returned no matches - please try again, or press return to submit if your institution is not listed

**Number of years in academia** [Numeric Input]  
*Please enter the nearest whole number of years you have been working as an academic (enter numerical value only)*

---

### Page Notes

*Test data selections for Page 1:*
- Job Classification: Professor / Associate Professor
- Country: Singapore
- Institution: NTU Singapore (Nanyang Technological University, Singapore)
- Number of years in academia: 18 years

*Note: These selections affect conditional logic and questions shown on subsequent pages.*

## Page 2 of 13: Knowledge Specification

### Introduction

Your answers to this section of the survey govern the questions you will be asked on subsequent pages and may also have some influence on how the results are interpreted.

The objective is to ask questions that enable you to share your actual knowledge, so please be as accurate and honest as possible.

### Regional Knowledge

**Regional Knowledge** * [Required] [Radio Button]  
*Please can you indicate your regional area of knowledge and also specify if there is a sub-region with which you have particularly detailed knowledge.*

*Please note that the following countries are considered under Europe, Middle East & Africa: Armenia, Cyprus, Georgia, Turkey and Russia.*

**Main Regions:**

- **Americas**
  - USA West Coast & South West
  - USA East Coast & Mid-States
  - Canada
  - Latin America & the Caribbean

- **Europe, Middle East & Africa**
  - UK & Ireland
  - EU (excluding UK & Ireland)
  - Other Europe
  - Middle East
  - Africa

- **Asia, Australia & New Zealand**
  - Asia
  - Australia & New Zealand

- **All regions** *(Recommended for maximum survey impact)*

### Broad Subject Categories

**Broad Subject Categories** * [Required] [Checkbox]  
*Please indicate the broad subject areas with which you are most familiar, in terms of academic excellence. In the next sections you will be asked to identify leading universities in EACH of the categories you select here.*

*Maximum 2 categories can be selected.*

- **Arts & Humanities**  
  *Suggested Disciplines:* American Studies; Archaeology; Architecture/Built Environment; Area Studies; Art & Design; Classics, Drama, Dance & Performing Arts; English Language & Literature; History; Languages & Linguistics; Music; Philosophy; Theology, Divinity & Religious Studies

- **Engineering & Technology**  
  *Suggested Disciplines:* Chemical Engineering; Civil Engineering; Computer Science; Electrical & Electronic Engineering; General Engineering; Mechanical, Aeronautical & Manufacturing Engineering; Mineral & Mining Engineering; Nanotechnology

- **Life Sciences & Medicine**  
  *Suggested Disciplines:* Agriculture; Biological Sciences; Clinical Psychology; Dentistry; Food Science & Technology; Health Sciences; Medicine and Medical-related Studies; Neuroscience; Nursing; Pharmacy & Pharmacology; Psychiatry; Public Health; Veterinary Science

- **Natural Sciences**  
  *Suggested Disciplines:* Applied Mathematics; Astronomy; Chemistry; Earth Sciences; Environmental Sciences; Geography; Metallurgy & Materials; Physics; Pure Mathematics

- **Social Sciences & Management**  
  *Suggested Disciplines:* Accounting & Finance; Anthropology; Business & Management Studies; Communication, Cultural & Media Studies; Development Studies; Economics & Econometrics; Education; Law; Library & Information Management; Politics & International Studies; Sociology; Social Policy & Administration; Social Psychology; Social Work; Sports-related Subjects; Statistics & Operational Research; Town & Country Planning

---

### Page Notes

*Test data selections for Page 2:*
- Regional Knowledge: All regions (selected for maximum survey impact - QS survey may weight votes differently based on region selection)
- Broad Subject Categories: Life Sciences & Medicine, Social Sciences & Management (maximum 2 selections)

*Note: The selection of broad subject categories determines which voting pages appear later in the survey. Each selected category will have its own university nomination page.*

## Page 3 of 13: Specific Subjects

### Subject Selection

**Specific Subjects** * [Required] [Checkbox]  
*Please specify **UP TO TWO SUBJECT** areas with which you have most familiarity.*

*Note: The list of available subjects is filtered based on the broad subject categories selected in Page 2.*

**Available Subjects:**

- Accounting & Finance
- Agriculture & Forestry
- Anatomy & Physiology
- Anthropology
- Archaeology
- Architecture & Built Environment
- Art & Design
- Astronomy
- Biological Sciences
- Business & Management Studies
- Chemistry
- Classics & Ancient History
- Communication & Media Studies
- Computer Science
- Cultural Studies
- Dentistry
- Development Studies
- Drama; Dance & Performing Arts
- Earth Sciences
- Economics & Econometrics
- Education
- Engineering - Aeronautical & Aerospace
- Engineering - Chemical
- Engineering - Civil & Structural
- Engineering - Electrical & Electronic
- Engineering - Mechanical & Manufacturing
- Engineering - Mineral & Mining
- Engineering - Other
- English Language & Literature
- Environmental Sciences
- European Studies
- Fashion
- Geography
- History
- History of: Art; Architecture; Design
- Hospitality & Leisure Management
- Law
- Library & Information Management
- Linguistics
- Marine Sciences
- Marketing
- Materials Science
- Mathematics
- Medicine
- Modern Languages
- Music
- Nursing
- Pharmacology
- Pharmacy
- Philosophy
- Physics
- Politics & International Studies
- Psychology
- Social Policy & Administration
- Social Work
- Sociology
- Sports-related Subjects
- Statistics & Operational Research
- Theology; Divinity & Religious Studies
- Tourism
- Veterinary Science
- Other

### Conditional Sub-Specializations

*Note: When certain subjects are selected, additional sub-specialization questions appear on the same page. These are conditional fields that dynamically appear based on subject selection.*

#### Drama; Dance & Performing Arts Sub-Specializations

**Please select which of the Drama; Dance & Performing Arts fields you are specialized in:** [Checkbox]

- Dance
- Drama
- Film
- Music
- Other
- None

#### Computer Science Sub-Specializations

**Please select which of the Computer Science fields you are specialized in:** [Checkbox]

- Artificial Intelligence
- Data Analytics
- Data Science
- Hardware and Architecture
- Information Systems
- Machine Learning
- Software Engineering
- User Experience Design
- Visual Computing & Robotics
- Other
- None

#### Art & Design Sub-Specializations

**Please select which of the Art & Design fields you are specialized in:** [Checkbox]

- Fashion design
- Graphic design
- Painting
- Photography
- Printmaking
- Sculpture
- User Experience Design
- Other
- None

#### Business and Administration Sub-Specializations

**Please select which of the Business and Administration fields you are specialized in:** [Checkbox]

- Accounting
- Business Analytics
- Entrepreneurship / Innovation
- Finance / Economics
- Healthcare
- Human Resources
- International Trade
- Law
- Leadership
- Management
- Marketing
- Operations Management
- Real Estate
- Strategy
- Supply Chain
- Sustainability Management (CSR)
- Technology
- None

---

### Page Notes

*Test data selections for Page 3:*
- Specific Subjects: Accounting & Finance, Agriculture & Forestry (2 subjects selected, maximum allowed)

*Note: The selection of specific subjects determines which subject-specific voting pages appear later in the survey. Sub-specializations are optional and appear conditionally based on subject selection.*

## Page 4 of 13: Academic Excellence Voting - Life Sciences & Medicine

### University Nominations

**Please nominate:** up to **10** domestic (Singapore) universities and up to **30** international universities that demonstrate academic excellence in the **Life Sciences & Medicine** subject area. Your own institution will not appear.

### Instructions

The following two questions form the heart of your contribution to the **QS World University RankingsÂ®**. Typing in to each box should return a number of matching institutions - select the one you are looking for and type again for your next choice. Try to choose a unique part of the name for best results and please be patient - we have a big list to search through and it may take a few seconds.

*Note: Search returned too many choices - please be more specific. Search returned no matches - please try again.*

### Domestic Institutions

**Domestic Institutions** * [Required] [Autocomplete Search]  
*Singapore universities - Up to 10 nominations*

- Start typing and select from filtered list
- Use distinctive search terms (e.g., "University" will return too many matches)
- If no match found, press Enter to add your institution manually

### International Institutions

**International Institutions** * [Required] [Autocomplete Search]  
*International universities - Up to 30 nominations*

- Start typing and select from filtered list
- Use distinctive search terms for best results
- If no match found, press Enter to add your institution manually

### Other Commended Institutions

**Other Commended Institutions** [Text Area]  
*Please list any institutions from other regions that you consider amongst the world's finest for academic excellence in Life Sciences & Medicine*

---

### Page Notes

*This page appears for each broad subject category selected in Page 2. Since "Life Sciences & Medicine" was selected, this voting page appears.*

*Note: University nominations are optional - you can skip with "Continue Without Answering" dialog, but nominations directly contribute to QS World University Rankings (30% weight).*

## Page 5 of 13: Academic Excellence Voting - Social Sciences & Management

### University Nominations

**Please nominate:** up to **10** domestic (Singapore) universities and up to **30** international universities that demonstrate academic excellence in the **Social Sciences & Management** subject area. Your own institution will not appear.

### Instructions

The following two questions form the heart of your contribution to the **QS World University RankingsÂ®**. Typing in to each box should return a number of matching institutions - select the one you are looking for and type again for your next choice. Try to choose a unique part of the name for best results and please be patient - we have a big list to search through and it may take a few seconds.

*Note: Search returned too many choices - please be more specific. Search returned no matches - please try again.*

### Domestic Institutions

**Domestic Institutions** * [Required] [Autocomplete Search]  
*Singapore universities - Up to 10 nominations*

- Start typing and select from filtered list
- Use distinctive search terms (e.g., "University" will return too many matches)
- If no match found, press Enter to add your institution manually

### International Institutions

**International Institutions** * [Required] [Autocomplete Search]  
*International universities - Up to 30 nominations*

- Start typing and select from filtered list
- Use distinctive search terms for best results
- If no match found, press Enter to add your institution manually

### Other Commended Institutions

**Other Commended Institutions** [Text Area]  
*Please list any institutions from other regions that you consider amongst the world's finest for academic excellence in Social Sciences & Management*

---

### Page Notes

*This page appears for each broad subject category selected in Page 2. Since "Social Sciences & Management" was selected, this voting page appears.*

*Note: University nominations are optional - you can skip with "Continue Without Answering" dialog, but nominations directly contribute to QS World University Rankings (30% weight).*

## Page 6 of 13: Influence Factors Rating

### Influence Factors Assessment

**For universities you have nominated in Singapore, please mention to what extent the following factors influenced your decision:**  
*Where 1 means No Influence, and 5 means Strong Influence.*  
**This question will not be considered in rankings analysis.**

*Note: This page appears after voting for domestic universities. Each factor is rated using a 5-star rating scale (1-5 stars).*

### Factors to Rate

**Quality of graduates** [Rating Scale: 1-5 stars]

**Volume of research** [Rating Scale: 1-5 stars]

**Faculty's international profile** [Rating Scale: 1-5 stars]

**Environmental impact** [Rating Scale: 1-5 stars]

**Social impact** [Rating Scale: 1-5 stars]

**Infrastructure** [Rating Scale: 1-5 stars]

**International alumni** [Rating Scale: 1-5 stars]

**Research quality** [Rating Scale: 1-5 stars]

**Partnerships with industry** [Rating Scale: 1-5 stars]

**Highly cited papers** [Rating Scale: 1-5 stars]

**Admission criteria** [Rating Scale: 1-5 stars]

**Teaching quality** [Rating Scale: 1-5 stars]

**Other** [Rating Scale: 1-5 stars] [Text Input]

---

### Page Notes

*This page collects QS research data on what factors influence academic voting decisions. The data is NOT used in rankings calculations - it is for QS internal research purposes only.*

*Note: Each factor is rated by clicking on stars (1-5), where 1 = No Influence and 5 = Strong Influence.*

## Page 7 of 13: Specific Subject Voting - Accounting & Finance

### Subject-Specific University Nominations

**Leading Institutions - Accounting & Finance** * [Required] [Autocomplete Search]  
*Please identify up to ten institutions that demonstrates academic excellence in Accounting & Finance.*

### Instructions

*Note: Search returned too many choices - please be more specific. Search returned no matches - please try again.*

- Start typing and select from filtered list
- Use distinctive search terms for best results
- If no match found, press Enter to add your institution manually
- Up to 10 institutions can be nominated

---

### Page Notes

*This page appears for each specific subject selected in Page 3. Since "Accounting & Finance" was selected, this voting page appears.*

*Note: This is subject-specific voting (different from broad category voting in Pages 4-5). These votes contribute to QS Subject Rankings (60+ subjects ranked separately).*

## Page 8 of 13: Specific Subject Voting - Agriculture & Forestry

### Subject-Specific University Nominations

**Leading Institutions - Agriculture & Forestry** * [Required] [Autocomplete Search]  
*Please identify up to ten institutions that demonstrates academic excellence in Agriculture & Forestry.*

### Instructions

*Note: Search returned too many choices - please be more specific. Search returned no matches - please try again.*

- Start typing and select from filtered list
- Use distinctive search terms for best results
- If no match found, press Enter to add your institution manually
- Up to 10 institutions can be nominated

---

### Page Notes

*This page appears for each specific subject selected in Page 3. Since "Agriculture & Forestry" was selected, this voting page appears.*

*Note: This is subject-specific voting (different from broad category voting in Pages 4-5). These votes contribute to QS Subject Rankings (60+ subjects ranked separately). The two subject-specific voting pages (Pages 7-8) correspond to the two subjects selected in Page 3.*

## Page 9 of 13: Education Level Focus

### Role-Specific Question

**In your role as [Job Classification], what level of education are you primarily focused on?** [Radio Button]

*Note: This question adapts based on the job classification selected in Page 1. The question text will show the specific job classification (e.g., "Professor / Associate Professor").*

### Education Level Options

- Undergraduate
- Masters
- Doctoral Degree (PhD, DBA)
- Executive or Continuing Education
- All
- Other

---

### Page Notes

*This is a conditional question that appears based on job classification. The selection determines the next page shown:*
- **Masters** or **All** â†’ Business Schools page (Page 10B) â†’ then Social Engagement (Page 10A)
- **Undergraduate, Doctoral, Executive, Other** â†’ Social Engagement page (Page 10A) directly## Page 10 of 13: Conditional Paths

### Conditional Logic

*Page 10 has conditional paths based on the education level selected in Page 9:*

---

## Page 10A: Social Engagement (Default Path)

*This page appears for: Undergraduate, Doctoral Degree, Executive or Continuing Education, Other*

*Note: If "Masters" or "All" is selected in Page 9, this page appears AFTER Page 10B (Business Schools).*

### Social Engagement Assessment

**Please indicate to what extent you agree with the following statements about your university:** [Rating Scale: 5-point Likert]

*Please skip this question if you would prefer not to comment*

**Rating Scale:**
- Strongly disagree
- Disagree
- Neither agree nor disagree
- Agree
- Strongly agree

### Statements to Rate

**My university prioritizes minimizing its climate change impact in its day-to-day operations** [Rating Scale: 5-point Likert]

**My university has specific measures in place to support employees with disability** [Rating Scale: 5-point Likert]

**My university is committed to supporting LGBT+ equality** [Rating Scale: 5-point Likert]

**My university is committed to supporting gender equality** [Rating Scale: 5-point Likert]

**My university acts ethically in its teaching, its research, and its contribution to society** [Rating Scale: 5-point Likert]

**My university is committed to making a positive impact on society** [Rating Scale: 5-point Likert]

---

## Page 10B: Business Schools (Conditional Path)

*This page appears ONLY if "Masters" or "All" is selected in Page 9.*

### Business School Nominations

**Please identify up to 10 business schools that demonstrate academic excellence in your field(s) of expertise:** * [Required] [Autocomplete Search]

*Note: Search returned too many choices - please be more specific. Search returned no matches - please try again.*

- Start typing and select from filtered list
- Use distinctive search terms for best results
- If no match found, press Enter to add your institution manually
- Up to 10 business schools can be nominated

*After completing this page, the survey continues to Page 10A (Social Engagement).*

---

### Page Notes

*Page 10 has conditional branching:*
- **Path 1:** Undergraduate/Doctoral/Executive/Other â†’ Page 10A (Social Engagement) â†’ Page 11
- **Path 2:** Masters/All â†’ Page 10B (Business Schools) â†’ Page 10A (Social Engagement) â†’ Page 11

*Note: Social Engagement data contributes to QS Sustainability Rankings (5% weight).*## Page 11 of 13: Survey Completion & Optional Sections

### Main Survey Completion

**Thank You!**

You have completed the main part of the survey.

### Optional Additional Sections

*If you can spare a few more minutes of your time, your expertise will be greatly appreciated in the following topics:*

**Submit answers and finalize survey** [Button]  
*Recommended: Complete the survey here*

**Online learning** [Optional Section]  
*Additional questions about online/distance learning*

**Your view on global students' flow** [Optional Section]  
*Additional questions about international student mobility*

**Your experience as a student** [Optional Section]  
*Additional questions about student experience*

---

### Page Notes

*This is the main survey completion page. The survey can be finalized here, or academics can choose to complete optional additional sections for QS research purposes.*

*Note: For standard survey completion, select "Submit answers and finalize survey" to end the survey here.*

## Page 12 of 13: Further Information & Contact Preferences

### Contact Preferences

**Further Information:**

Your details will not be passed to any third parties without your consent. Please tick the boxes below if you wish to be contacted by us: [Checkbox]

- Yes, I would like to receive further insights from QS
- Yes, I would like to be contacted for further research
- Yes, I would like to participate in future editions of the academic survey

---

### Page Notes

*This page appears after selecting "Submit answers and finalize survey" on Page 11.*

*Note: For standard survey completion, select the third option: "Yes, I would like to participate in future editions of the academic survey" to indicate willingness to participate in future surveys.*

## Page 13 of 13: Further Information (Final)

### Contact Preferences

**Further Information:**

Your details will not be passed to any third parties without your consent. Please tick the boxes below if you wish to be contacted by us: [Checkbox]

- Yes, I would like to receive further insights from QS
- Yes, I would like to be contacted for further research
- Yes, I would like to participate in future editions of the academic survey

---

### Page Notes

*This appears to be a duplicate or final confirmation page with the same contact preferences as Page 12.*

*Note: This may appear in certain survey completion paths or as a final confirmation step.*
