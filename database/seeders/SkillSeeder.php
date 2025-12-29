<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            'PHP',
            'Laravel',
            'JavaScript',
            'React',
            'Vue.js',
            'Node.js',
            'Python',
            'Django',
            'Ruby on Rails',
            'Java',
            'Spring Boot',
            'C#',
            '.NET',
            'Go',
            'Rust',
            'Swift',
            'Kotlin',
            'HTML',
            'CSS',
            'Tailwind CSS',
            'Bootstrap',
            'SASS',
            'MySQL',
            'PostgreSQL',
            'MongoDB',
            'Redis',
            'Elasticsearch',
            'Docker',
            'Kubernetes',
            'AWS',
            'Azure',
            'Google Cloud',
            'Git',
            'CI/CD',
            'DevOps',
            'Linux',
            'Nginx',
            'UI/UX Design',
            'Figma',
            'Adobe XD',
            'Photoshop',
            'Illustrator',
            'Mobile Development',
            'iOS',
            'Android',
            'Flutter',
            'React Native',
            'Machine Learning',
            'Data Science',
            'TensorFlow',
            'PyTorch',
            'Blockchain',
            'Solidity',
            'Web3',
            'Smart Contracts',
            'Testing',
            'Jest',
            'PHPUnit',
            'Selenium',
            'Cypress',
            'API Development',
            'REST API',
            'GraphQL',
            'Microservices',
            'WordPress',
            'Shopify',
            'Magento',
            'WooCommerce',
            'SEO',
            'Digital Marketing',
            'Content Writing',
            'Copywriting',
        ];

        foreach ($skills as $skillName) {
            Skill::create([
                'name' => $skillName,
                'slug' => \Illuminate\Support\Str::slug($skillName),
            ]);
        }
    }
}
