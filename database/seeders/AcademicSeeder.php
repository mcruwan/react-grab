<?php

namespace Database\Seeders;

use App\Models\Academic;
use App\Models\AcademicEmail;
use App\Models\University;
use App\Models\Title;
use App\Models\Gender;
use App\Models\Region;
use App\Models\Country;
use App\Models\SubjectCategory;
use App\Models\Subject;
use App\Models\JobClassification;
use App\Models\SocialEngagementOption;
use App\Models\AcademicStatus;
use App\Models\ConsentStatus;
use Illuminate\Database\Seeder;

class AcademicSeeder extends Seeder
{
    public function run(): void
    {
        // Get universities to link academics to
        $universities = University::all();
        
        if ($universities->isEmpty()) {
            $this->command->error('No universities found. Please run UniversitySeeder first.');
            return;
        }

        // Get options from database
        $titles = Title::active()->ordered()->get();
        $genders = Gender::active()->ordered()->get();
        $regions = Region::active()->mainRegions()->ordered()->get();
        $countries = Country::active()->ordered()->get();
        $jobClassifications = JobClassification::active()->ordered()->get();
        $subjects = Subject::active()->ordered()->get();
        $subjectCategories = SubjectCategory::active()->ordered()->get();
        $socialEngagement = SocialEngagementOption::active()->ordered()->get();
        $academicStatuses = AcademicStatus::active()->ordered()->get();
        $consentStatuses = ConsentStatus::active()->ordered()->get();

        // Realistic academic profiles
        $academics = [
            [
                'title' => 'prof',
                'given_name' => 'Sarah',
                'family_name' => 'Anderson',
                'gender' => 'female',
                'country' => 'US',
                'expertise_region' => 'US',
                'phone_number' => '+1-617-555-0123',
                'department' => 'Computer Science',
                'job_title' => 'Full Professor',
                'job_classification' => 'full_professor',
                'academic_rank' => 'full_professor',
                'years_in_academia' => 22,
                'regional_knowledge_main' => 'americas',
                'regional_knowledge_sub' => 'usa_east_coast_mid_states',
                'broad_subject_categories' => ['engineering_technology', 'natural_sciences'],
                'specific_subject_1' => 'computer_science',
                'specific_subject_2' => 'data_science',
                'specialized_in' => 'Machine Learning, Artificial Intelligence, Neural Networks, Computer Vision, Deep Learning',
                'influenced_decision' => 'Pioneering research in AI ethics and explainable AI systems. Published over 150 papers in top-tier conferences including NeurIPS, ICML, and CVPR.',
                'social_engagement' => 'agree',
                'status' => 'active',
                'consent_status' => 'consent_given',
                'preferred_language' => 'en',
                'emails' => ['s.anderson@mit.edu', 'sarah.anderson@ieee.org'],
                'university' => 'MIT', // Will be matched
            ],
            [
                'title' => 'dr',
                'given_name' => 'Hiroshi',
                'family_name' => 'Tanaka',
                'gender' => 'male',
                'country' => 'JP',
                'expertise_region' => 'JP',
                'phone_number' => '+81-3-5555-0198',
                'department' => 'Engineering',
                'job_title' => 'Associate Professor',
                'job_classification' => 'associate_professor',
                'academic_rank' => 'associate_professor',
                'years_in_academia' => 15,
                'regional_knowledge_main' => 'asia_australia_new_zealand',
                'regional_knowledge_sub' => 'asia',
                'broad_subject_categories' => ['engineering_technology'],
                'specific_subject_1' => 'mechanical_engineering',
                'specific_subject_2' => 'materials_science',
                'specialized_in' => 'Advanced Materials, Nanotechnology, Robotics Engineering, Mechatronics',
                'influenced_decision' => 'Leading research in sustainable materials and green manufacturing. Holder of 12 patents in advanced composites.',
                'social_engagement' => 'strongly_agree',
                'status' => 'active',
                'consent_status' => 'consent_given',
                'preferred_language' => 'ja',
                'emails' => ['h.tanaka@u-tokyo.ac.jp', 'tanaka.h@jsme.or.jp', 'hiroshi.tanaka@gmail.com'],
                'university' => 'University of Tokyo',
            ],
            [
                'title' => 'prof',
                'given_name' => 'Maria',
                'family_name' => 'García',
                'gender' => 'female',
                'country' => 'ES',
                'expertise_region' => 'ES',
                'phone_number' => '+34-91-555-2847',
                'department' => 'Medicine',
                'job_title' => 'Full Professor',
                'job_classification' => 'full_professor',
                'academic_rank' => 'full_professor',
                'years_in_academia' => 28,
                'regional_knowledge_main' => 'europe_middle_east_africa',
                'regional_knowledge_sub' => 'eu_excluding_uk_ireland',
                'broad_subject_categories' => ['life_sciences_medicine'],
                'specific_subject_1' => 'medicine',
                'specific_subject_2' => 'biological_sciences',
                'specialized_in' => 'Oncology, Molecular Biology, Cancer Research, Immunotherapy, Precision Medicine',
                'influenced_decision' => 'World-renowned expert in breast cancer research. Led multiple international clinical trials. Editor-in-Chief of European Journal of Cancer Research.',
                'social_engagement' => 'agree',
                'status' => 'active',
                'consent_status' => 'consent_given',
                'preferred_language' => 'es',
                'emails' => ['m.garcia@uam.es', 'maria.garcia@seom.org'],
                'university' => 'Universidad Autónoma de Madrid',
            ],
            [
                'title' => 'dr',
                'given_name' => 'James',
                'family_name' => 'Wilson',
                'gender' => 'male',
                'country' => 'GB',
                'expertise_region' => 'GB',
                'phone_number' => '+44-20-7555-9432',
                'department' => 'Economics',
                'job_title' => 'Senior Lecturer',
                'job_classification' => 'senior_lecturer',
                'academic_rank' => 'senior_lecturer',
                'years_in_academia' => 12,
                'regional_knowledge_main' => 'europe_middle_east_africa',
                'regional_knowledge_sub' => 'uk_ireland',
                'broad_subject_categories' => ['social_sciences_management'],
                'specific_subject_1' => 'economics_econometrics',
                'specific_subject_2' => 'business_management_studies',
                'specialized_in' => 'Behavioral Economics, Game Theory, Financial Markets, Development Economics',
                'influenced_decision' => 'Research focus on sustainable development and inequality. Advisor to UK Treasury on economic policy. Regular contributor to The Economist.',
                'social_engagement' => 'neutral',
                'status' => 'active',
                'consent_status' => 'consent_given',
                'preferred_language' => 'en',
                'emails' => ['j.wilson@lse.ac.uk', 'james.wilson@economica.org'],
                'university' => 'London School of Economics',
            ],
            [
                'title' => 'prof',
                'given_name' => 'Priya',
                'family_name' => 'Sharma',
                'gender' => 'female',
                'country' => 'IN',
                'expertise_region' => 'IN',
                'phone_number' => '+91-11-5555-7621',
                'department' => 'Physics',
                'job_title' => 'Professor',
                'job_classification' => 'full_professor',
                'academic_rank' => 'full_professor',
                'years_in_academia' => 19,
                'regional_knowledge_main' => 'asia_australia_new_zealand',
                'regional_knowledge_sub' => 'asia',
                'broad_subject_categories' => ['natural_sciences'],
                'specific_subject_1' => 'physics',
                'specific_subject_2' => 'mathematics',
                'specialized_in' => 'Quantum Physics, Condensed Matter Physics, Theoretical Physics, Quantum Computing',
                'influenced_decision' => 'Breakthrough discoveries in quantum entanglement. Recipient of the Bhatnagar Prize. Collaborating with CERN on particle physics research.',
                'social_engagement' => 'strongly_agree',
                'status' => 'active',
                'consent_status' => 'consent_given',
                'preferred_language' => 'en',
                'emails' => ['priya.sharma@iitd.ac.in', 'p.sharma@aps.org'],
                'university' => 'IIT Delhi',
            ],
            [
                'title' => 'dr',
                'given_name' => 'Mohammed',
                'family_name' => 'Al-Rashid',
                'gender' => 'male',
                'country' => 'SA',
                'expertise_region' => 'SA',
                'phone_number' => '+966-11-555-4893',
                'department' => 'Civil Engineering',
                'job_title' => 'Associate Professor',
                'job_classification' => 'associate_professor',
                'academic_rank' => 'associate_professor',
                'years_in_academia' => 11,
                'regional_knowledge_main' => 'europe_middle_east_africa',
                'regional_knowledge_sub' => 'middle_east',
                'broad_subject_categories' => ['engineering_technology'],
                'specific_subject_1' => 'civil_engineering',
                'specific_subject_2' => 'environmental_sciences',
                'specialized_in' => 'Structural Engineering, Sustainable Infrastructure, Earthquake Engineering, Smart Cities',
                'influenced_decision' => 'Expertise in desert construction and sustainable urban planning. Leading consultant for Saudi Vision 2030 infrastructure projects.',
                'social_engagement' => 'agree',
                'status' => 'active',
                'consent_status' => 'consent_given',
                'preferred_language' => 'ar',
                'emails' => ['m.alrashid@ksu.edu.sa', 'mohammed.rashid@asce.org'],
                'university' => 'King Saud University',
            ],
            [
                'title' => 'prof',
                'given_name' => 'Amélie',
                'family_name' => 'Dubois',
                'gender' => 'female',
                'country' => 'FR',
                'expertise_region' => 'FR',
                'phone_number' => '+33-1-5555-3421',
                'department' => 'Literature',
                'job_title' => 'Professeur',
                'job_classification' => 'full_professor',
                'academic_rank' => 'full_professor',
                'years_in_academia' => 24,
                'regional_knowledge_main' => 'europe_middle_east_africa',
                'regional_knowledge_sub' => 'uk_ireland',
                'broad_subject_categories' => ['arts_humanities'],
                'specific_subject_1' => 'literature',
                'specific_subject_2' => 'languages',
                'specialized_in' => '19th Century French Literature, Comparative Literature, Literary Theory, Postcolonial Studies',
                'influenced_decision' => 'Award-winning scholar of Proust and Baudelaire. Published 8 books with Oxford University Press. Frequent speaker at international literary conferences.',
                'social_engagement' => 'agree',
                'status' => 'active',
                'consent_status' => 'consent_given',
                'preferred_language' => 'fr',
                'emails' => ['amelie.dubois@sorbonne-universite.fr', 'a.dubois@mla.org'],
                'university' => 'Sorbonne University',
            ],
            [
                'title' => 'dr',
                'given_name' => 'Chen',
                'family_name' => 'Wei',
                'gender' => 'male',
                'country' => 'CN',
                'expertise_region' => 'CN',
                'phone_number' => '+86-10-5555-8932',
                'department' => 'Chemistry',
                'job_title' => 'Associate Professor',
                'job_classification' => 'associate_professor',
                'academic_rank' => 'associate_professor',
                'years_in_academia' => 13,
                'regional_knowledge_main' => 'asia_australia_new_zealand',
                'regional_knowledge_sub' => 'asia',
                'broad_subject_categories' => ['natural_sciences', 'engineering_technology'],
                'specific_subject_1' => 'chemistry',
                'specific_subject_2' => 'chemical_engineering',
                'specialized_in' => 'Organic Chemistry, Catalysis, Green Chemistry, Pharmaceutical Chemistry',
                'influenced_decision' => 'Developed novel catalysts for sustainable chemical synthesis. Over 80 publications in high-impact journals including Nature Chemistry and JACS.',
                'social_engagement' => 'neutral',
                'status' => 'active',
                'consent_status' => 'consent_given',
                'preferred_language' => 'zh',
                'emails' => ['chenwei@tsinghua.edu.cn', 'c.wei@acs.org'],
                'university' => 'Tsinghua University',
            ],
            [
                'title' => 'prof',
                'given_name' => 'Emma',
                'family_name' => 'Thompson',
                'gender' => 'female',
                'country' => 'AU',
                'expertise_region' => 'AU',
                'phone_number' => '+61-2-5555-7421',
                'department' => 'Environmental Science',
                'job_title' => 'Professor',
                'job_classification' => 'full_professor',
                'academic_rank' => 'full_professor',
                'years_in_academia' => 17,
                'regional_knowledge_main' => 'asia_australia_new_zealand',
                'regional_knowledge_sub' => null,
                'broad_subject_categories' => ['natural_sciences', 'life_sciences_medicine'],
                'specific_subject_1' => 'environmental_sciences',
                'specific_subject_2' => 'earth_marine_sciences',
                'specialized_in' => 'Climate Science, Marine Biology, Coral Reef Ecology, Conservation Biology',
                'influenced_decision' => 'Leading expert on Great Barrier Reef conservation. IPCC contributing author. Advisor to Australian government on climate policy.',
                'social_engagement' => 'strongly_agree',
                'status' => 'active',
                'consent_status' => 'consent_given',
                'preferred_language' => 'en',
                'emails' => ['e.thompson@sydney.edu.au', 'emma.thompson@nature.org'],
                'university' => 'University of Sydney',
            ],
            [
                'title' => 'dr',
                'given_name' => 'Carlos',
                'family_name' => 'Mendoza',
                'gender' => 'male',
                'country' => 'BR',
                'expertise_region' => 'BR',
                'phone_number' => '+55-11-5555-6732',
                'department' => 'Sociology',
                'job_title' => 'Professor Adjunto',
                'job_classification' => 'assistant_professor',
                'academic_rank' => 'assistant_professor',
                'years_in_academia' => 8,
                'regional_knowledge_main' => 'americas',
                'regional_knowledge_sub' => 'latin_central_america',
                'broad_subject_categories' => ['social_sciences_management'],
                'specific_subject_1' => 'sociology',
                'specific_subject_2' => 'politics',
                'specialized_in' => 'Urban Sociology, Social Inequality, Migration Studies, Latin American Studies',
                'influenced_decision' => 'Research on urban poverty and social mobility in São Paulo. Published influential work on Brazilian favela communities.',
                'social_engagement' => 'agree',
                'status' => 'active',
                'consent_status' => 'consent_given',
                'preferred_language' => 'pt',
                'emails' => ['c.mendoza@usp.br', 'carlos.mendoza@anpocs.org'],
                'university' => 'University of São Paulo',
            ],
        ];

        foreach ($academics as $academicData) {
            // Find the university by name
            $university = $universities->firstWhere(function($u) use ($academicData) {
                return str_contains($u->name, $academicData['university']);
            });

            if (!$university) {
                $university = $universities->random();
            }

            // Extract emails and remove from main data
            $emails = $academicData['emails'];
            unset($academicData['emails']);
            unset($academicData['university']);

            // Create the academic
            $academic = Academic::create([
                'university_id' => $university->id,
                'title' => $academicData['title'],
                'given_name' => $academicData['given_name'],
                'family_name' => $academicData['family_name'],
                'gender' => $academicData['gender'],
                'country' => $academicData['country'],
                'expertise_region' => $academicData['expertise_region'],
                'phone_number' => $academicData['phone_number'],
                'department' => $academicData['department'],
                'job_title' => $academicData['job_title'],
                'job_classification' => $academicData['job_classification'],
                'academic_rank' => $academicData['academic_rank'],
                'years_in_academia' => $academicData['years_in_academia'],
                'regional_knowledge_main' => $academicData['regional_knowledge_main'],
                'regional_knowledge_sub' => $academicData['regional_knowledge_sub'],
                'broad_subject_categories' => $academicData['broad_subject_categories'],
                'specific_subject_1' => $academicData['specific_subject_1'],
                'specific_subject_2' => $academicData['specific_subject_2'],
                'specialized_in' => $academicData['specialized_in'],
                'influenced_decision' => $academicData['influenced_decision'],
                'social_engagement' => $academicData['social_engagement'],
                'status' => $academicData['status'],
                'consent_status' => $academicData['consent_status'],
                'preferred_language' => $academicData['preferred_language'],
            ]);

            // Create email addresses
            foreach ($emails as $index => $email) {
                AcademicEmail::create([
                    'academic_id' => $academic->id,
                    'email' => $email,
                    'status' => 'active',
                    'verified_at' => now(),
                ]);
            }

            $this->command->info("✓ Created academic: Prof. {$academic->given_name} {$academic->family_name} at {$university->name}");
        }

        $this->command->info("\n🎓 Successfully created " . count($academics) . " realistic academic profiles!");
    }
}
