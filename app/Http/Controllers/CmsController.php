<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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


class CmsController extends Controller
{
    public function HeroSection()
    {
        $hero = HeroSection::first(); 
        return view('admin.cms.hero-section', compact('hero'));
    }

    public function HeroSectionUpdate(Request $request)
    {
        $request->validate([
            'title_1' => 'required|string|max:255',
            'title_2' => 'required|string|max:255',
            'description' => 'required|string',
            'video' => 'nullable|mimes:mp4,mov,avi,wmv|max:20480', 
            'btn_1' => 'nullable|string|max:255',
            'btn_1_url' => 'nullable|string|max:255',
            'btn_2' => 'nullable|string|max:255',
            'btn_2_url' => 'nullable|string|max:255',
        ]);

        $hero = HeroSection::firstOrNew(['id' => 1]); 

        $hero->fill($request->except('video'));

        if ($request->hasFile('video')) {
            $video = $request->file('video');
            $videoName = time().'_'.$video->getClientOriginalName();
            $video->move(public_path('uploads/cms/hero-section'), $videoName);
            $hero->video = 'uploads/cms/hero-section/' . $videoName;
        }

        $hero->save();

        return redirect()->back()->with('success', 'Hero section updated successfully!');
    }

     public function AboutUs()
    {
        $about = AboutUs::first();
        return view('admin.cms.aboutUs-section', compact('about'));
    }


