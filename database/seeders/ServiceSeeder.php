<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'title' => 'Residential Construction',
                'icon' => 'home',
                'description' => 'Custom homes built to last, from foundation to finish. We manage every detail so your dream home becomes a reality on time and on budget.',
                'photo' => '1605276374104-dee2a0ed3cd6',
            ],
            [
                'title' => 'Commercial Build-Outs',
                'icon' => 'building-2',
                'description' => 'Office, retail, and hospitality spaces designed for performance. We deliver commercial projects that keep your business running and your timeline intact.',
                'photo' => '1497366811353-6870744d04b2',
            ],
            [
                'title' => 'Renovations & Additions',
                'icon' => 'hammer',
                'description' => 'Transform an existing space without the guesswork. Our renovation teams specialize in additions, remodels, and structural upgrades.',
                'photo' => '1581141849291-1125c7b692b5',
            ],
            [
                'title' => 'Project Management',
                'icon' => 'clipboard-check',
                'description' => 'A single point of accountability from permitting to punch list. Our project managers coordinate trades, budgets, and schedules so nothing falls through the cracks.',
                'photo' => '1521791136064-7986c2920216',
            ],
            [
                'title' => 'Design-Build Services',
                'icon' => 'pencil-ruler',
                'description' => 'Architecture and construction under one roof. Our design-build model shortens timelines and keeps design intent intact through every phase of construction.',
                'photo' => '1542621334-a254cf47733d',
            ],
            [
                'title' => 'Sustainable Building',
                'icon' => 'leaf',
                'description' => 'Energy-efficient materials and methods that lower long-term costs. We build with sustainability in mind, from sourcing to systems design.',
                'photo' => '1509391366360-2e959784a276',
            ],
        ];

        foreach ($services as $index => $service) {
            Service::create([
                'title' => $service['title'],
                'slug' => str($service['title'])->slug(),
                'description' => $service['description'],
                'icon' => $service['icon'],
                'image_path' => "https://images.unsplash.com/photo-{$service['photo']}?auto=format&fit=crop&w=800&q=80",
                'sort_order' => $index,
            ]);
        }
    }
}
