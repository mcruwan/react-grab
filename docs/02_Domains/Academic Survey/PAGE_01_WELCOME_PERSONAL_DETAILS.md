# Page 1: Welcome & Personal Details

**Survey:** QS Global Academic Survey  
**Page Number:** 1 of 13  
**Navigation:** Start → [Page 2: Knowledge Specification](./PAGE_02_KNOWLEDGE_SPECIFICATION.md)

---

## Welcome Message

Thank you for taking part in our annual QS Global Academic Survey.

The results will be viewed by millions of people around the world.

We appreciate you taking the time to share your opinions on the world's leading universities in your field.

---

## Personal Details

**Privacy Notice:** Personal information will not be shared with third parties and your responses will only ever be used in de-identifiable form.

### Basic Information

**Given Name** [Text Input]

**Family Name** [Text Input]

**Email Address** [Text Input]  
*Please provide a valid professional email address for verification purposes.*

**Department** [Text Input]

**Job Title** [Text Input]

**ORCID iD** [Text Input]

### Demographics

**Gender** [Radio Button]  
*Answers to this question are for additional demographic information purpose and will be published in aggregate form only.*

- Female
- Male
- Other
- Prefer not to say

### Professional Information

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

### Location

**Country/Territory** * [Required] [Dropdown]  
*Please select the location with which you have greatest familiarity in terms of higher education and academic research.*

*Full country list available (190+ countries)*

#### Conditional Location Fields

**State/Territory** * [Conditional Field] [Dropdown]  
*Appears only if "United States" is selected*  
*Please specify the state/territory.*

*Options: 52 US states and territories*

**Province** * [Conditional Field] [Dropdown]  
*Appears only if "China Mainland" is selected*  
*Please specify the province.*

*Options: 25 Chinese provinces*

### Institution Information

**Your Institution** * [Required] [Autocomplete Search]

*Typing in the box should return a number of matching institutions - click on the one you are looking for to define your choice. Try and choose a unique part of the name for best results. If no match is found, hit [Enter] to add your institution.*

**Number of years in academia** [Numeric Input]  
*Please enter the nearest whole number of years you have been working as an academic (enter numerical value only)*

---

## Conditional Logic

- **Country = "United States"** → Shows "State/Territory" dropdown (required)
- **Country = "China Mainland"** → Shows "Province" dropdown (required)

---

## Navigation

- **Next:** [Page 2: Knowledge Specification](./PAGE_02_KNOWLEDGE_SPECIFICATION.md)
- **Back to Overview:** [Survey Overview](./SURVEY_OVERVIEW.md)

