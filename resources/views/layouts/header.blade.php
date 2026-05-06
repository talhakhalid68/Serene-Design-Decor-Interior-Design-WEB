@php
    $settings = \App\Models\Setting::first();
@endphp


<!-- Header Start -->
<header class="main-header">
    <div class="header-sticky">
        <nav class="container">
            <div class="navbar navbar-expand-lg">
                <!-- Logo Start -->
                <a class="navbar-brand" href="{{ url('/') }}">
                    <img src="{{ asset($settings->site_logo) }}" alt="Logo" style="height: 50px; width: auto; object-fit: contain;">
                </a>
                <!-- Logo End -->

                <!-- Main Menu Start -->
                <div class="collapse navbar-collapse main-menu">
                    <div class="nav-menu-wrapper">
                        <ul class="navbar-nav mr-auto" id="menu">
                            <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ url('about') }}">About Us</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ url('services') }}">Services</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ url('projects') }}">Projects</a></li>
                            {{-- <li class="nav-item"><a class="nav-link" href="{{ url('blog') }}">Blog</a></li> --}}
                            <li class="nav-item"><a class="nav-link" href="{{ url('contact') }}">Contact Us</a></li>
                        </ul>
                    </div>
                    <!-- Header Btn Start -->
                    <div class="header-btn d-inline-flex">
                        <a href="{{ url('contact') }}" class="btn-default">get in touch</a>
                    </div>
                    <!-- Header Btn End -->
                </div>
                <!-- Main Menu End -->
                <div class="navbar-toggle"></div>
            </div>
        </nav>
        <div class="responsive-menu"></div>
    </div>
</header>
<!-- Header End -->