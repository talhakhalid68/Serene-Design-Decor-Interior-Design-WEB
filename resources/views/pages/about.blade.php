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
 
<!-- Page Header Start -->
	<div class="page-header parallaxie">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<!-- Page Header Box Start -->
					<div class="page-header-box">
						<h1 class="text-anime-style-2" data-cursor="-opaque">About us</h1>
						<nav class="wow fadeInUp">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.html">home /</a></li>
								<li class="breadcrumb-item active" aria-current="page">about us</li>
							</ol>
						</nav>
					</div>
					<!-- Page Header Box End -->
				</div>
			</div>
		</div>
	</div>
	<!-- Page Header End -->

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
    <!-- About Us Section End -->

    <!-- Vision Mission Start -->
    <div class="vision-mission">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-6">
                    <!-- Section Title Start -->
                    <div class="section-title dark-section">
                        <h3 class="wow fadeInUp">vision mission</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">A behind the scenes look at <span>our agency</span></h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-lg-6">
                    <!-- Section Title Content Start -->
                    <div class="section-title-content dark-section">
                        <p class="wow fadeInUp" data-wow-delay="0.2s">Our portfolio showcases a diverse range of projects, from beautifully crafted residential spaces functional and stylish commercial interiors</p>
                    </div>
                    <!-- Section Title Content End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Vision Mission Box Start -->
                    <div class="vision-mission-box">
                        <!-- Vision Mission Item Start -->
                        <div class="vision-mission-item wow fadeInUp">
                            <div class="icon-box">
                                <img src="{{ asset('images/icon-our-vision.svg') }}" alt="">
                            </div>
                            <div class="vision-mission-content">
                                <h3>our vision</h3>
                                <p>Our vision is rooted in the belief that thoughtfully designed spaces can transform lives, enhancing how people feel, work, and connect. We are committed to creating interiors that reflect our clients' unique identities, blending comfort, functionality, and beauty. By combining timeless design with modern innovations, we craft spaces that are visually stunning and practical.</p>
                            </div>
                        </div>
                        <!-- Vision Mission Item End -->
    
                        <!-- Vision Mission Item Start -->
                        <div class="vision-mission-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <img src="{{ asset('images/icon-our-mission.svg') }}" alt="">
                            </div>
                            <div class="vision-mission-content">
                                <h3>our mission</h3>
                                <p>Our mission is to deliver exceptional interior designs that enhance the quality of life by prioritizing comfort, functionality, and aesthetics. We aim to create space that are not only visually appealing but also tailored to meet the specific needs and desires of our client By staying true to design innovation, we ensure that every project reflects the perfect balance between style and purpose.</p>
                            </div>
                        </div>
                        <!-- Vision Mission Item End -->
                    </div>
                    <!-- Vision Mission Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Vision Mission End -->

    <!-- Best Seeling Start -->
     <div class="best-selling">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <!-- Best Seeling Content Start -->
                    <div class="best-selling-content">
                        <!-- Best Seeling Content Image Start -->
                        <div class="best-selling-content-img">
                            <figure class="image-anime reveal">
                                <img src="{{ asset('images/best-selling-img-1.jpg') }}" alt="">
                            </figure>
                        </div>
                        <!-- Best Seeling Content Image End -->

                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">best selling finishes</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">We use materials only from personally <span>verified suppliers</span></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Gloss, matte wood texture, 200+ colors to choose from. Environmentally friendly materials, all certificates are available.</p>
                        </div>
                        <!-- Section Title End -->
                    </div>
                    <!-- Best Seeling Content End -->
                </div>
                <div class="col-lg-6">
                    <!-- Best Seeling Image Start -->
                    <div class="best-selling-iamge">
                        <figure class="image-anime reveal">
                            <img src="{{ asset('images/best-selling-img-2.jpg') }}" alt="">
                        </figure>
                    </div>
                    <!-- Best Seeling Image End -->
                </div>
            </div>
        </div>
     </div>
    <!-- Best Seeling End -->

    <!-- Our Testimonial Start -->
    <div class="our-testimonials">
        <div class="container-fluid">
            <div class="row no-gutters">
                <div class="col-lg-6">
                    <!-- Our Testimonial Image Start -->
                    <div class="our-testimonials-image">
                        <figure class="image-anime">
                            <img src="{{ asset('images/testimonial-img.jpg') }}" alt="">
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
                            <h2 class="text-anime-style-2" data-cursor="-opaque">Trusted by thousand of <span>people & companies.</span></h2>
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

    <!-- Our Faqs Stat -->
    <div class="our-faqs">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <!-- Our Faq Content Start -->
                    <div class="our-faqs-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">asked question</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">{{ $qa->section_title }}</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">{{ $qa->description }}</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- FAQ Accordion Start -->
                        <div class="faq-accordion" id="accordion">
                            @foreach ($answers as $index => $answer)
                                <div class="accordion-item wow fadeInUp" data-wow-delay="{{ $loop->iteration * 0.2 }}s">
                                    <h2 class="accordion-header" id="heading{{ $index }}">
                                        <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" 
                                                type="button" 
                                                data-bs-toggle="collapse" 
                                                data-bs-target="#collapse{{ $index }}" 
                                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}" 
                                                aria-controls="collapse{{ $index }}">
                                            <span>{{ $loop->iteration }}.</span> {{ $answer->question }}
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $index }}" 
                                        class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" 
                                        aria-labelledby="heading{{ $index }}" 
                                        data-bs-parent="#accordion">
                                        <div class="accordion-body">
                                            <p>{{ $answer->answer }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <!-- FAQ Accordion End -->

                       
                    </div>
                    <!-- Our Faq Content End -->
                </div>

                <div class="col-lg-5">
                    <!-- Our Faq Image Start -->
                    <div class="our-faqs-image">
                        <figure class="image-anime reveal">
                            <img src="{{ asset($qa->image) }}" alt="">
                        </figure>
                    </div>
                    <!-- Our Faq Image End -->
                </div>
            </div>
        </div>
     </div>
    <!-- Our Faqs End -->




@endsection