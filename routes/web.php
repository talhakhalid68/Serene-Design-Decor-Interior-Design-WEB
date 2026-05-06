<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LeadsController;
use App\Http\Controllers\CmsController;

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::get('/about', [HomeController::class, 'about'])->name('about');

Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('service/category/{id}', [HomeController::class, 'service_category'])->name('services.category');

Route::get('/projects', [HomeController::class, 'projects'])->name('projects');

Route::get('/blog', [HomeController::class, 'blog'])->name('blog');

Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

Route::get('/service/{slug}', [HomeController::class, 'service_detail'])->name('service_detail');

Route::get('/project/{slug}', [HomeController::class, 'project_detail'])->name('project.show');

Route::get('/project/category/{id}', [HomeController::class, 'project_category'])->name('project.category');

Route::get('/blog/{slug}', [HomeController::class, 'blog_detail'])->name('blog.detail');

Route::post('/contact/store', [ContactController::class, 'store'])->name('contact.store');









// Show the admin login page
Route::get('/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.auth');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');




Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');


    //service
    Route::get('admin/services', [ServiceController::class, 'index'])->name('service');
    Route::get('admin/service/create', [ServiceController::class, 'create'])->name('service.create');
    Route::post('admin/service/store', [ServiceController::class, 'store'])->name('service.store');
    Route::get('admin/services/edit/{id}', [ServiceController::class, 'edit'])->name('service.edit');
    Route::post('/service/update/{id}', [ServiceController::class, 'update'])->name('service.update');
    Route::delete('/service/destroy/{id}', [ServiceController::class, 'destroy'])->name('service.destroy');



    Route::post('/ckeditor/upload', [ServiceController::class, 'upload'])->name('ckeditor.upload');

     //Service catagories
    Route::get('admin/service/catagories', [ServiceController::class, 'catagoryindex'])->name('service.catagory');
    Route::post('/service-category/store', [ServiceController::class, 'catagorystore'])->name('service-category.store');
    Route::post('/service-category/update', [ServiceController::class, 'catagoryupdate'])->name('service-category.update');
    Route::delete('/service-category/{id}', [ServiceController::class, 'categorydestroy'])->name('service-category.destroy');


    //Project catagories
    Route::get('admin/project/catagories', [ProjectController::class, 'catagoryindex'])->name('project.catagory');
    Route::post('/project-category/store', [ProjectController::class, 'catagorystore'])->name('project-category.store');
    Route::post('/project-category/update', [ProjectController::class, 'catagoryupdate'])->name('project-category.update');
    Route::delete('/project-category/{id}', [ProjectController::class, 'categorydestroy'])->name('project-category.destroy');

    //project
    Route::get('admin/projects', [ProjectController::class, 'index'])->name('project');
    Route::get('admin/project/create', [ProjectController::class, 'create'])->name('project.create');
    Route::post('/project/store', [ProjectController::class, 'store'])->name('project.store');
    Route::get('admin/project/edit/{id}', [ProjectController::class, 'edit'])->name('project.edit');
    Route::post('/project/update/{id}', [ProjectController::class, 'update'])->name('project.update');
    Route::delete('/project/destroy/{id}', [ProjectController::class, 'destroy'])->name('project.destroy');

    //seo
     Route::get('/admin/seo', [SeoController::class, 'index'])->name('seo');
     Route::post('/admin/seo/update', [SeoController::class, 'update'])->name('seo.update');


     //blog catagories
     Route::get('admin/blog/category', [BlogController::class, 'catagoryindex'])->name('blog.catagory');
     Route::post('/blog-category/store', [BlogController::class, 'catagorystore'])->name('blog-category.store');
     Route::post('/blog-category/update', [BlogController::class, 'catagoryupdate'])->name('blog-category.update');
     Route::delete('/blog-category/{id}', [BlogController::class, 'categorydestroy'])->name('blog-category.destroy');


     //blog
     Route::get('admin/blog', [BlogController::class, 'index'])->name('blogs');
     Route::get('admin/blog/create', [BlogController::class, 'create'])->name('blog.create');
     Route::post('/blog/store', [BlogController::class, 'store'])->name('blog.store');
     Route::get('admin/blog/edit/{id}', [BlogController::class, 'edit'])->name('blog.edit');
     Route::post('/blog/update/{id}', [BlogController::class, 'update'])->name('blog.update');
     Route::delete('/blog/destroy/{id}', [BlogController::class, 'destroy'])->name('blog.destroy');

     //leads
     Route::get('/admin/leads', [LeadsController::class, 'index'])->name('leads');
     Route::delete('/admin/leads/{id}', [LeadsController::class, 'destroy'])->name('leads.destroy');


     //CMS

     Route::get('/admin/cms/hero-section', [CmsController::class, 'HeroSection'])->name('cms.hero.section');
     Route::post('/admin/cms/hero-section', [CmsController::class, 'HeroSectionUpdate'])->name('cms.hero.update');

     Route::get('/admin/cms/about-us-section', [CmsController::class, 'AboutUs'])->name('cms.aboutUs.section');
     Route::post('/admin/cms/about-us', [CmsController::class, 'AboutUsUpdate'])->name('cms.about.update');


     Route::get('/admin/cms/why-choose-us-section', [CmsController::class, 'WhyChooseUs'])->name('cms.why-choose-us.section');
     Route::post('/admin/cms/why-choose-us', [CmsController::class, 'WhyChooseUsUpdate'])->name('cms.why.choose.us.update');


     Route::get('/admin/cms/how-we-work-section', [CmsController::class, 'HowWeWork'])->name('cms.how-we-work.section');
     Route::post('/admin/cms/how-we-work', [CmsController::class, 'HowWeWorkUpdate'])->name('cms.how.we.work.update');

     Route::get('/admin/cms/company-logos', [CmsController::class, 'Logos'])->name('cms.company-logos');


     Route::post('/admin/cms/logos', [CmsController::class, 'storeLogo'])->name('cms.logos.store');
     Route::delete('/admin/cms/logos/{id}', [CmsController::class, 'destroyLogo'])->name('cms.logos.destroy');


     Route::get('/admin/cms/our-skill-section', [CmsController::class, 'OurSkill'])->name('cms.our.skill.section');
     Route::post('/admin/our-skills/update', [CmsController::class, 'OurSkillUpdate'])->name('cms.our-skills.update');


     
    Route::get('/admin/cms/testimonials-section', [CmsController::class, 'testimonials'])->name('cms.testimonials.section');


    // Testimonials Management Routes
    Route::get('/admin/cms/testimonials', [CmsController::class, 'editTestimonials'])->name('cms.testimonials.edit');
    Route::post('/admin/cms/testimonials/static', [CmsController::class, 'updateStaticTestimonial'])->name('cms.testimonials.static.update');
    Route::post('/admin/cms/testimonials', [CmsController::class, 'storeTestimonial'])->name('cms.testimonials.store');
    Route::put('/admin/cms/testimonials/{id}', [CmsController::class, 'updateTestimonial'])->name('cms.testimonials.update');
    Route::delete('/admin/cms/testimonials/{id}', [CmsController::class, 'destroyTestimonial'])->name('cms.testimonials.destroy');

   

    Route::get('/admin/cms/qa-section', [CmsController::class, 'qa'])->name('cms.qa.section');
    Route::post('/admin/cms/qa-section', [CmsController::class, 'updateStaticQa'])->name('cms.qa.update');
    Route::post('/admin/cms/qa-store', [CmsController::class, 'storeQaAnswer'])->name('cms.qa.store');
    Route::delete('/admin/cms/qa/{id}', [CmsController::class, 'destroyQa'])->name('cms.qa.destroy');


    Route::get('/admin/cms/site-settings', [CmsController::class, 'site'])->name('cms.site');


    Route::post('/admin/settings/update', [CmsController::class, 'Settingupdate'])->name('admin.settings.update');




});