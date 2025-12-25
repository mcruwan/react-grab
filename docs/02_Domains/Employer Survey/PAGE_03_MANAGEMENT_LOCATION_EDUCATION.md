# Page 3: Management, Location & Education (Conditional Demographics)

**Survey:** QS Global Employer Survey  
**Page Number:** 3 of 23  
**Navigation:** [← Page 2](./PAGE_02_ROLE_CATEGORY.md) | [Page 4 →](./PAGE_04_GRADUATION_TIMING.md)

---

## Conditional Logic Flow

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

## Management Question (Path B Only)

**Displayed for:** Consultant / Advisor, Analyst / Specialist, Administrator / Coordinator

**Note:** This question is SKIPPED for C-level, Director, HR/Recruitment, and Manager roles.

### Question

**Question:** Does your current role involve managing or supervising staff?  
**Field Type:** Radio Button (Single Selection)

**Options:**
1. Yes
2. No

---

## Demographics (All Paths)

### Location *

**Field Type:** Required Dropdown  
**Help Text:** Please select the country/territory you are most familiar with in terms of Higher Education:

**Countries List:**

Afghanistan, Albania, Algeria, Andorra, Angola, Anguilla, Antarctica, Antigua and Barbuda, Argentina, Armenia, Aruba, Australia, Austria, Azerbaijan, Bahamas, Bahrain, Bangladesh, Barbados, Belarus, Belgium, Belize, Benin, Bhutan, Bolivia, Bosnia and Herzegovina, Botswana, Brazil, British Indian Ocean Territory, Brunei Darussalam, Bulgaria, Burkina Faso, Burundi, Cambodia, Cameroon, Canada, Cape Verde, Cayman Islands, Central African Republic, Chad, Chile, China Mainland, Colombia, Comoros, Costa Rica, Croatia, Cuba, Curaçao, Cyprus, Czech Republic, Democratic Republic of the Congo, Denmark, Djibouti, Dominica, Dominican Republic, Ecuador, Egypt, El Salvador, Equatorial Guinea, Eritrea, Estonia, Eswatini, Ethiopia, Fiji, Finland, France, French Guiana, French Polynesia, Gabon, Gambia, Georgia, Germany, Ghana, Gibraltar, Greece, Greenland, Grenada, Guatemala, Guernsey, Guinea, Guyana, Haiti, Honduras, Hong Kong SAR, Hungary, Iceland, India, Indonesia, Iran, Iraq, Ireland, Israel, Italy, Ivory Coast, Jamaica, Japan, Jordan, Kazakhstan, Kenya, Kosovo, Kuwait, Kyrgyzstan, Laos, Latvia, Lebanon, Liberia, Libya, Liechtenstein, Lithuania, Luxembourg, Macau SAR, Macedonia, Madagascar, Malawi, Malaysia, Maldives, Mali, Malta, Mauritania, Mauritius, Mayotte, Mexico, Moldova, Monaco, Mongolia, Montenegro, Morocco, Mozambique, Myanmar, Namibia, Nepal, Netherlands, Netherlands Antilles, New Zealand, Nicaragua, Niger, Nigeria, North Korea, Norway, Oman, Pakistan, Palestine (State of), Panama, Papua New Guinea, Paraguay, Peru, Philippines, Poland, Portugal, Puerto Rico, Qatar, Romania, Russia, Rwanda, Saint Barthelemy, Saint Kitts and Nevis, Saint Lucia, Saint Vincent and the Grenadines, Samoa, Saudi Arabia, Senegal, Serbia, Seychelles, Sierra Leone, Singapore, Slovakia, Slovenia, Somalia, South Africa, South Korea, South Sudan, Spain, Sri Lanka, Sudan, Suriname, Sweden, Switzerland, Syria, Taiwan, Tajikistan, Tanzania, Thailand, Timor - Leste, Togo, Tonga, Trinidad and Tobago, Tunisia, Turkey, Turkmenistan, Turks and Caicos Islands, Uganda, Ukraine, United Arab Emirates, United Kingdom, United States, Uruguay, Uzbekistan, Venezuela, Vietnam, Virgin Islands [British], Yemen, Zambia, Zimbabwe, Other

#### Conditional: Country Specification

**Trigger:** If "Other" is selected  
**Field Label:** Please specify the country / territory name:  
**Field Type:** Text Input

#### Conditional: State/Territory (USA) *

**Trigger:** If "United States" is selected  
**Field Type:** Required Dropdown  
**Help Text:** Please select the state/territory you are located in.

**Options:** AL - Alabama, AK - Alaska, AZ - Arizona, AR - Arkansas, CA - California, CO - Colorado, CT - Connecticut, DE - Delaware, FL - Florida, GA - Georgia, HI - Hawaii, ID - Idaho, IL - Illinois, IN - Indiana, IA - Iowa, KS - Kansas, KY - Kentucky, LA - Louisiana, ME - Maine, MD - Maryland, MA - Massachusetts, MI - Michigan, MN - Minnesota, MS - Mississippi, MO - Missouri, MT - Montana, NE - Nebraska, NV - Nevada, NH - New Hampshire, NJ - New Jersey, NM - New Mexico, NY - New York, NC - North Carolina, ND - North Dakota, OH - Ohio, OK - Oklahoma, OR - Oregon, PA - Pennsylvania, RI - Rhode Island, SC - South Carolina, SD - South Dakota, TN - Tennessee, TX - Texas, UT - Utah, VT - Vermont, VA - Virginia, WA - Washington, WV - West Virginia, WI - Wisconsin, WY - Wyoming, AS - American Samoa, DC - District of Columbia, GU - Guam, MP - Northern Mariana Islands

#### Conditional: Province (China) *

**Trigger:** If "China Mainland" is selected  
**Field Type:** Required Dropdown

**Options:** Anhui (安徽), Beijing (北京), Chongqing (重庆), Fujian (福建), Guangdong (广东), Guangxi & Hainan (广西及海南), Guizhou (贵州), Hebei (河北), Heilongjiang, Henan (河南), Hubei (湖北), Hunan (湖南), Jiangsu (江苏), Jiangxi (江西), Jilin (吉林), Liaoning (辽宁), Shaanxi (陕西), Shandong (山东), Shanghai (上海), Shanxi (山西), Sichuan (四川), Tianjin (天津), Yunnan (云南), Zhejiang (浙江), Other (其他)

---

### Gender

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

## Navigation

- **Previous:** [Page 2: Role Category Selection](./PAGE_02_ROLE_CATEGORY.md)
- **Next:** [Page 4: Graduation Timing](./PAGE_04_GRADUATION_TIMING.md) OR [Page 5: Main Industry](./PAGE_05_MAIN_INDUSTRY.md) (if "Secondary" selected)
- **Back to Overview:** [Survey Overview](./SURVEY_OVERVIEW.md)

