@extends('layouts.master')

@section('seo')
    <meta name="description" content="{{ $service->meta_description ?? '' }}">
 <meta name="keywords" content="{{ $service->meta_keywords ?? 'interior design, home decor, commercial design, residential design' }}">
    <title>{{ $service->meta_title ?? 'SERENE Design & Decor - Interior Design & Decoration' }}</title>
@endsection

@section('content')
 


    <!-- Page Header Start -->
	<div class="page-header parallaxie">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<!-- Page Header Box Start -->
					<div class="page-header-box">
						<h1 class="text-anime-style-2" data-cursor="-opaque">{{ $service->title }}</h1>
						<nav class="wow fadeInUp">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="{{route('home')}}">home /</a></li>
								<li class="breadcrumb-item"><a href="{{route('services')}}">services</a></li>
								<li class="breadcrumb-item active" aria-current="page">{{$service->category->name}}</li>
							</ol>
						</nav>
					</div>
					<!-- Page Header Box End -->
				</div>
			</div>
		</div>
	</div>
	<!-- Page Header End -->

    <!-- Page Service Single Start -->
    <div class="page-service-single">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <!-- Service Sidebar Start -->
                    <div class="service-sidebar">
                        <!-- Service Category List Start -->
                        <div class="service-catagery-list wow fadeInUp">
                            <h3>services category</h3>
                            <ul>
                                 @foreach ($categories as $category)
                                    <li><a href="{{ route('project.category', $category->id) }}">{{ $category->name }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                        <!-- Service Category List End -->

                        <!-- Sidebar CTA Box Start -->
                        <div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.2s">
                            <!-- Sidebar CTA Image Start -->
                            <div class="sidebar-cta-image">
                                <div class="image-anime">
                                    <img src="{{ asset('images/sidebar-cta-img.jpg') }}" alt="">
                                </div>
                            </div>
                            <!-- Sidebar CTA Image End -->

                            <!-- Sidebar CTA Body Start -->
                            <div class="sidebar-cta-Body">
                                <!-- Sidebar CTA Content Start -->
                                <div class="sidebar-cta-content">
                                    <h3>how can we help</h3>
                                    <p>If you need any helps, please feel free to contact us.</p>
                                </div>
                                <!-- Sidebar CTA Content End -->

                                <!-- Sidebar CTA Contact Start -->
                                <div class="sidebar-cta-contact">
                                    <!-- Sidebar CTA Contact Item Start -->
                                    <div class="sidebar-cta-contact-item">
                                        <div class="icon-box">
                                            <img src="{{ asset('images/icon-phone.svg') }}" alt="">
                                        </div>
                                        <div class="cta-contact-item-content">
                                            <p>{{ $settings->phone }}</p>
                                        </div>
                                    </div>
                                    <!-- Sidebar CTA Contact Item Start -->

                                    <!-- Sidebar CTA Contact Item Start -->
                                    <div class="sidebar-cta-contact-item">
                                        <div class="icon-box">
                                            <img src="{{ asset('images/icon-mail.svg') }}" alt="">
                                        </div>
                                        <div class="cta-contact-item-content">
                                            <p>{{ $settings->email }}</p>
                                        </div>
                                    </div>
                                    <!-- Sidebar CTA Contact Item Start -->
                                </div>
                                <!-- Sidebar CTA Contact End -->
                            </div>
                            <!-- Sidebar CTA Body End -->
                        </div>
                        <!-- Sidebar CTA Box End -->
                    </div>
                    <!-- Service Sidebar End -->
                </div>

                <div class="col-lg-8">
                    <!-- Service Single Content Start -->
                    <div class="service-single-content">
                        <!-- Service Feature Image Start -->
                        <div class="service-feature-image">
                            <figure class="image-anime reveal">
                                <img src="{{ asset($service->image) }}" alt="">
                            </figure>
                        </div>
                        <!-- Service Feature Image End -->

                        <!-- Secvice Entry Start -->
                        <div class="service-entry">
                             {!! $service->content !!}
                        </div>
                        <!-- Secvice Entry End -->

                        <!-- Why Choose Content Start -->
                        <div class="why-choose-content service-single-why-choose">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h3 class="wow fadeInUp">why choose us</h3>
                                <h2 class="text-anime-style-2" data-cursor="-opaque">A behind the scenes look at <span>our agency</span></h2>
                                <p class="wow fadeInUp" data-wow-delay="0.2s">From concept to completion, discover how we bring your vision to life with innovation, collaboration, and expert craftsmanship.</p>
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

                        <!-- Service Single Faq Start -->
                        <div class="service-single-faq">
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
                        <!-- Service Single Faq End -->
                    </div>
                    <!-- Service Single Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Service Single End -->

@endsection