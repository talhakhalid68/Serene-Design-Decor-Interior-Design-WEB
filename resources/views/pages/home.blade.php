@extends('layouts.master')

@section('seo')

    <title>{{ $Seo?->title ?? 'SERENE Design & Decor - Interior Design & Decoration' }}</title>

    <meta name="description" content="{{ $Seo?->description ?? 'Explore SERENE Design & Decor — experts in interior design, home decor, and commercial decoration.' }}">

    <meta name="keywords" content="{{ $Seo?->meta_keywords ?? 'interior design, home decor, commercial design, residential design' }}">


    <link rel="canonical" href="{{ $Seo?->canonical_url ?? url()->current() }}">

    <meta name="robots" content="{{ $Seo?->meta_robots ?? 'index, follow' }}">

    <meta property="og:title" content="{{ $Seo?->og_title ?? 'SERENE Design & Decor' }}">
    <meta property="og:description" content="{{ $Seo?->og_description ?? 'Elegant and modern interior design solutions for homes and businesses.' }}">
    <meta property="og:type" content="{{ $Seo?->og_type ?? 'website' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $Seo?->og_image ? asset($Seo->og_image) : asset('images/default-og.jpg') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $Seo?->twitter_title ?? 'SERENE Design & Decor' }}">
    <meta name="twitter:description" content="{{ $Seo?->twitter_description ?? 'Bringing design dreams to life — from concept to completion.' }}">
    <meta name="twitter:image" content="{{ $Seo?->twitter_image ? asset($Seo->twitter_image) : asset('images/default-twitter.jpg') }}">

   


@endsection



@section('content')
    <!-- Hero Section Start -->
<div class="hero hero-video">
    <!-- Video Start -->
    <div class="hero-bg-video">
        <video autoplay muted loop id="myVideo">
            <source src="{{ asset($hero->video) }}" type="video/mp4">
        </video>
    </div>
    <!-- Video End -->
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-10">
                <!-- Hero Content Start -->
                <div class="hero-content">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">{{ $hero->title_1 }}</h3>
                        <h1 class="text-anime-style-2" data-cursor="-opaque">{{ $hero->title_2 }}</h1>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">{{ $hero->description }}</p>
                    </div>
                    <!-- Section Title End -->

                    <!-- Hero Button Start -->
                    <div class="hero-btn wow fadeInUp" data-wow-delay="0.4s">
                        <a href="{{ $hero->btn_1_url }}" class="btn-default">{{ $hero->btn_1 }}</a>
                        <a href="{{ $hero->btn_2_url }}" class="btn-default btn-highlighted">{{ $hero->btn_2 }}</a>
                    </div>
                    <!-- Hero Button End -->
                </div>
                <!-- Hero Content End -->
            </div>
        </div>
    </div>
