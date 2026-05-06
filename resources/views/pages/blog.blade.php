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
                    <h1 class="text-anime-style-2" data-cursor="-opaque">Our blog</h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}">home /</a></li>
                            <li class="breadcrumb-item active" aria-current="page">blog</li>
                        </ol>
                    </nav>
                </div>
                <!-- Page Header Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Our Blog Section Start -->
<div class="page-blog">
    <div class="container">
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
                <!-- Page Pagination Start -->
                <div class="page-pagination wow fadeInUp" data-wow-delay="1.2s">
                    {{ $blogs->links('pagination::bootstrap-4') }}
                </div>
                <!-- Page Pagination End -->
            </div>
        </div>
    </div>
</div>
<!-- Our Blog Section End -->

@endsection
