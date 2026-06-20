<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Lakeside Modern Residence',
                'category' => 'Residential',
                'description' => 'A 4,200 sq ft custom lake house featuring floor-to-ceiling glazing, exposed timber framing, and a cantilevered deck overlooking the water.',
                'location' => 'Lake Geneva, WI',
                'completed_at' => '2025-09-12',
                'photo' => '1600585154340-be6161a56a0c',
            ],
            [
                'title' => 'Summit Corporate Headquarters',
                'category' => 'Commercial',
                'description' => 'Full build-out of a five-story corporate office including open-plan workspaces, executive suites, and a rooftop terrace.',
                'location' => 'Denver, CO',
                'completed_at' => '2025-04-30',
                'photo' => '1487958449943-2429e8be8625',
            ],
            [
                'title' => 'Harborview Retail Plaza',
                'category' => 'Commercial',
                'description' => 'Ground-up construction of a 12-unit retail plaza with shared parking, landscaped walkways, and energy-efficient lighting throughout.',
                'location' => 'Charleston, SC',
                'completed_at' => '2024-11-18',
                'photo' => '1448630360428-65456885c650',
            ],
            [
                'title' => 'Maple Street Family Addition',
                'category' => 'Renovation',
                'description' => 'A 900 sq ft second-story addition adding three bedrooms and a family room, matched seamlessly to the home\'s original craftsman details.',
                'location' => 'Portland, OR',
                'completed_at' => '2025-02-07',
                'photo' => '1503594384566-461fe158e797',
            ],
            [
                'title' => 'Riverbend Boutique Hotel',
                'category' => 'Hospitality',
                'description' => 'Adaptive reuse of a historic warehouse into a 36-room boutique hotel, preserving the original brick and steel structure.',
                'location' => 'Austin, TX',
                'completed_at' => '2025-07-22',
                'photo' => '1565182999561-18d7dc61c393',
            ],
            [
                'title' => 'Greenfield Net-Zero Community Center',
                'category' => 'Sustainable',
                'description' => 'A LEED Platinum community center powered by rooftop solar and geothermal heating, built using locally sourced, low-carbon materials.',
                'location' => 'Burlington, VT',
                'completed_at' => '2025-12-03',
                'photo' => '1600607687939-ce8a6c25118c',
            ],
            [
                'title' => 'Foundry District Loft Conversion',
                'category' => 'Renovation',
                'description' => 'Conversion of a decommissioned industrial foundry into 18 open-concept residential lofts with preserved original ironwork.',
                'location' => 'Pittsburgh, PA',
                'completed_at' => '2024-08-15',
                'photo' => '1590725140246-20acdee442be',
            ],
            [
                'title' => 'Crestview Custom Estate',
                'category' => 'Residential',
                'description' => 'A 6,800 sq ft hillside estate with a home theater, infinity pool, and integrated smart-home automation throughout.',
                'location' => 'Scottsdale, AZ',
                'completed_at' => '2026-01-09',
                'photo' => '1613977257363-707ba9348227',
            ],
        ];

        foreach ($projects as $project) {
            Project::create([
                'title' => $project['title'],
                'category' => $project['category'],
                'description' => $project['description'],
                'location' => $project['location'],
                'completed_at' => $project['completed_at'],
                'image_path' => "https://images.unsplash.com/photo-{$project['photo']}?auto=format&fit=crop&w=900&q=80",
            ]);
        }
    }
}
