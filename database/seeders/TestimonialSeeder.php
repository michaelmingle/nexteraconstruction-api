<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'client_name' => 'Sarah Whitfield',
                'role' => 'Homeowner, Lakeside Residence',
                'quote' => 'Next Era turned our vision into a home that exceeded every expectation. Their team communicated clearly at every milestone and the craftsmanship speaks for itself.',
                'rating' => 5,
            ],
            [
                'client_name' => 'Marcus Devereux',
                'role' => 'COO, Summit Holdings',
                'quote' => 'We needed our headquarters delivered on a tight deadline without compromising quality. Next Era hit every milestone and the finished space has transformed how our team works.',
                'rating' => 5,
            ],
            [
                'client_name' => 'Elena Castillo',
                'role' => 'Developer, Harborview Retail Plaza',
                'quote' => 'Their project management is the best we have worked with. Budgets were transparent, subcontractors were coordinated flawlessly, and there were zero surprises.',
                'rating' => 5,
            ],
            [
                'client_name' => 'James Okafor',
                'role' => 'Owner, Riverbend Boutique Hotel',
                'quote' => 'Restoring a century-old warehouse is not a simple job. Next Era\'s design-build team respected the building\'s history while bringing it fully up to modern standards.',
                'rating' => 4,
            ],
            [
                'client_name' => 'Priya Nair',
                'role' => 'Executive Director, Greenfield Community Trust',
                'quote' => 'Sustainability was non-negotiable for our project and Next Era delivered a net-zero building that our entire community is proud of.',
                'rating' => 5,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}
