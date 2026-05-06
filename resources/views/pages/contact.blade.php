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
						<h1 class="text-anime-style-2" data-cursor="-opaque">Conatct us</h1>
						<nav class="wow fadeInUp">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="{{ url('/') }}">home /</a></li>
								<li class="breadcrumb-item active" aria-current="page">conatct us</li>
							</ol>
						</nav>
					</div>
					<!-- Page Header Box End -->
				</div>
			</div>
		</div>
	</div>
	<!-- Page Header End -->

    <!-- Page Contact Us Start -->
    <div class="page-contact-us">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <!-- Contact Us Image Start -->
                    <div class="contact-us-image">
                        <figure class="image-anime reveal">
                            <img src="{{ asset('images/contact-us-image.jpg') }}" alt="">
                        </figure>
                    </div>
                    <!-- Contact Us Image End -->
                </div>
                
                <div class="col-lg-6">
                    <!-- Contact Us Form Start -->
                    <div class="contact-us-form">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">contact form</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">We would love to hear <span>from you</span></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Your email address will not be published. Required fields are marked *</p>
                        </div>
                        <!-- Section Title End -->

           
                        <!-- Contact Form Start -->
                        <div class="contact-form">
                          <form id="contactForm" action="{{ route('contact.store') }}" method="POST" class="wow fadeInUp" data-wow-delay="0.4s">
                                @csrf
                                <div class="row">
                                    <div class="form-group col-md-6 mb-4">
                                        <input type="text" name="name" class="form-control" placeholder="Name*" required>
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <input type="email" name="email" class="form-control" placeholder="Email Address*" required>
                                    </div>

                                    <div class="form-group col-md-12 mb-4">
                                        <input type="text" name="phone" class="form-control" placeholder="Your Phone">
                                    </div>

                                    <div class="form-group col-md-12 mb-5">
                                        <textarea name="message" class="form-control" rows="4" placeholder="Your Message"></textarea>
                                    </div>

                                    <div class="col-md-12">
                                        <button type="submit" class="btn-default">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- Contact Form End -->

                      
                    </div>
                    <!-- Contact Us Form End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Contact Us End -->

    <!-- Google Map Section Start -->
    <div class="google-map">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Our contact</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">Get in touch with us</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">Get in touch to discuss your employee wellbeing needs today. Please give us a call, drop us an email or fill out the contact form and we'll get back to you.</p>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-lg-12">
                    <!-- Google Map IFrame Start -->
                    <div class="google-map-iframe">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d96737.10562045308!2d-74.08535042841811!3d40.739265258395164!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sin!4v1703158537552!5m2!1sen!2sin" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <!-- Google Map IFrame End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Contact Info Box Start -->
                    <div class="contact-info-box">
                        <!-- Conatct Info Item Start -->
                        <div class="contact-info-item wow fadeInUp">
                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <!-- Icon Box End -->

                            <!-- Contact Info Content Start -->
                            <div class="contact-info-content">
                                <h3>phone number</h3>
                                <p>{{ $settings->phone }}</p>                             
                            </div>
                            <!-- Contact Info Content End -->
                        </div>
                        <!-- Conatct Info Item End -->

                        <!-- Conatct Info Item Start -->
                        <div class="contact-info-item wow fadeInUp" data-wow-delay="0.2s">
                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <i class="fa-regular fa-envelope"></i>
                            </div>
                            <!-- Icon Box End -->

                            <!-- Contact Info Content Start -->
                            <div class="contact-info-content">
                                <h3>e-mail support</h3>
                                <p>{{ $settings->email }}</p>
                            </div>
                            <!-- Contact Info Content End -->
                        </div>
                        <!-- Conatct Info Item End -->

                        <!-- Conatct Info Item Start -->
                        <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <i class="fa-solid fa-house"></i>
                            </div>
                            <!-- Icon Box End -->

                            <!-- Contact Info Content Start -->
                            <div class="contact-info-content">
                                <h3>headquarter</h3>
                                <p>{{ $settings->address }}</p>
                            </div>
                            <!-- Contact Info Content End -->
                        </div>
                        <!-- Conatct Info Item End -->
                    </div>
                    <!-- Contact Info Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Google Map Section End -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    $('#contactForm').on('submit', function(e) {
        e.preventDefault();

        let form = $(this);
        let submitBtn = form.find('button[type="submit"]');
        let formData = form.serialize();

        // Disable the button to prevent multiple clicks
        submitBtn.prop('disabled', true).text('Sending...');

        $.ajax({
            url: "{{ route('contact.store') }}",
            type: "POST",
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('input[name="_token"]').val()
            },
            success: function(response) {
                alert(response.message);
                form[0].reset();
            },
            error: function(xhr) {
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    let errors = Object.values(xhr.responseJSON.errors).flat().join("\n");
                    alert(errors);
                } else {
                    alert('Please check the form and try again.');
                }
            },
            complete: function() {
                // Re-enable the button after response
                submitBtn.prop('disabled', false).text('Submit');
            }
        });
    });
});
</script>




@endsection