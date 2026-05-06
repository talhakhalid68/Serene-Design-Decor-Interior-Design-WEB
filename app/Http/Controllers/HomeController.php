<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SeoSetting;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ProjectCategory;
use App\Models\Project;
use App\Models\Blog;
use App\Models\HeroSection;
use App\Models\AboutUs;
use App\Models\WhyChooseUs;
use App\Models\HowWeWork;
use App\Models\Logo;
use App\Models\OurSkill;
use App\Models\Testimonial;
use App\Models\TestimonialStatic;
use App\Models\QA;
use App\Models\QaAnswer;
use App\Models\Setting;


class HomeController extends Controller
{
    public function home()
    {
        $Seo = SeoSetting::where('page_name', 'home')->first();
        $services = Service::where('status', 1)
        ->latest()  
        ->take(3)   
        ->get();

        $projects=Project::where('status',1)->get();
        $categories = ProjectCategory::where('is_delete',0)->get();

        $blogs = Blog::where('status', 1)
        ->latest()  
        ->take(3)   
        ->get();

        $hero = HeroSection::first(); 
        $about = AboutUs::first();
        $whyChooseUs = WhyChooseUs::first();
        $howWeWork = HowWeWork::first();
        $logos = Logo::orderBy('created_at', 'desc')->get();
        $skills = OurSkill::first();

        $staticSection = TestimonialStatic::first();
        $testimonials=Testimonial::orderBy('created_at', 'desc')->get();

 

        return view('pages.home', compact('Seo','services','projects','categories','blogs','hero','about','whyChooseUs','howWeWork','logos','skills','staticSection','testimonials'));
    }


    public function about()
    {
        $Seo = SeoSetting::where('page_name', 'about')->first();
        $about = AboutUs::first();
        $howWeWork = HowWeWork::first();
        $logos = Logo::orderBy('created_at', 'desc')->get();
        $staticSection = TestimonialStatic::first();
        $testimonials=Testimonial::orderBy('created_at', 'desc')->get();

        $qa = QA::first();
        $answers=QaAnswer::orderBy('created_at', 'desc')->get();

        return view('pages.about', compact('Seo','about','howWeWork','logos','staticSection','testimonials','qa','answers'));
    }

    public function services()
    {
        $Seo = SeoSetting::where('page_name', 'services')->first();
        $services=Service::where('status',1)->get();
        $whyChooseUs = WhyChooseUs::first();
        $skills = OurSkill::first();
    
        return view('pages.services', compact('Seo','services','whyChooseUs','skills'));
    }


    public function service_category($id)
    {
        $Seo = SeoSetting::where('page_name', 'services')->first();
        $services=Service::where('category_id',$id)->get();
        $whyChooseUs = WhyChooseUs::first();
        $skills = OurSkill::first();
    
        return view('pages.services', compact('Seo','services','whyChooseUs','skills'));
    }


     public function service_detail($slug)
    {
        $Seo = SeoSetting::where('page_name', 'services')->first();
        $service=Service::where('slug',$slug)->first();
        $categories = ServiceCategory::where('is_delete',0)->get();
        $whyChooseUs = WhyChooseUs::first();
        $qa = QA::first();
        $answers=QaAnswer::orderBy('created_at', 'desc')->get();
        $settings = Setting::first();
        return view('pages.service-detail', compact('Seo','service','categories','whyChooseUs','qa','answers','settings'));
    }

    public function projects()
    {
        $Seo = SeoSetting::where('page_name', 'project')->first();
        $projects=Project::where('status',1)->get();
        $categories = ProjectCategory::where('is_delete',0)->get();

        return view('pages.projects', compact('Seo','projects','categories'));
    }


    public function project_detail($slug)
{

        $Seo = SeoSetting::where('page_name', 'project')->first();
        $service=Project::where('slug',$slug)->first();
        $categories = ProjectCategory::where('is_delete',0)->get();
        $whyChooseUs = WhyChooseUs::first();
        $qa = QA::first();
        $answers=QaAnswer::orderBy('created_at', 'desc')->get();
        $settings = Setting::first();
        return view('pages.project-detail', compact('Seo','service','categories','whyChooseUs','qa','answers','settings'));
}



    


     public function project_category($id)
    {
        $Seo = SeoSetting::where('page_name', 'project')->first();
        $projects=Project::where('category_id',$id)->get();
        $cat = ProjectCategory::where('id',$id)->first();

        return view('pages.projects-category', compact('Seo','projects','cat'));
    }


    public function blog()
    {
         $Seo = SeoSetting::where('page_name', 'blog')->first();
         $blogs = Blog::where('status',1)->orderBy('created_at', 'desc')->paginate(9);
        return view('pages.blog', compact('Seo','blogs'));
    }

    public function blog_detail($slug)
    {

            $Seo = SeoSetting::where('page_name', 'blog')->first();
            $blog=Blog::where('slug',$slug)->first();
            return view('pages.blog-detail', compact('Seo','blog'));
    }


    public function contact()
    {
        $Seo = SeoSetting::where('page_name', 'contact')->first();
        $settings = Setting::first();
        return view('pages.contact', compact('Seo','settings'));
    }


    

}