</div>
<!-- Hero Section End -->
<!-- About Us Section Start -->
<div class="about-us">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <!-- About Us Images Start -->
                <div class="about-us-images">
                    <!-- About Image 1 Start -->
                    <div class="about-img-1">
                        <figure class="image-anime reveal">
                            <img src="{{ asset($about->left_image) }}" alt="">
                        </figure>
                    </div>
                    <!-- About Image 1 End -->

                    <!-- About Image 2 Start -->
                    <div class="about-img-2">
                        <figure class="image-anime reveal">
                            <img src="{{ asset($about->left_image_2) }}" alt="">
                        </figure>

                        <!-- Feedback Counter Start -->
                        <div class="experience-counter">
                            <p>{{ $about->experience_stat }}</p>
                        </div>
                        <!-- Feedback Counter End -->
                    </div>
                    <!-- About Image 2 End -->

                    <!-- Feedback Counter Start -->
                    <div class="feedback-counter">
                        <p><span class="counter">{{ $about->feedback_stat }}</span>%</p>
                        <h3>positive feedback</h3>
                    </div>
                    <!-- Feedback Counter End -->
                </div>
                <!-- About Us Images End -->
            </div>

            <div class="col-lg-6">
                <!-- About Us Content Start -->
                <div class="about-us-content">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">about us</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">{{ $about->main_title }}</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">{{ $about->description }}</p>
                    </div>
                    <!-- Section Title End -->

                    <!-- About Us Content Body Start -->
                    <div class="about-us-content-body">
                        <!-- About Content Info Start -->
                        <div class="about-us-content-info">
                            <!-- About Us Content List Start -->
                            <div class="about-us-content-list wow fadeInUp" data-wow-delay="0.4s">
                                <ul>
                                    <li>{{ $about->advantage_1 }}</li>
                                    <li>{{ $about->advantage_2 }}</li>
                                </ul>
                            </div>
                            <!-- About Us Content List End -->

                            <!-- About Us Content Button Start -->
                            <div class="about-us-content-btn wow fadeInUp" data-wow-delay="0.6s">
                                <a href="{{$about->button_url}}" class="btn-default">{{ $about->button_text }}</a>
                            </div>
                            <!-- About Us Content Button End -->
                        </div>
                        <!-- About Content Info End -->

                        <!-- About Content List Start -->
                        <div class="about-us-contact-list">
                            <!-- About Contact Item Start -->
                            <div class="about-contact-item wow fadeInUp" data-wow-delay="0.4s">
                                <div class="icon-box">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div class="about-contact-content">
                                    <p>need any help?</p>
                                    <h3>{{ $about->phone }}</h3>
                                </div>
                            </div>
                            <!-- About Contact Item End -->

                            <!-- About Contact Item Start -->
                            <div class="about-contact-item wow fadeInUp" data-wow-delay="0.6s">
                                <div class="icon-box">
                                    <figure class="image-anime">
                                        <img src="{{ asset('images/author-1.jpg') }}" alt="">
                                    </figure>
                                </div>
                                <div class="about-contact-content">
                                    <h3>{{ $about->contact_person }}</h3>
                                    <p>co founder</p>
                                </div>
                            </div>
                            <!-- About Contact Item End -->
                        </div>
                        <!-- About Content Info End -->
                    </div>
                    <!-- About Us Content Body End -->
                </div>
                <!-- About Us Content End -->
            </div>
        </div>
    </div>
</div>

 <!-- Why Choose Us Section Start -->
    <div class="why-choose-us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <!-- Why Choose Content Start -->
                    <div class="why-choose-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">why choose us</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">{{ $whyChooseUs->main_title }}</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">{{ $whyChooseUs->description }}</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Why Choose Item List Start -->
                        <div class="why-choose-item-list">
                            <!-- Why Choose Item Start -->
                            <div class="why-choose-item wow fadeInUp" data-wow-delay="0.4s">
                                <!-- Icon Box Start -->
                                <div class="icon-box">
                                    <img src="{{ asset('images/icon-why-choose-1.svg') }}" alt="">
                                </div>
                                <!-- Icon Box End -->

                                <!-- Why Choose Item Content Start -->
                                <div class="why-choose-item-content">
                                    <h3>{{ $whyChooseUs->service_1_title }}</h3>
                                    <p>{{ $whyChooseUs->service_1_description }}</p>
                                </div>
                                <!-- Why Choose Item Content End -->
                            </div>
                            <!-- Why Choose Item End -->
                            
                            <!-- Why Choose Item Start -->
                            <div class="why-choose-item wow fadeInUp" data-wow-delay="0.6s">
                                <!-- Icon Box Start -->
                                <div class="icon-box">
                                    <img src="{{ asset('images/icon-why-choose-2.svg') }}" alt="">
                                </div>
                                <!-- Icon Box End -->

                                <!-- Why Choose Item Content Start -->
                                <div class="why-choose-item-content">
                                    <h3>{{ $whyChooseUs->service_2_title }}</h3>
                                    <p>{{ $whyChooseUs->service_2_description }}</p>
                                </div>
                                <!-- Why Choose Item Content End -->
                            </div>
                            <!-- Why Choose Item End -->

                            <!-- Why Choose Item Start -->
                            <div class="why-choose-item wow fadeInUp" data-wow-delay="0.8s">
                                <!-- Icon Box Start -->
                                <div class="icon-box">
                                    <img src="{{ asset('images/icon-why-choose-3.svg') }}" alt="">
                                </div>
                                <!-- Icon Box End -->

                                <!-- Why Choose Item Content Start -->
                                <div class="why-choose-item-content">
                                    <h3>{{ $whyChooseUs->service_3_title }}</h3>
                                    <p>{{ $whyChooseUs->service_3_description }}</p>
                                </div>
                                <!-- Why Choose Item Content End -->
                            </div>
                            <!-- Why Choose Item End -->
                        </div>
                        <!-- Why Choose Item List End -->
                    </div>
                    <!-- Why Choose Content End -->
                </div>

                <div class="col-lg-7">
                    <!-- Why Choose Images Images Start -->
                    <div class="why-choose-images">
                        <!-- Why Choose Box 1 Start -->
                        <div class="why-choose-img-box-1">
                            <!-- Why Choose img 1 Start -->
                            <div class="why-choose-img-1">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset($whyChooseUs->image_1) }}" alt="">
                                </figure>
                            </div>
                            <!-- Why Choose img 1 End -->

                            <!-- Why Choose img 2 Start -->
                            <div class="why-choose-img-2">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset($whyChooseUs->image_2) }}" alt="">
                                </figure>
                            </div>
                            <!-- Why Choose img 2 End -->
                        </div>
                        <!-- Why Choose Box 1 End -->

                        <!-- Why Choose Box 2 Start -->
                        <div class="why-choose-img-box-2">
                            <!-- Why Choose img 3 Start -->
                            <div class="why-choose-img-3">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset($whyChooseUs->image_3) }}" alt="">
                                </figure>
                            </div>
                            <!-- Why Choose img 3 End -->

                            <!-- Why Choose img 4 Start -->
                            <div class="why-choose-img-4">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset($whyChooseUs->image_4) }}" alt="">
                                </figure>
                            </div>
                            <!-- Why Choose img 4 End -->
                        </div>
                        <!-- Why Choose Box 2 End -->
                    </div>
                    <!-- Why Choose Images Images End -->
                </div>
            </div>
        </div>
    </div>
