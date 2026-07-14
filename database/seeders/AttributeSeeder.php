<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Attribute;
use Illuminate\Support\Str;

class AttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mappings = [
            'solar-panels' => [
                ['name' => 'Brand', 'type' => 'text', 'unit' => null, 'help_text' => 'Manufacturer brand (e.g., Jinko, Canadian Solar).'],
                ['name' => 'Model', 'type' => 'text', 'unit' => null, 'help_text' => 'Specific model number.'],
                ['name' => 'Wattage', 'type' => 'number', 'unit' => 'W', 'help_text' => 'Maximum output power of the solar panel.'],
                ['name' => 'Cell Type', 'type' => 'select', 'unit' => null, 'options' => ['Monocrystalline', 'Polycrystalline', 'Thin-Film'], 'help_text' => 'Type of solar cells used.'],
                ['name' => 'Module Efficiency', 'type' => 'number', 'unit' => '%', 'help_text' => 'Efficiency percentage of the module.'],
                ['name' => 'Open Circuit Voltage', 'type' => 'number', 'unit' => 'Voc', 'help_text' => 'Maximum voltage when no load is connected.'],
                ['name' => 'Maximum Power Voltage', 'type' => 'number', 'unit' => 'Vmp', 'help_text' => 'Voltage at maximum power point.'],
            ],
            'batteries' => [
                ['name' => 'Brand', 'type' => 'text', 'unit' => null, 'help_text' => 'Manufacturer brand (e.g., Felicity, FelicitySolar).'],
                ['name' => 'Model', 'type' => 'text', 'unit' => null, 'help_text' => 'Specific model number.'],
                ['name' => 'Capacity', 'type' => 'number', 'unit' => 'Ah', 'help_text' => 'Energy storage capacity in Ampere-hours.'],
                ['name' => 'Voltage', 'type' => 'number', 'unit' => 'V', 'help_text' => 'Nominal battery voltage (e.g., 12, 24, 48).'],
                ['name' => 'Chemistry', 'type' => 'select', 'unit' => null, 'options' => ['Lithium-ion (LiFePO4)', 'Lead Acid (Tubular)', 'Lead Acid (AGM/Gel)'], 'help_text' => 'Battery chemistry type.'],
                ['name' => 'Cycle Life', 'type' => 'number', 'unit' => 'cycles', 'help_text' => 'Expected number of charge/discharge cycles.'],
            ],
            'inverters' => [
                ['name' => 'Brand', 'type' => 'text', 'unit' => null, 'help_text' => 'Manufacturer brand (e.g., Deye, Growatt).'],
                ['name' => 'Model', 'type' => 'text', 'unit' => null, 'help_text' => 'Specific model number.'],
                ['name' => 'Rated Output Power', 'type' => 'number', 'unit' => 'W', 'help_text' => 'Continuous rated output power, not peak.'],
                ['name' => 'Input Voltage', 'type' => 'number', 'unit' => 'V', 'help_text' => 'DC input voltage from the battery bank.'],
                ['name' => 'Output Voltage', 'type' => 'number', 'unit' => 'V', 'help_text' => 'AC output voltage.'],
                ['name' => 'Phase', 'type' => 'select', 'unit' => null, 'options' => ['Single Phase', 'Three Phase'], 'help_text' => 'Electrical phase type.'],
                ['name' => 'MPPT', 'type' => 'boolean', 'unit' => null, 'help_text' => 'Does this inverter include a built-in MPPT controller?'],
                ['name' => 'Wave Type', 'type' => 'select', 'unit' => null, 'options' => ['Pure Sine Wave', 'Modified Sine Wave'], 'help_text' => 'Type of AC waveform generated.'],
            ],
            'charge-controllers' => [
                ['name' => 'Brand', 'type' => 'text', 'unit' => null, 'help_text' => 'Manufacturer brand.'],
                ['name' => 'Current Rating', 'type' => 'number', 'unit' => 'A', 'help_text' => 'Maximum charging current in Amperes.'],
                ['name' => 'Voltage', 'type' => 'text', 'unit' => 'V', 'help_text' => 'Supported battery voltages (e.g., 12/24/48 Auto).'],
                ['name' => 'Controller Type', 'type' => 'select', 'unit' => null, 'options' => ['MPPT', 'PWM'], 'help_text' => 'Technology type of the controller.'],
            ],
            'installation' => [
                ['name' => 'Installation Type', 'type' => 'select', 'unit' => null, 'options' => ['Residential', 'Commercial', 'Industrial'], 'help_text' => 'Target sector for the installation.'],
                ['name' => 'System Size', 'type' => 'text', 'unit' => null, 'help_text' => 'Typical system size range (e.g., 5kVA - 10kVA).'],
                ['name' => 'Roof Type', 'type' => 'select', 'unit' => null, 'options' => ['Aluminium', 'Long-span', 'Concrete', 'Ground Mount'], 'help_text' => 'The type of roof structure supported.'],
                ['name' => 'Warranty Period', 'type' => 'text', 'unit' => null, 'help_text' => 'Duration of the workmanship warranty.'],
            ],
        ];

        foreach ($mappings as $categorySlug => $attributesData) {
            $category = Category::where('slug', $categorySlug)->first();
            
            if (!$category) {
                // If category doesn't exist, we skip rather than crash
                continue;
            }

            $sortOrder = 10;
            foreach ($attributesData as $data) {
                $slug = Str::slug($categorySlug . '-' . $data['name']);

                // Ensure options are strictly JSON encoded if they exist
                $options = isset($data['options']) ? $data['options'] : null;

                $attribute = Attribute::firstOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => $data['name'],
                        'type' => $data['type'],
                        'unit' => $data['unit'] ?? null,
                        'help_text' => $data['help_text'] ?? null,
                        'options' => $options,
                        'is_filterable' => true, // Make seeded attributes filterable by default
                        'is_active' => true,
                    ]
                );

                // Pivot association with sort_order
                $category->attributes()->syncWithoutDetaching([
                    $attribute->id => ['sort_order' => $sortOrder]
                ]);

                $sortOrder += 10;
            }
        }
    }
}