    public function AboutUsUpdate(Request $request)
    {
        $request->validate([
            'left_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'left_image_2' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'experience_stat' => 'required|string|max:255',
            'feedback_stat' => 'required|string|max:255',
            'main_title' => 'required|string|max:255',
            'description' => 'required|string',
            'advantage_1' => 'required|string|max:255',
            'advantage_2' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'button_url' => 'nullable|string|max:255',
        ]);

        $about = AboutUs::firstOrNew(['id' => 1]);
        $about->fill($request->except(['left_image', 'left_image_2']));

        // Image 1
        if ($request->hasFile('left_image')) {
            $image = $request->file('left_image');
            $imageName = time() . '_1_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/cms/aboutUs'), $imageName);
            $about->left_image = 'uploads/cms/aboutUs/' . $imageName;
        }

        // Image 2
        if ($request->hasFile('left_image_2')) {
            $image2 = $request->file('left_image_2');
            $imageName2 = time() . '_2_' . $image2->getClientOriginalName();
            $image2->move(public_path('uploads/cms/aboutUs'), $imageName2);
            $about->left_image_2 = 'uploads/cms/aboutUs/' . $imageName2;
        }

        $about->save();

        return redirect()->back()->with('success', 'About Us section updated successfully!');
    }


     public function WhyChooseUs()
    {
        $whyChooseUs = WhyChooseUs::first();
        return view('admin.cms.why-choose-us', compact('whyChooseUs'));
    }

    public function WhyChooseUsUpdate(Request $request)
    {
        $request->validate([
            'main_title' => 'required|string|max:255',
            'description' => 'required|string',
            'service_1_title' => 'required|string|max:255',
            'service_1_description' => 'required|string',
            'service_2_title' => 'required|string|max:255',
            'service_2_description' => 'required|string',
            'service_3_title' => 'required|string|max:255',
            'service_3_description' => 'required|string',
            'image_1' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_2' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_3' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'image_4' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $whyChooseUs = WhyChooseUs::firstOrNew(['id' => 1]);
        $whyChooseUs->fill($request->except(['image_1', 'image_2', 'image_3', 'image_4']));

        // Handle image uploads
        foreach (['image_1', 'image_2', 'image_3', 'image_4'] as $key) {
            if ($request->hasFile($key)) {
                $file = $request->file($key);
                $filename = time() . '_' . $key . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/cms/WhyChooseUs'), $filename);
                $whyChooseUs->$key = 'uploads/cms/WhyChooseUs/' . $filename;
            }
        }

        $whyChooseUs->save();

        return redirect()->back()->with('success', 'Why Choose Us section updated successfully!');
    }

     public function HowWeWork()
    {
        $howWeWork = HowWeWork::first();
        return view('admin.cms.how-we-work', compact('howWeWork'));
    }


        public function HowWeWorkUpdate(Request $request)
    {
        $request->validate([
            'section_title' => 'required|string|max:255',
            'section_description' => 'nullable|string',

            'stage_1_title' => 'required|string|max:255',
            'stage_1_description' => 'required|string',
            'stage_1_icon' => 'nullable|mimes:jpeg,png,jpg,webp,svg|max:4096',

            'stage_2_title' => 'required|string|max:255',
            'stage_2_description' => 'required|string',
            'stage_2_icon' => 'nullable|mimes:jpeg,png,jpg,webp,svg|max:4096',

            'stage_3_title' => 'required|string|max:255',
            'stage_3_description' => 'required|string',
            'stage_3_icon' => 'nullable|mimes:jpeg,png,jpg,webp,svg|max:4096',

            'stage_4_title' => 'required|string|max:255',
            'stage_4_description' => 'required|string',
            'stage_4_icon' => 'nullable|mimes:jpeg,png,jpg,webp,svg|max:4096',
        ]);

        $howWeWork = HowWeWork::firstOrNew(['id' => 1]);
        $howWeWork->fill($request->except(['stage_1_icon', 'stage_2_icon', 'stage_3_icon', 'stage_4_icon']));

        foreach (['stage_1_icon', 'stage_2_icon', 'stage_3_icon', 'stage_4_icon'] as $icon) {
            if ($request->hasFile($icon)) {
                // Delete old icon if exists
                if (!empty($howWeWork->$icon) && file_exists(public_path($howWeWork->$icon))) {
                    unlink(public_path($howWeWork->$icon));
                }

                $file = $request->file($icon);
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '_' . $icon . '.' . $extension;
                $file->move(public_path('uploads/cms/HowWeWork'), $filename);
                $howWeWork->$icon = 'uploads/cms/HowWeWork/' . $filename;
            }
        }

        $howWeWork->save();

        return redirect()->back()->with('success', 'How We Work section updated successfully!');
    }


    public function Logos()
    {
        $logos = Logo::orderBy('created_at', 'desc')->get();
        return view('admin.cms.company-logo', compact('logos'));
    }

   public function storeLogo(Request $request)
{
    $request->validate([
        'logo_image' => 'required|mimes:jpeg,png,jpg,svg|max:2048',
    ]);

    if ($request->hasFile('logo_image')) {
        $image = $request->file('logo_image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('uploads/cms/logos'), $imageName);
        $imagePath = 'uploads/cms/logos/' . $imageName;

        $logo = new Logo();
        $logo->image_path = $imagePath;
        $logo->save();

        return redirect()->route('cms.company-logos')->with('success', 'Logo uploaded successfully!');
    }

    return redirect()->back()->with('error', 'Failed to upload logo. Please try again.');
}


/**
 * Delete a logo
 */
public function destroyLogo($id)
{
    $logo = Logo::findOrFail($id);
    
    // Delete file from server
    if (file_exists(public_path($logo->image_path))) {
        unlink(public_path($logo->image_path));
    }
    
    $logo->delete();
    
    return redirect()->route('cms.company-logos')->with('success', 'Logo deleted successfully!');
}


 public function OurSkill()
    {
        $skills = OurSkill::first();
        return view('admin.cms.our-skill', compact('skills'));
    }


    public function OurSkillUpdate(Request $request)
    {
        $request->validate([
            'section_title' => 'required|string|max:255',
            'description' => 'required',
            'skill_1_name' => 'required|string|max:255',
            'skill_1_percentage' => 'required|integer|min:0|max:100',
            'skill_2_name' => 'required|string|max:255',
            'skill_2_percentage' => 'required|integer|min:0|max:100',
            'skill_3_name' => 'required|string|max:255',
            'skill_3_percentage' => 'required|integer|min:0|max:100',
            'image_1' => 'nullable|mimes:jpeg,png,jpg,svg|max:2048',
            'image_2' => 'nullable|mimes:jpeg,png,jpg,svg|max:2048',
            'image_3' => 'nullable|mimes:jpeg,png,jpg,svg|max:2048',
        ]);

        // Retrieve or create first record
        $skills = OurSkill::first() ?? new OurSkill();

        // Handle images
        foreach (['image_1', 'image_2', 'image_3'] as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/cms/ourSkill'), $filename);
                $skills->$field = 'uploads/cms/ourSkill/' . $filename;
            }
        }

        // Fill other fields
        $skills->fill($request->except(['image_1', 'image_2', 'image_3']));
        $skills->save();

        return redirect()->back()->with('success', 'Our Skills section updated successfully!');
    }


     public function testimonials()
    {
        $staticSection = TestimonialStatic::first();
        $testimonials=Testimonial::orderBy('created_at', 'desc')->get();
        return view('admin.cms.testimonials', compact('testimonials','staticSection'));
    }





    // In your CmsController.php

/**
 * Display the testimonials section
 */
public function editTestimonials()
{
    $staticSection = TestimonialStatic::firstOrNew([]);
    $testimonials = Testimonial::orderBy('created_at', 'desc')->get();
    return view('admin.cms.testimonials', compact('staticSection', 'testimonials'));
}

/**
 * Update the static section
 */
public function updateStaticTestimonial(Request $request)
{
    $request->validate([
        'description' => 'required|string|max:255',
        'image' => 'nullable|image|max:2048',
    ]);

    $staticSection = TestimonialStatic::firstOrNew([]);
    $staticSection->description = $request->description;

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('uploads/cms/testimonials'), $imageName);
        $staticSection->image = 'uploads/cms/testimonials/' . $imageName;
    }

    $staticSection->save();
    
    return redirect()->back()->with('success', 'Static section updated successfully!');
}

