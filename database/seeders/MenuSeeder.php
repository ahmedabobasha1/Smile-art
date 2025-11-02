<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'name_en' => 'Home',
                'name_ar' => 'الرئيسية',
                'segment' => '/',
                'parent_id' => null,
                'order' => 1,
                'status' => true,
            ],
            [
                'name_en' => 'About Us',
                'name_ar' => 'من نحن',
                'segment' => '/about-us',
                'parent_id' => null,
                'order' => 2,
                'status' => true,
            ],
            [
                'name_en' => 'Projects',
                'name_ar' => 'المشاريع',
                'segment' => '/projects',
                'parent_id' => null,
                'order' => 3,
                'status' => true,
            ],
            // [
            //     'name_en' => 'services',
            //     'name_ar' => 'الخدمات',
            //     'segment' => '/services',
            //     'parent_id' => null,
            //     'order' => 4,
            //     'status' => true,
            // ],
            // [
            //     'name_en' => 'Blogs',
            //     'name_ar' => 'المدونة',
            //     'segment' => '/blogs',
            //     'parent_id' => null,
            //     'order' => 5,
            //     'status' => true,
            // ],
            [
                'name_en' => 'gallery',
                'name_ar' => 'المعرض',
                'segment' => '/gallery',
                'parent_id' => null,
                'order' => 4,
                'status' => true,
            ],
            
            
            [
                'name_en' => 'Contact Us',
                'name_ar' => 'تواصل معنا',
                'segment' => '/contact-us',
                'parent_id' => null,
                'order' => 5,
                'status' => true,
            ],
           
            
        ];

        foreach ($data as $item) {
            Menu::updateOrCreate(
                ['segment' => $item['segment']],
                $item
            );
        }

        
    }
}