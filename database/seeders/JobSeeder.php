<?php

namespace Database\Seeders;

use App\Models\JobTask;
use App\Models\User;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $client = User::where('role', 'client')->first();

        if (!$client) {
            $this->command->warn('No client user found. Please run UserSeeder first.');
            return;
        }

        $jobs = [
            [
                'title' => 'Full Stack Laravel Developer Needed',
                'category' => 'Web Development',
                'description' => 'We are looking for an experienced Laravel developer to build a custom CRM system. The project requires expertise in Laravel, Vue.js, and MySQL. You will be responsible for both backend API development and frontend integration. The ideal candidate should have at least 3 years of experience with Laravel and be familiar with modern development practices.',
                'required_skills' => ['Laravel', 'Vue.js', 'MySQL', 'REST API'],
                'budget_type' => 'fixed',
                'budget_min' => 3000,
                'budget_max' => 5000,
                'timeline' => '2 months',
                'state' => JobTask::STATE_OPEN,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Mobile App UI/UX Designer',
                'category' => 'Design',
                'description' => 'Looking for a talented UI/UX designer to create a modern and intuitive design for our mobile fitness app. You should have experience with Figma and be able to provide high-fidelity mockups and prototypes. The design should be clean, professional, and follow current mobile design trends.',
                'required_skills' => ['Figma', 'UI/UX Design', 'Mobile Development'],
                'budget_type' => 'hourly',
                'budget_min' => 40,
                'budget_max' => 60,
                'timeline' => '3 weeks',
                'state' => JobTask::STATE_OPEN,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Content Writer for Tech Blog',
                'category' => 'Writing',
                'description' => 'We need a skilled content writer to create engaging articles for our technology blog. Topics include web development, AI, cloud computing, and cybersecurity. Each article should be 1500-2000 words, well-researched, and SEO-optimized. Experience writing technical content is required.',
                'required_skills' => ['Content Writing', 'SEO', 'Technical Writing'],
                'budget_type' => 'fixed',
                'budget_min' => 100,
                'budget_max' => 150,
                'timeline' => '1 week per article',
                'state' => JobTask::STATE_OPEN,
                'published_at' => now()->subDay(),
            ],
            [
                'title' => 'React Native Mobile App Development',
                'category' => 'Mobile Development',
                'description' => 'Seeking an experienced React Native developer to build a cross-platform mobile application for iOS and Android. The app will include user authentication, real-time chat, push notifications, and payment integration. Must have experience with Firebase and third-party API integrations.',
                'required_skills' => ['React Native', 'Firebase', 'Mobile Development', 'API Development'],
                'budget_type' => 'fixed',
                'budget_min' => 5000,
                'budget_max' => 8000,
                'timeline' => '3 months',
                'state' => JobTask::STATE_OPEN,
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Python Data Analysis Project',
                'category' => 'Data Science',
                'description' => 'Need a data scientist to analyze customer behavior data and create predictive models. You will work with large datasets, perform statistical analysis, and create visualizations. Experience with Python, Pandas, and machine learning libraries is essential.',
                'required_skills' => ['Python', 'Data Science', 'Machine Learning', 'Pandas'],
                'budget_type' => 'hourly',
                'budget_min' => 50,
                'budget_max' => 80,
                'timeline' => '1 month',
                'state' => JobTask::STATE_OPEN,
                'published_at' => now()->subDays(4),
            ],
            [
                'title' => 'WordPress E-commerce Site Setup',
                'category' => 'Web Development',
                'description' => 'Looking for a WordPress expert to set up a complete e-commerce website using WooCommerce. The site should include product catalog, shopping cart, payment gateway integration, and shipping options. Must be mobile-responsive and SEO-friendly.',
                'required_skills' => ['WordPress', 'WooCommerce', 'PHP', 'CSS'],
                'budget_type' => 'fixed',
                'budget_min' => 1500,
                'budget_max' => 2500,
                'timeline' => '4 weeks',
                'state' => JobTask::STATE_OPEN,
                'published_at' => now()->subDays(6),
            ],
            [
                'title' => 'Logo Design for Startup',
                'category' => 'Design',
                'description' => 'We are a new tech startup looking for a creative logo designer. We need a modern, minimalist logo that represents innovation and technology. Deliverables should include multiple concepts, revisions, and final files in various formats (AI, PNG, SVG).',
                'required_skills' => ['Logo Design', 'Adobe Illustrator', 'Branding'],
                'budget_type' => 'fixed',
                'budget_min' => 300,
                'budget_max' => 500,
                'timeline' => '1 week',
                'state' => JobTask::STATE_OPEN,
                'published_at' => now()->subWeek(),
            ],
            [
                'title' => 'Social Media Marketing Campaign',
                'category' => 'Marketing',
                'description' => 'Need a social media marketing expert to create and manage campaigns across Facebook, Instagram, and LinkedIn. You will be responsible for content creation, posting schedule, engagement, and analytics reporting. Experience with paid advertising is a plus.',
                'required_skills' => ['Social Media Marketing', 'Content Creation', 'Digital Marketing'],
                'budget_type' => 'hourly',
                'budget_min' => 25,
                'budget_max' => 40,
                'timeline' => '2 months',
                'state' => JobTask::STATE_OPEN,
                'published_at' => now()->subDays(8),
            ],
            // Draft jobs
            [
                'title' => 'E-learning Platform Development',
                'category' => 'Web Development',
                'description' => 'Building a comprehensive e-learning platform with video courses, quizzes, certificates, and payment processing. Need an experienced full-stack developer.',
                'required_skills' => ['Laravel', 'Vue.js', 'Video Streaming'],
                'budget_type' => 'fixed',
                'budget_min' => 10000,
                'budget_max' => 15000,
                'timeline' => '4 months',
                'state' => JobTask::STATE_DRAFT,
            ],
            [
                'title' => 'API Integration Specialist',
                'category' => 'Web Development',
                'description' => 'Need help integrating multiple third-party APIs including payment gateways, shipping providers, and CRM systems.',
                'required_skills' => ['API Development', 'REST API', 'PHP'],
                'budget_type' => 'hourly',
                'budget_min' => 45,
                'budget_max' => 65,
                'timeline' => '2 weeks',
                'state' => JobTask::STATE_DRAFT,
            ],
        ];

        foreach ($jobs as $jobData) {
            JobTask::create(array_merge(['client_id' => $client->id], $jobData));
        }

        $this->command->info('Jobs seeded successfully!');
    }
}