/**
 * Store a new testimonial
 */
public function storeTestimonial(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'profession' => 'required|string|max:255',
        'comment' => 'required|string',
        'rating' => 'required|integer|min:1|max:5',
        'image' => 'nullable|image|max:2048',
    ]);

    $testimonial = new Testimonial();
    $testimonial->name = $request->name;
    $testimonial->profession = $request->profession;
    $testimonial->comment = $request->comment;
    $testimonial->rating = $request->rating;

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('uploads/cms/testimonials'), $imageName);
        $testimonial->image = 'uploads/cms/testimonials/' . $imageName;
    }

    $testimonial->save();
    
    return redirect()->back()->with('success', 'Testimonial added successfully!');
}

/**
 * Update a testimonial
 */
public function updateTestimonial(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'profession' => 'required|string|max:255',
        'comment' => 'required|string',
        'rating' => 'required|integer|min:1|max:5',
        'image' => 'nullable|image|max:2048',
    ]);

    $testimonial = Testimonial::findOrFail($id);
    $testimonial->name = $request->name;
    $testimonial->profession = $request->profession;
    $testimonial->comment = $request->comment;
    $testimonial->rating = $request->rating;

    if ($request->hasFile('image')) {
        // Delete old image if exists
        if ($testimonial->image && file_exists(public_path($testimonial->image))) {
            unlink(public_path($testimonial->image));
        }
        
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('uploads/cms/testimonials'), $imageName);
        $testimonial->image = 'uploads/cms/testimonials/' . $imageName;
    }

    $testimonial->save();
    
    return redirect()->back()->with('success', 'Testimonial updated successfully!');
}

/**
 * Delete a testimonial
 */
public function destroyTestimonial($id)
{
    $testimonial = Testimonial::findOrFail($id);
    
    // Delete image if exists
    if ($testimonial->image && file_exists(public_path($testimonial->image))) {
        unlink(public_path($testimonial->image));
    }
    
    $testimonial->delete();
    
    return redirect()->back()->with('success', 'Testimonial deleted successfully!');
}


       public function qa()
        {
            $qa = QA::first();
            $answers=QaAnswer::orderBy('created_at', 'desc')->get();
            return view('admin.cms.qa', compact('answers','qa'));
        }


        public function updateStaticQA(Request $request)
    {
        
        $request->validate([
            'section_title' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        $staticSection = QA::firstOrNew([]);
        $staticSection->description = $request->description;
        $staticSection->section_title = $request->section_title;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/cms/QA'), $imageName);
            $staticSection->image = 'uploads/cms/QA/' . $imageName;
        }

        $staticSection->save();
        
        return redirect()->back()->with('success', 'QA section updated successfully!');
    }


        public function storeQaAnswer(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'answer'   => 'required|string',
        ]);

        QaAnswer::create([
            'question' => $request->question,
            'answer'   => $request->answer,
        ]);

        return redirect()->back()->with('success', 'QA Answer added successfully!');
    }


    public function destroyQa($id)
{
    $Qa = QaAnswer::findOrFail($id);
        
    $Qa->delete();
    
    return redirect()->back()->with('success', 'QA deleted successfully!');
}



       public function site()
        {
            $settings = Setting::first();
            return view('admin.cms.site-settings', compact('settings'));
        }



        public function Settingupdate(Request $request)
        {
            $settings = Setting::first() ?? new Setting();

            $data = $request->except(['site_logo', 'footer_logo']);

            // Handle Site Logo upload
            if ($request->hasFile('site_logo')) {
                $file = $request->file('site_logo');
                $filename = 'site_logo_' . time() . '.' . $file->getClientOriginalExtension();
                $path = 'uploads/cms/Site/';
                $file->move(public_path($path), $filename);
                $data['site_logo'] = $path . $filename;
            }

            // Handle Footer Logo upload
            if ($request->hasFile('footer_logo')) {
                $file = $request->file('footer_logo');
                $filename = 'footer_logo_' . time() . '.' . $file->getClientOriginalExtension();
                $path = 'uploads/cms/Site/';
                $file->move(public_path($path), $filename);
                $data['footer_logo'] = $path . $filename;
            }

            $settings->fill($data)->save();

            return back()->with('success', 'Settings updated successfully!');
        }



}
