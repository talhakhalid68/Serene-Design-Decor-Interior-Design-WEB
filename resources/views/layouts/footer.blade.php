@php
    $settings = \App\Models\Setting::first();
    $categories = \App\Models\ServiceCategory::where('is_delete',0)->get();
@endphp



<!-- Footer Start -->
<footer class="main-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Footer Header Start -->
                <div class="footer-header">
                    <div class="row align-items-center">  
                        <div class="col-md-6">
                            <!-- Footer Logo Start -->
                            <div class="footer-logo">
                                <img src="{{ asset($settings->footer_logo) }}" alt="" style="height: 70px; width: auto; object-fit: contain;">
                            </div>
                            <!-- Footer Logo End -->
                        </div>

                        <div class="col-md-6">
                            <!-- Footer Social Link Start -->
                            <div class="footer-social-links">
                                <div class="footer-social-link-title">
                                    <h3>follow our socials</h3>
                                </div>
                                <ul>
                                    <li><a href="{{ $settings->facebook }}"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="{{ $settings->x }}"><i class="fa-brands fa-x-twitter"></i></a></li>
                                    <li><a href="{{ $settings->instagram }}"><i class="fa-brands fa-instagram"></i></a></li>
                                </ul>
                            </div>
                            <!-- Footer Social Link End -->
                        </div>
                    </div>
                </div>
                <!-- Footer Header End -->
            </div>

            <div class="col-lg-3 col-md-6">
                <!-- Footer Links Start -->
                <div class="footer-links">
                    <h3>information</h3>
                    <ul>
                        <li><a href="{{ url('about') }}">about our company</a></li>
                        <li><a href="{{ url('services') }}">view our service</a></li>
                        {{-- <li><a href="{{ url('blog') }}">read our blog</a></li> --}}
                        <li><a href="{{ url('projects') }}">our latest projects</a></li>
                    </ul>
                </div>
                <!-- Footer Links End -->
            </div>

            <div class="col-lg-3 col-md-6">
                <!-- Footer Links Start -->
                <div class="footer-links">
                    <h3>Services</h3>
                    <ul>
                         @foreach ($categories as $category)
                        <li><a href="{{ route('project.category', $category->id) }}">{{ $category->name }}</a></li>
                         @endforeach
                      
                    </ul>
                </div>
                <!-- Footer Links End -->
            </div>

            <div class="col-lg-3 col-md-6">
                <!-- Footer Contact Box Start -->
                <div class="footer-contact-box footer-links">
                    <h3>contact us</h3>
                    <!-- Footer Contact Item Start -->
                    <div class="footer-contact-item">
                        <div class="icon-box">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div class="footer-contact-content">
                            <p>{{ $settings->phone }}</p>
                        </div>
                    </div>
                    <!-- Footer Contact Item End -->

                    <!-- Footer Contact Item Start -->
                    <div class="footer-contact-item">
                        <div class="icon-box">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="footer-contact-content">
                            <p>{{ $settings->email }}</p>
                        </div>
                    </div>
                    <!-- Footer Contact Item End -->

                    <!-- Footer Contact Item Start -->
                    <div class="footer-contact-item">
                        <div class="icon-box">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="footer-contact-content">
                            <p>{{ $settings->address }}</p>
                        </div>
                    </div>
                    <!-- Footer Contact Item End -->
                </div>
                <!-- Footer Contact Box End -->
            </div>

            <div class="col-lg-3 col-md-6">
                <!-- Footer Newsletter Form Start -->
                <div class="footer-latest-news footer-links">
                    <h3>get the latest trending news</h3>
                    
                    <div class="footer-newsletter-form">
                        <p>Your Dream Space Starts Here Get Exclusive Design Straight Your Inbox!</p>

                        <form id="newslettersForm" action="#" method="POST">
                            @csrf
                            <div class="form-group">
                                <input type="email" name="email" class="form-control" id="mail" placeholder="Enter your email" required>
                                <button type="submit"><i class="fa-solid fa-arrow-right-long"></i> </button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- Footer Newsletter Form End -->
            </div>
        </div>

        <!-- Footer Copyright Section Start -->
        <div class="footer-copyright">
            <div class="row">
                <div class="col-md-12">
                    <!-- Footer Copyright Start -->
                    <div class="footer-copyright-text">
                        <p>Copyright &copy; {{ date('Y') }} All Rights Reserved.</p>
                    </div>
                    <!-- Footer Copyright End -->
                </div>
            </div>
        </div>
        <!-- Footer Copyright Section End -->
    </div>
</footer>
<!-- Footer End -->