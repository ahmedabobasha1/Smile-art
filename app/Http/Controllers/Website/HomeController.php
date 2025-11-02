<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Benefit;
use App\Models\Blog;
use App\Models\Client;
use App\Models\AboutStruct;
use App\Models\AboutUs;
use App\Models\Category;
use App\Models\Slider;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\Section;
use App\Models\Testimonial;
use App\Models\SiteAddress;
use App\Models\Phone;
use App\Models\Partener;
use App\Models\Statistic;
use App\Models\Team;
use App\Services\Seo\SeoService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {

        $data['projects'] = Project::active()->home()->orderBy('order')->take(6)->get();
        $data['about'] = AboutUs::first();
        $data['about_structs'] = AboutStruct::active()->orderBy('order')->get();
        $data['counters'] = Statistic::active()->get();
        $data['partners'] = Partener::active()->get();

        $data['benefits'] = Benefit::active()->get();
       
      
        $data['services'] = Service::active()->home()->orderBy('order')->take(4)->get();
        $data['testimonials'] = Testimonial::active()->get();
        $data['blogs'] = Blog::active()->home()->orderBy('order')->take(4)->get();
        $data['site_addresses'] = SiteAddress::active()->orderBy('order')->get();


        $data['banner_section'] = Section::where('key', 'banner_section')->first();
        $data['projects_section'] = Section::where('key', 'projects_section')->first();
        $data['services_section'] = Section::where('key', 'services_section')->first();
        $data['testimonials_section'] = Section::where('key', 'testimonials_section')->first();
        $data['blogs_section'] = Section::where('key', 'blogs_section')->first();

        $seoService = new SeoService();
        $data['seoHandler'] = $seoService->forHome();
        return view('Website.home', $data);
    }
}
