<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
           
            [
                'key' => 'banner_section',
                'title_en' => 'Banner Section',
                'title_ar' => 'القسم البانر',
                'second_title_en' => 'Banner Section',
                'second_title_ar' => 'القسم البانر',
                'short_desc_en' => 'Banner Section',
                'short_desc_ar' => 'القسم البانر',
                'status' => 1,
            ],
            [
                'key' => 'projects_section',
                'title_en' => 'Property Location',
                'title_ar' => 'موقع العقارات',
                'second_title_en' => 'Explore Cities',
                'second_title_ar' => 'استكشف المدن',
                'short_desc_en' => 'Explore the cities we serve',
                'short_desc_ar' => 'استكشف المدن التي نقدم لها خدماتنا',
                'status' => 1,
            ],
            [
                'key' => 'services_section',
                'title_en' => 'Services ',
                'title_ar' => ' الخدمات',
                'second_title_en' => 'Property',
                'second_title_ar' => 'القسم الخدمات',
                'short_desc_en' => 'Services Section',
                'short_desc_ar' => 'القسم الخدمات',
                'status' => 1
            ],
            [
                'key' => 'testimonials_section',
                'title_en' => 'Customers',
                'title_ar' => 'العملاء',
                'second_title_en' => 'Testimonials',
                'second_title_ar' => 'العملاء',
                'short_desc_en' =>'The experiences and opinions of some of our dear customers',
                'short_desc_ar' =>'تجارب وآراء بعض العملاء الكرام',
                'status' => 1,
            ],
            [
                'key' => 'blogs_section',
                'title_en' => 'Latest',
                'title_ar' => 'الأخبار الأخيرة',
                'second_title_en' => 'News',
                'second_title_ar' => 'الأخبار',
                'short_desc_en' =>'The latest news and updates',
                'short_desc_ar' =>'أحدث الأخبار والتحديثات',
            ],
           
            [
                'key' => 'banner',
                'title_en' => 'Banner',
                'title_ar' => 'البانر',
                'second_title_en' => 'About Us',
                'second_title_ar' => 'عنا',
                'status' => 1,
            ],
        ];

        foreach ($data as $item) {
            Section::create($item);
        }
    }
}
