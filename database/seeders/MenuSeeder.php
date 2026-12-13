<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Modifier;
use App\Models\ModifierGroup;
use App\Models\Product;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Espresso Based', 'slug' => 'espresso-based', 'sort_order' => 1, 'is_active' => true],
            ['name' => 'Manual Brew', 'slug' => 'manual-brew', 'sort_order' => 2, 'is_active' => true],
            ['name' => 'Non-Coffee', 'slug' => 'non-coffee', 'sort_order' => 3, 'is_active' => true],
            ['name' => 'Pastry & Food', 'slug' => 'pastry-food', 'sort_order' => 4, 'is_active' => true],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $category = Category::firstOrCreate(['slug' => $cat['slug']], $cat);
            $categoryMap[$cat['slug']] = $category->id;
        }

        $products = [
            [
                'category_id' => $categoryMap['espresso-based'],
                'name' => 'Character Signature Latte',
                'description' => 'Espresso house blend dengan susu segar dan gula aren pilihan.',
                'base_price' => 28000,
                'is_available' => true,
            ],
            [
                'category_id' => $categoryMap['espresso-based'],
                'name' => 'Americano',
                'description' => 'Double shot espresso dengan air mineral.',
                'base_price' => 22000,
                'is_available' => true,
            ],
            [
                'category_id' => $categoryMap['manual-brew'],
                'name' => 'V60 Pour Over',
                'description' => 'Seduhan manual single origin pilihan barista.',
                'base_price' => 30000,
                'is_available' => true,
            ],
            [
                'category_id' => $categoryMap['non-coffee'],
                'name' => 'Matcha Latte',
                'description' => 'Pure ceremonial matcha dengan susu segar.',
                'base_price' => 29000,
                'is_available' => true,
            ],
            [
                'category_id' => $categoryMap['pastry-food'],
                'name' => 'Butter Croissant',
                'description' => 'Croissant renyah dengan mentega Prancis.',
                'base_price' => 24000,
                'is_available' => true,
            ],
        ];

        foreach ($products as $prod) {
            Product::firstOrCreate(
                ['name' => $prod['name'], 'category_id' => $prod['category_id']],
                $prod
            );
        }

        $modifierGroups = [
            [
                'name' => 'Temperature',
                'is_required' => true,
                'allow_multiple' => false,
                'modifiers' => [
                    ['name' => 'Hot', 'additional_price' => 0],
                    ['name' => 'Ice', 'additional_price' => 0],
                ],
            ],
            [
                'name' => 'Sugar Level',
                'is_required' => true,
                'allow_multiple' => false,
                'modifiers' => [
                    ['name' => 'Normal Sugar', 'additional_price' => 0],
                    ['name' => 'Less Sugar', 'additional_price' => 0],
                    ['name' => 'No Sugar', 'additional_price' => 0],
                ],
            ],
            [
                'name' => 'Milk Option',
                'is_required' => false,
                'allow_multiple' => false,
                'modifiers' => [
                    ['name' => 'Fresh Milk', 'additional_price' => 0],
                    ['name' => 'Oat Milk', 'additional_price' => 8000],
                ],
            ],
            [
                'name' => 'Add-ons',
                'is_required' => false,
                'allow_multiple' => true,
                'modifiers' => [
                    ['name' => 'Extra Shot', 'additional_price' => 6000],
                ],
            ],
        ];

        foreach ($modifierGroups as $groupData) {
            $group = ModifierGroup::firstOrCreate(
                ['name' => $groupData['name']],
                [
                    'is_required' => $groupData['is_required'],
                    'allow_multiple' => $groupData['allow_multiple'],
                ]
            );

            foreach ($groupData['modifiers'] as $mod) {
                Modifier::firstOrCreate(
                    ['modifier_group_id' => $group->id, 'name' => $mod['name']],
                    ['additional_price' => $mod['additional_price'], 'is_available' => true]
                );
            }
        }
    }
}
