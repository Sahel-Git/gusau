<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define the official SahelEnergy Product Taxonomy
        $products = [
            'Energy Generation' => [
                'Solar Panels',
            ],
            'Energy Storage' => [
                'Batteries',
                'Battery Cabinets',
            ],
            'Power Conversion' => [
                'Inverters',
                'Charge Controllers',
            ],
            'Mounting Systems' => [
                'Mounting Structures',
            ],
            'Electrical Components' => [
                'Cables',
                'Connectors',
                'Combiner Boxes',
                'Protection Devices',
            ],
            'Lighting' => [
                'Solar Street Lights',
                'Solar Flood Lights',
                'Solar Home Lighting Kits',
            ],
            'Water Solutions' => [
                'Solar Water Pumps',
            ],
            'Monitoring' => [
                'Monitoring Devices',
                'Smart Energy Meters',
            ],
            'Accessories' => [
                'Solar Accessories',
                'Spare Parts',
            ],
        ];

        // Define the official SahelEnergy Service Taxonomy
        // These are top-level service categories (no children specified in the prompt)
        $services = [
            'Installation',
            'Maintenance',
            'Repairs',
            'System Design',
            'Energy Audit',
            'Consultancy',
            'Cleaning',
            'Monitoring Service', // Appended 'Service' to prevent slug clash with Product 'Monitoring'
            'Inspection',
            'Training',
            'Commissioning',
            'Warranty Support',
        ];

        // Seed Products
        $sortOrder = 10;
        foreach ($products as $parentName => $children) {
            $parent = Category::firstOrCreate(
                ['slug' => Str::slug($parentName)],
                [
                    'name' => $parentName,
                    'type' => 'product',
                    'status' => 'active',
                    'sort_order' => $sortOrder,
                ]
            );

            $childSort = 10;
            foreach ($children as $childName) {
                Category::firstOrCreate(
                    ['slug' => Str::slug($childName)],
                    [
                        'name' => $childName,
                        'parent_id' => $parent->id,
                        'type' => 'product',
                        'status' => 'active',
                        'sort_order' => $childSort,
                    ]
                );
                $childSort += 10;
            }
            $sortOrder += 10;
        }

        // Seed Services
        $serviceSortOrder = 10;
        foreach ($services as $serviceName) {
            Category::firstOrCreate(
                ['slug' => Str::slug($serviceName)],
                [
                    'name' => $serviceName,
                    'type' => 'service',
                    'status' => 'active',
                    'sort_order' => $serviceSortOrder,
                ]
            );
            $serviceSortOrder += 10;
        }
    }
}
