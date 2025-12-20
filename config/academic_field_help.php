<?php

/**
 * Academic Form Field Help Text
 * 
 * Provides contextual tooltips for academic form fields, explaining:
 * - Field purpose and usage
 * - QS Survey mapping and importance
 * - Impact on QS rankings
 * - Best practice recommendations
 */

return [
    /**
     * PERSONAL INFORMATION SECTION
     */
    'given_name' => [
        'importance' => 'medium',
        'qs_page' => 1,
        'title' => 'Given Name',
        'description' => 'First name as it should appear in the QS survey.',
        'qs_impact' => 'Required for academic identification and profile verification.',
        'tip' => 'Use the name that matches academic publications and professional profile.',
    ],

    'family_name' => [
        'importance' => 'medium',
        'qs_page' => 1,
        'title' => 'Family Name',
        'description' => 'Last name/surname as it should appear in the QS survey.',
        'qs_impact' => 'Required for academic identification and profile verification.',
        'tip' => 'Use the name that matches academic publications and professional profile.',
    ],

    'gender' => [
        'importance' => 'low',
        'qs_page' => 1,
        'title' => 'Gender',
        'description' => 'Gender identification for demographic analysis.',
        'qs_impact' => 'Optional field - does not affect vote weighting or rankings.',
        'tip' => 'Select "Prefer not to say" if you prefer not to disclose.',
    ],

    'country' => [
        'importance' => 'medium',
        'qs_page' => 1,
        'title' => 'Country (Nationality/Residence)',
        'description' => 'Country of nationality or current residence.',
        'qs_impact' => 'Used for geographic distribution analysis. Does not directly affect vote weight.',
        'tip' => 'Select current country of residence for most accurate survey targeting.',
    ],

    'expertise_region' => [
        'importance' => 'critical',
        'qs_page' => 1,
        'title' => 'Region of Higher Education Expertise',
        'description' => 'The specific country/territory where you have the deepest knowledge of higher education and academic research.',
        'qs_impact' => 'CRITICAL: Determines which universities appear as "domestic" options in the survey (up to 10 domestic nominations). Affects regional ranking weighting and vote distribution.',
        'tip' => 'Select the country whose universities and academic system you know best. This is different from nationality - it\'s about expertise.',
    ],

    'state_province' => [
        'importance' => 'medium',
        'qs_page' => 1,
        'title' => 'State/Province',
        'description' => 'State (for USA) or Province (for China) - conditional field based on expertise region.',
        'qs_impact' => 'Required by QS Survey for USA and China academics. Provides granular geographic data.',
        'tip' => 'Only appears when USA or China is selected as expertise region.',
    ],

    /**
     * PROFESSIONAL INFORMATION SECTION
     */
    'university_id' => [
        'importance' => 'critical',
        'qs_page' => 1,
        'title' => 'University Affiliation',
        'description' => 'The institution where this academic currently works.',
        'qs_impact' => 'CRITICAL: QS automatically excludes own institution from voting options. Also used for institutional diversity checks.',
        'tip' => 'Ensure correct affiliation - academics cannot vote for their own university.',
    ],

    'department' => [
        'importance' => 'medium',
        'qs_page' => 1,
        'title' => 'Department',
        'description' => 'Academic department or faculty.',
        'qs_impact' => 'Provides context for subject expertise. Not directly weighted but supports profile credibility.',
        'tip' => 'Use official department name (e.g., "Computer Science", "Business School").',
    ],

    'job_title' => [
        'importance' => 'medium',
        'qs_page' => 1,
        'title' => 'Job Title',
        'description' => 'Official position title at the institution.',
        'qs_impact' => 'Complements job classification. Helps verify academic rank and seniority.',
        'tip' => 'Use official title (e.g., "Associate Professor of Economics", "Dean of Engineering").',
    ],

    'job_classification' => [
        'importance' => 'critical',
        'qs_page' => 1,
        'title' => 'Job Classification',
        'description' => 'QS standardized job classification that determines vote weighting.',
        'qs_impact' => 'MAXIMUM IMPACT: QS weights votes based on academic seniority. Professor/Dean/VP carry highest weight (30+ points), while junior roles have lower impact.',
        'tip' => 'Select "Professor / Associate Professor" or "Head of Department" for maximum vote weight. Senior roles = higher ranking impact.',
    ],

    'academic_rank' => [
        'importance' => 'medium',
        'qs_page' => null,
        'title' => 'Academic Rank (Internal)',
        'description' => 'Internal academic rank classification for system use.',
        'qs_impact' => 'Not directly sent to QS. Used for internal tracking and reporting.',
        'tip' => 'Should align with job_classification for consistency.',
    ],

    'years_in_academia' => [
        'importance' => 'high',
        'qs_page' => 1,
        'title' => 'Years in Academia',
        'description' => 'Total number of years working in higher education and academic research.',
        'qs_impact' => 'HIGH IMPACT: QS weights votes by experience. 15+ years = highest weight (25 points), 10-15 years = high weight (20 points).',
        'tip' => 'Target 10+ years for strong vote weight. 15+ years is optimal for maximum impact.',
    ],

    /**
     * REGIONAL EXPERTISE SECTION
     */
    'regional_knowledge_main' => [
        'importance' => 'critical',
        'qs_page' => 2,
        'title' => 'Regional Knowledge Area',
        'description' => 'Broader geographical area of expertise (Americas, Europe/MEA, Asia/Pacific).',
        'qs_impact' => 'CRITICAL: "Your answers to this section govern the questions you will be asked on subsequent pages and may also have some influence on how the results are interpreted" (QS Survey quote).',
        'tip' => 'Select "All regions" to maximize voting eligibility across all regional rankings. This differs from expertise_region (specific country).',
    ],

    'regional_knowledge_sub' => [
        'importance' => 'high',
        'qs_page' => 2,
        'title' => 'Regional Sub-Area',
        'description' => 'Specific sub-region within the main regional knowledge area.',
        'qs_impact' => 'Provides granular expertise specification. Affects which regional rankings the votes count toward.',
        'tip' => 'Optional but recommended. Example: If Americas selected, choose "USA West Coast & South West" or "Canada".',
    ],

    /**
     * SUBJECT EXPERTISE SECTION
     */
    'broad_subject_categories' => [
        'importance' => 'critical',
        'qs_page' => 2,
        'title' => 'Broad Subject Categories',
        'description' => 'Select UP TO 2 broad subject areas with which you are most familiar.',
        'qs_impact' => 'CRITICAL: Controls which QS Faculty Area Rankings your votes count toward. Also filters specific subjects shown in Page 3.',
        'tip' => 'Maximum 2 selections allowed by QS. Choose categories matching actual expertise - votes only count for matching subjects.',
    ],

    'specific_subject_1' => [
        'importance' => 'critical',
        'qs_page' => 3,
        'title' => 'Specific Subject (Primary)',
        'description' => 'Your PRIMARY subject area of expertise.',
        'qs_impact' => 'CRITICAL: Determines which QS Subject Rankings (60+ subjects) your votes count toward. Vote weight is highest when expertise matches voting area.',
        'tip' => 'Select the subject where you have deepest expertise. This triggers subject-specific university nominations in survey.',
    ],

    'specific_subject_2' => [
        'importance' => 'critical',
        'qs_page' => 3,
        'title' => 'Specific Subject (Secondary)',
        'description' => 'Your SECONDARY subject area of expertise (optional, up to 2 total).',
        'qs_impact' => 'CRITICAL: Allows voting for a second subject ranking. Each subject gets separate university nomination page (up to 10 universities).',
        'tip' => 'Optional but recommended if academic has genuine expertise in a second area.',
    ],

    'subject_sub_specializations' => [
        'importance' => 'medium',
        'qs_page' => 3,
        'title' => 'Subject Sub-Specializations',
        'description' => 'Detailed sub-fields within selected subjects (e.g., AI, Machine Learning for Computer Science).',
        'qs_impact' => 'Provides granular expertise data. Helps QS understand specific knowledge areas within subjects.',
        'tip' => 'Optional. Select sub-specializations that match your actual research/teaching focus.',
    ],

    'specialized_in' => [
        'importance' => 'low',
        'qs_page' => null,
        'title' => 'Specialized In',
        'description' => 'Free-text description of additional specialization areas.',
        'qs_impact' => 'Not directly mapped to QS Survey. Used for internal reference and profile enrichment.',
        'tip' => 'Use for keywords like "data science", "public policy", "educational leadership".',
    ],

    /**
     * ACADEMIC IDENTITY SECTION
     */
    'orcid_id' => [
        'importance' => 'medium',
        'qs_page' => 1,
        'title' => 'ORCID iD',
        'description' => 'Open Researcher and Contributor ID - unique identifier for researchers.',
        'qs_impact' => 'Helps verify academic identity and link to publication records. Supports profile credibility.',
        'tip' => 'Format: 0000-0001-2345-6789. Verify at orcid.org.',
    ],

    'h_index' => [
        'importance' => 'high',
        'qs_page' => null,
        'title' => 'H-Index',
        'description' => 'Research impact metric - number of papers (h) with at least h citations.',
        'qs_impact' => 'HIGH IMPACT: Indicates research credibility and influence. Higher h-index = stronger vote weight. 30+ is excellent, 20+ is strong, 15+ is good.',
        'tip' => 'Target h-index of 15+ for credible senior academic profile. 20+ for optimal vote weight.',
    ],

    'publications_count' => [
        'importance' => 'medium',
        'qs_page' => null,
        'title' => 'Publications Count',
        'description' => 'Total number of academic publications, papers, or research outputs.',
        'qs_impact' => 'Supports research credibility. More publications indicate established academic track record.',
        'tip' => 'Target 50+ publications for senior academics. 100+ is strong for professors.',
    ],

    /**
     * SURVEY MANAGEMENT SECTION
     */
    'status' => [
        'importance' => 'low',
        'qs_page' => null,
        'title' => 'Academic Status',
        'description' => 'Internal status tracking (Active, Inactive, Do Not Contact).',
        'qs_impact' => 'No QS impact. Used for internal management and communication preferences.',
        'tip' => 'Set to "Active" for academics eligible for survey participation.',
    ],

    'consent_status' => [
        'importance' => 'medium',
        'qs_page' => null,
        'title' => 'Consent Status',
        'description' => 'GDPR/privacy consent status for communications.',
        'qs_impact' => 'Required for legal compliance. Must be "Consent Given" to send survey invitations.',
        'tip' => 'Ensure consent is obtained before contacting academics.',
    ],

    /**
     * SOCIAL ENGAGEMENT SECTION
     */
    'social_engagement' => [
        'importance' => 'low',
        'qs_page' => 9,
        'title' => 'Social Engagement',
        'description' => 'Rating of university\'s commitment to social issues (climate, equality, ethics).',
        'qs_impact' => 'LOW: Only affects QS Sustainability Rankings (5% of total score). Does not affect main Academic Reputation ranking.',
        'tip' => 'Optional section in QS Survey. Focus on Pages 4, 6, 7 for maximum ranking impact.',
    ],

    /**
     * VOTE WEIGHT ESTIMATION (Calculated Field)
     */
    'vote_weight_score' => [
        'importance' => 'critical',
        'qs_page' => null,
        'title' => 'Estimated QS Vote Weight Score',
        'description' => 'Calculated score (0-100) estimating this academic\'s vote weighting in QS rankings.',
        'qs_impact' => 'MAXIMUM IMPACT: Combines job classification (35pts), years in academia (25pts), h-index (20pts), publications (15pts), and title (5pts).',
        'tip' => 'Target 70+ for optimal impact. 80+ is excellent. Prioritize academics with high scores for QS survey participation.',
    ],
];



