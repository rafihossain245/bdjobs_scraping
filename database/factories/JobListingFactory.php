<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\JobListing>
 */
class JobListingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            'PHP Laravel Developer',
            'PHP Developer',
            'Software Engineer',
            'PHP Programmer',
            'Senior Programmer',
        ];

        return [
            'job_title' => fake()->randomElement([
                'Senior PHP Developer',
                'Laravel Developer',
                'Full Stack PHP Developer',
                'Backend Software Engineer',
                'PHP Programmer',
            ]),
            'job_description' => fake()->paragraphs(3, true),
            'company_name' => fake()->company(),
            'location' => fake()->randomElement(['Dhaka', 'Chittagong', 'Sylhet', 'Rajshahi', 'Khulna']),
            'salary' => fake()->randomElement(['Negotiable', 'Tk. 30,000 - 50,000', 'Tk. 50,000 - 80,000', 'Tk. 80,000+']),
            'employment_type' => fake()->randomElement(['Full-time', 'Part-time', 'Contract', 'Remote']),
            'deadline' => fake()->dateTimeBetween('now', '+30 days'),
            'requirements' => fake()->paragraphs(2, true),
            'responsibilities' => fake()->paragraphs(2, true),
            'experience' => fake()->randomElement(['1-2 years', '2-3 years', '3-5 years', '5+ years']),
            'education' => fake()->randomElement(['Bachelor\'s Degree', 'Master\'s Degree', 'Diploma']),
            'job_url' => fake()->unique()->url(),
            'job_category' => fake()->randomElement($categories),
            'status' => fake()->randomElement(['active', 'active', 'active', 'inactive', 'expired']),
            'posted_date' => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }
}