<!-- Why Choose Us Section End -->

    <!-- Our Services Section Start -->
    <div class="our-services">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-6">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">our services</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">Innovative design services for <span>every need</span></h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-lg-6">
                    <!-- Section Title Content Start -->
                    <div class="section-title-content">
                        <p class="wow fadeInUp" data-wow-delay="0.2s">We offer a range of bespoke interior design services tailored to your unique needs. From concept development to final installation.</p>
                    </div>
                    <!-- Section Title Content End -->
                </div>
            </div>

            <div class="row">
                 @foreach ($services as $service)
              
                 <div class="col-lg-4 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp">
                        <!-- Service Image Start -->
                        <div class="service-image">
                            <a href="{{ route('service_detail', $service->slug) }}" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset($service->image) }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <!-- Service Image End -->

                        <!-- Service Button Start -->
                        <div class="service-btn">
                            <a href="{{ route('service_detail', $service->slug) }}"><img src="{{ asset('images/arrow-white.svg') }}" alt=""></a>
                        </div>
                        <!-- Service Button End -->

                        <!-- Service Content Start -->
                        <div class="service-content">
                            <h3><a href="{{ route('service_detail', $service->slug) }}">{{$service->title}}</a></h3>
                            <h5 style="color:#9F8B6B;">{{$service->category->name}}</h5>
                            <p>{{$service->description}}</p>
                        </div>
                        <!-- Service Content End -->
                    </div>
                    <!-- Service Item End -->
                  </div>

                  @endforeach


                <div class="col-lg-12">
                    <!-- All Services Button Start -->
                    <div class="all-services-btn wow fadeInUp" data-wow-delay="0.6s">
                        <a href="{{route('services')}}" class="btn-default">see all services</a>
                   </div>
                   <!-- All Services Button End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Services Section End -->

    <!-- Intro Video Section Start -->
    <div class="intro-video">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Intro Video Image Start -->
                    <div class="intro-video-box">
                        <!-- Intro Image Start -->
                        <div class="intro-video-image">
                            <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video" data-cursor-text="Play">
                                <figure class="image-anime">
                                    <img src="{{ asset('images/intro-video-bg.jpg') }}" alt="">
                                </figure>
                            </a>                            
                        </div>
                        <!-- Intro Image End -->

                        <!-- Video Play Button Start -->
                        <div class="video-play-button">
                            <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video" data-cursor-text="Play">play</a>
                        </div>
                        <!-- Video Play Button End -->
                    </div>
                    <!-- Intro Video Btn End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Intro Video Section End -->

    <!-- Our Project Start -->
    <div class="our-project">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-5">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">latest project</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">Creative projects that define<span> our style</span></h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-lg-7">
                    <!-- Section Title Content Start -->
                    <div class="section-title-content">
                        <p class="wow fadeInUp" data-wow-delay="0.2s">Our portfolio showcases a diverse range of projects, from beautifully crafted residential spaces functional and stylish commercial interiors</p>
                    </div>
                    <!-- Section Title Content End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Our Project Nav start -->
                    <div class="our-Project-nav wow fadeInUp" data-wow-delay="0.4s">
                        <ul>
                            <li><a href="#" class="active-btn" data-filter="*">all</a></li>
                            @foreach($categories as $cat)
                                <li>
                                    <a href="#" data-filter=".cat-{{ $cat->id }}">
                                        {{ $cat->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <!-- Our Project Nav End -->
                </div>
    
                <div class="col-lg-12">
                   <div class="row project-item-boxes align-items-center">
                        @foreach($projects as $index => $project)
                            <div class="col-md-6 project-item-box cat-{{ $project->category_id }}">
                                <div class="project-item wow fadeInUp" data-wow-delay="{{ 0.2 * ($index + 1) }}s">
                                    <div class="project-image">
                                        <div class="project-featured-image">
                                            <figure class="image-anime">
                                                <img src="{{ asset($project->image) }}" alt="{{ $project->title }}">
                                            </figure>
                                        </div>
                                        <div class="project-btn">
                                            <a href="{{ url('project/' . $project->slug) }}">
                                                <img src="{{ asset('images/arrow-white.svg') }}" alt="View Project">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="project-content">
                                        <h3>{{ $project->category->name ?? 'Uncategorized' }}</h3>
                                        <h2>
                                            <a href="{{ url('project/' . $project->slug) }}">
                                                {{ $project->title }}
                                            </a>
                                        </h2>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
     </div>
    <!-- Our Project End -->

    <!-- How We Work Start -->
    <div class="how-we-work">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-6">
                    <!-- Section Title Start -->
                    <div class="section-title dark-section">
                        <h3 class="wow fadeInUp">how we work</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">{{ $howWeWork->section_title }}</h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-lg-6">
                    <!-- Section Title Content Start -->
                    <div class="section-title-content dark-section">
                        <p class="wow fadeInUp" data-wow-delay="0.2s">{{ $howWeWork->section_description }}</p>
                    </div>
                    <!-- Section Title Content End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- How We Work List Start -->
                    <div class="how-we-work-list">
                        <!-- How We Item Start -->
                        <div class="how-we-work-item wow fadeInUp">
                            <div class="icon-box">
                                <img src="{{ asset($howWeWork->stage_1_icon) }}" alt="">
                            </div>
                            <div class="how-we-work-content">
                                <h3>{{ $howWeWork->stage_1_title }}</h3>
                                <p>{{ $howWeWork->stage_1_description }}</p>
                            </div>
                        </div>
                        <!-- How We Item End -->

                        <!-- How We Item Start -->
                        <div class="how-we-work-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <img src="{{ asset($howWeWork->stage_2_icon) }}" alt="">
                            </div>
                            <div class="how-we-work-content">
                                <h3>{{ $howWeWork->stage_2_title }}</h3>
                                <p>{{ $howWeWork->stage_2_description }}</p>
                            </div>
                        </div>
                        <!-- How We Item End -->

                        <!-- How We Item Start -->
                        <div class="how-we-work-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box">
                                <img src="{{ asset($howWeWork->stage_3_icon) }}" alt="">
                            </div>
                            <div class="how-we-work-content">
                                <h3>{{ $howWeWork->stage_3_title }}</h3>
                                <p>{{ $howWeWork->stage_3_description }}</p>
                            </div>
                        </div>
                        <!-- How We Item End -->

                        <!-- How We Item Start -->
                        <div class="how-we-work-item wow fadeInUp" data-wow-delay="0.6s">
                            <div class="icon-box">
                                <img src="{{ asset($howWeWork->stage_4_icon) }}" alt="">
                            </div>
                            <div class="how-we-work-content">
                                <h3>{{ $howWeWork->stage_4_title }}</h3>
                                <p>{{ $howWeWork->stage_4_description }}</p>
                            </div>
                        </div>
                        <!-- How We Item End -->
                    </div>
                    <!-- How We Work List End -->

                    <!-- How Work Company Slider Start -->
                    <div class="how-work-company-slider">
                        <div class="swiper">
                            <div class="swiper-wrapper">
                                <!-- Company Support Logo Start -->

                                @foreach ($logos as $logo)
                                    <div class="swiper-slide">
                                        <div class="company-logo">
                                            <img src="{{ asset($logo->image_path) }}" alt="">
                                        </div>
                                    </div>
                                @endforeach

                                <!-- Company Support Logo End -->

                               
                            
                            </div>
                        </div>
                    </div>
                    <!-- How Work Company Slider End -->
                </div>
            </div>
        </div>
    </div>
    <!-- How We Work End -->

    <!-- Our Skill Start -->
    <div class="our-skill">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!-- Our Skill Content Start -->
                    <div class="our-skill-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">our skills</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">{{ $skills->section_title }}</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">{{ $skills->description }}</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- About SkillBar Start -->
                        <div class="our-skillbar">
                            <!-- Skills Progress Bar Start -->
                            <div class="skills-progress-bar">
                                <!-- Skill Item Start -->
                                <div class="skillbar" data-percent="{{ $skills->skill_1_percentage }}%">
                                    <div class="skill-data">
                                        <div class="skill-title">{{ $skills->skill_1_name }}</div>
                                        <div class="skill-no">{{ $skills->skill_1_percentage }}%</div>
                                    </div>
                                    <div class="skill-progress">
                                        <div class="count-bar"></div>
                                    </div>
                                </div>
                                <!-- Skill Item End -->
                            </div>
                            <!-- Skills Progress Bar End -->
                        
                            <!-- Skills Progress Bar Start -->
                            <div class="skills-progress-bar">
                                <!-- Skill Item Start -->
                                <div class="skillbar" data-percent="{{ $skills->skill_2_percentage }}%">
                                    <div class="skill-data">
                                        <div class="skill-title">{{ $skills->skill_2_name }}</div>
                                        <div class="skill-no">{{ $skills->skill_2_percentage }}%</div>
                                    </div>
                                    <div class="skill-progress">
                                        <div class="count-bar"></div>
                                    </div>
                                </div>
                                <!-- Skill Item End -->
                            </div>
                            <!-- Skills Progress Bar End -->
                            
                            <!-- Skills Progress Bar Start -->
                            <div class="skills-progress-bar">
                                <!-- Skill Item Start -->
                                <div class="skillbar" data-percent="{{ $skills->skill_3_percentage }}%">
                                    <div class="skill-data">
                                        <div class="skill-title">{{ $skills->skill_3_name }}</div>
                                        <div class="skill-no">{{ $skills->skill_3_percentage }}%</div>
                                    </div>
                                    <div class="skill-progress">
                                        <div class="count-bar"></div>
                                    </div>
                                </div>
                                <!-- Skill Item End -->
                            </div>
                            <!-- Skills Progress Bar End -->
                        </div>
                        <!-- About SkillBar End -->
                    </div>
                    <!-- Our Skill Content End -->
                </div>

                <div class="col-lg-6">
                    <!-- Our Skill Image Start -->
                    <div class="our-skill-image">
                        <div class="our-skill-img-1">
                            <figure class="image-anime reveal">
                                <img src="{{ asset($skills->image_1) }}" alt="">
                            </figure>
                        </div>

                        <div class="our-skill-img-2">
                            <figure class="image-anime reveal">
                                <img src="{{ asset($skills->image_2) }}" alt="">
                            </figure>
                        </div>

                        <div class="our-skill-img-3">
                            <figure class="image-anime reveal">
                                <img src="{{ asset($skills->image_3) }}" alt="">
                            </figure>
                        </div>
                    </div>
                    <!-- Our Skill Image End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Skill End -->

    <!-- Our Testimonial Start -->
    <div class="our-testimonials">
        <div class="container-fluid">
            <div class="row no-gutters">
                <div class="col-lg-6">
                    <!-- Our Testimonial Image Start -->
                    <div class="our-testimonials-image">
                        <figure class="image-anime">
                            <img src="{{ asset($staticSection->image) }}" alt="">
                        </figure>
                    </div>
                    <!-- Our Testimonial Image End -->
                </div>

                <div class="col-lg-6">
                    <!-- Our Testimonial Content Start -->
                    <div class="our-testimonial-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">client testimonials</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">{{ $staticSection->description }}</h2>
                        </div>
                        <!-- Section Title End -->

                            <!-- Testimonial Slider Start -->
                            <div class="testimonial-slider">
                                <div class="swiper">
                                    <div class="swiper-wrapper" data-cursor-text="Drag">

                                        @foreach($testimonials as $item)
                                            <!-- Testimonial Slide Start -->
                                            <div class="swiper-slide">
                                                <div class="testimonial-item">	
                                                    <div class="testimonial-rating">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <i class="fa-solid fa-star {{ $i <= $item->rating ? 'text-warning' : 'text-muted' }}"></i>
                                                        @endfor
                                                    </div>                                      
                                                    
                                                    <div class="testimonial-body">
                                                        <div class="testimonial-content">
                                                            <p>{{ $item->comment }}</p>
                                                        </div>
                                                    </div>

                                                    <div class="testimonial-body">
                                                        <div class="author-image">
                                                            <figure class="image-anime">
                                                                @if($item->image && file_exists(public_path($item->image)))
                                                                    <img src="{{ asset($item->image) }}" alt="{{ $item->name }}">
                                                                @else
                                                                    <img src="{{ asset('images/default-user.png') }}" alt="No Image">
                                                                @endif
                                                            </figure>
                                                        </div>            
                                                        <div class="author-content">
                                                            <h3>{{ $item->name }}</h3>
                                                            <p>{{ $item->profession }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Testimonial Slide End -->
                                        @endforeach

                                    </div>
                                </div>
                            </div>
                            <!-- Testimonial Slider End -->

                            <!-- Testimonial Rating Counter Start -->
                            @php
                                $averageRating = $testimonials->avg('rating');
                                $totalReviews = $testimonials->count();
                            @endphp

                            @if($totalReviews > 0)
                            <div class="testimonial-rating-counter">
                                <div class="rating-counter">
                                    <h2><span class="counter">{{ number_format($averageRating, 2) }}</span></h2>
                                </div>
                                <div class="testimonial-rating-content">
                                    <div class="testimonial-client-rating">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fa-solid fa-star {{ $i <= round($averageRating) ? 'text-warning' : 'text-muted' }}"></i>
                                        @endfor
                                    </div>
                                    <p>{{ $totalReviews }} reviews</p>
                                </div>
                            </div>
                            @endif
                        <!-- Testimonial Rating Counter End -->

                       
                    </div>
                    <!-- Our Testimonial Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Testimonial End -->


      <!-- Our Blog Section Start -->
    {{-- <div class="our-blog">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-6">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">latest news</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque"><span>Your guide to</span> inspired interiors</h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-lg-6">
                    <!-- Section Title Content Start -->
                    <div class="section-title-content">
                        <p class="wow fadeInUp" data-wow-delay="0.2s">Your journey to inspired interiors begins here. Our blog offers a wealth of resources, including design tips, trend analyses.</p>
                    </div>
                    <!-- Section Title Content End -->
                </div>
            </div>

            <div class="row">
               
              
                  @foreach ($blogs as $blog)
                    <div class="col-lg-4 col-md-6">
                        <!-- Post Item Start -->
                        <div class="post-item wow fadeInUp">
                            <!-- Post Featured Image Start-->
                            <div class="post-featured-image">
                                <figure>
                                    <a href="{{ route('blog.detail', $blog->slug) }}" class="image-anime" data-cursor-text="View">
                                        <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}">
                                    </a>
                                </figure>
                            </div>
                            <!-- Post Featured Image End -->

                            <!-- Post Item Body Start -->
                            <div class="post-item-body">
                                <!-- Post Item Content Start -->
                                <div class="post-item-content">
                                    <h3>
                                        <a href="{{ route('blog.detail', $blog->slug) }}">{{ $blog->title }}</a>
                                    </h3>
                                </div>
                                <!-- Post Item Content End -->

                                <!-- Blog Item Button Start -->
                                <div class="post-item-btn">
                                    <a href="{{ route('blog.detail', $blog->slug) }}" class="post-btn">read more</a>
                                </div>
                                <!-- Blog Item Button End -->
                            </div>
                            <!-- Post Item Body End -->
                        </div>
                        <!-- Post Item End -->
                    </div>
                 @endforeach

                <div class="col-lg-12">
                    <!-- Our Blog Footer Start -->
                    <div class="our-blog-footer wow fadeInUp" data-wow-delay="0.6s">
                        <a href="{{route('blog')}}" class="btn-default">See All Blogs</a>
                    </div>
                    <!-- Our Blog Footer End -->
                </div>
            </div>
        </div>
    </div> --}}
    <!-- Our Blog Section End -->



@endsection