<?php

namespace Database\Seeders;

use App\Models\SeoAssistant;
use Illuminate\Database\Seeder;

class SeoAssistantSeeder extends Seeder
{
    public function run(): void
    {
        SeoAssistant::updateOrCreate(
            ['id' => 1],
            [
                'home_meta_title_en' => 'Home - Your Company',
                'home_meta_desc_en' => 'Welcome to Your Company, your trusted partner for exceptional services and solutions.',
                'home_meta_title_ar' => 'الصفحة الرئيسية - شركتك',
                'home_meta_desc_ar' => 'مرحبًا بكم في شركتك، شريكك الموثوق للخدمات والحلول الاستثنائية.',
                'home_index' => true,

                'about_meta_title_en' => 'About Us - Your Company',
                'about_meta_desc_en' => 'Learn more about Your Company, our mission, vision, and the values that drive us.',
                'about_meta_title_ar' => 'معلومات عنا - شركتك',
                'about_meta_desc_ar' => 'تعرف على المزيد حول شركتك، مهمتنا، رؤيتنا، والقيم التي تحركنا.',
                'about_index' => true,

                'contact_meta_title_en' => 'Contact Us - Your Company',
                'contact_meta_desc_en' => 'Get in touch with Your Company for inquiries, support, or feedback.',
                'contact_meta_title_ar' => 'اتصل بنا - شركتك',
                'contact_meta_desc_ar' => 'تواصل مع شركتك للاستفسارات، الدعم، أو الملاحظات.',
                'contact_index' => true,

                'blogs_meta_title_en' => 'Blog - Your Company',
                'blogs_meta_desc_en' => 'Read the latest news, insights, and updates from Your Company.',
                'blogs_meta_title_ar' => 'مدونة - شركتك',
                'blogs_meta_desc_ar' => 'اقرأ أحدث الأخبار، الرؤى، والتحديثات من شركتك.',
                'blogs_index' => true,

                'services_meta_title_en' => 'Our Services - Your Company',
                'services_meta_desc_en' => 'Discover the range of services offered by Your Company to meet your needs.',
                'services_meta_title_ar' => 'خدماتنا - شركتك',
                'services_meta_desc_ar' => 'اكتشف مجموعة الخدمات التي تقدمها شركتك لتلبية احتياجاتك.',
                'services_index' => true,

                'products_meta_title_en' => 'Our Products - Your Company',
                'products_meta_desc_en' => 'Explore the innovative products developed by Your Company.',
                'products_meta_title_ar' => 'منتجاتنا - شركتك',
                'products_meta_desc_ar' => 'استكشف المنتجات المبتكرة التي طورتها شركتك.',
                'products_index' => true,

                'projects_meta_title_en' => 'Our Projects - Your Company',
                'projects_meta_desc_en' => 'Take a look at some of the successful projects completed, by Your Company.',
                'projects_meta_title_ar' => 'مشاريعنا - شركتك',
                'projects_meta_desc_ar' => 'إلق نظرة على بعض المشاريع الناجحة التي أكملتها شركتك.',
                'projects_index' => true,

                'categories_meta_title_en' => 'Our Categories - Your Company',
                'categories_meta_desc_en' => 'Browse through the various categories of services and products offered by Your Company.',
                'categories_meta_title_ar' => 'فئاتنا - شركتك',
                'categories_meta_desc_ar' => 'تصفح من خلال الفئات المختلفة من الخدمات والمنتجات التي تقدمها شركتك.',
                'categories_index' => true,
            ]
        );
    }
}