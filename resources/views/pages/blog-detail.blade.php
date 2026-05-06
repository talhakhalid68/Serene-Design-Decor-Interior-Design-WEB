@extends('layouts.master')

@section('seo')
    <meta name="description" content="{{ $Seo->description ?? '' }}">
    <meta name="keywords" content="interior design, home decor, commercial design, residential design">
    <title>{{ $Seo->title ?? 'SERENE Design & Decor - Interior Design & Decoration' }}</title>
@endsection

@section('content')
 
 <!-- Page Header Start -->
	<div class="page-header parallaxie">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<!-- Page Header Box Start -->
					<div class="page-header-box">
						<h1 class="text-anime-style-2" data-cursor="-opaque">{{ $blog->title }}</h1>
						<nav class="wow fadeInUp">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="{{ url('/') }}">home /</a></li>
								<li class="breadcrumb-item"><a href="{{route('blog')}}">blog</a></li>
								<li class="breadcrumb-item active" aria-current="page">{{ $blog->title }}</li>
							</ol>
						</nav>
					</div>
					<!-- Page Header Box End -->
				</div>
			</div>
		</div>
	</div>
	<!-- Page Header End -->

    <!-- Page Single Post Start -->
    <div class="page-single-post">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Post Featured Image Start -->
                    <div class="post-image">
                        <figure class="image-anime reveal">
                            <img src="{{ asset($blog->image) }}" alt="">
                        </figure>
                    </div>
                    <!-- Post Featured Image Start -->

                    <!-- Post Single Content Start -->
                    <div class="post-content">
                        <!-- Post Entry Start -->
                        <div class="post-entry">
                            {!! $blog->content !!}
                        </div>
                        <!-- Post Entry End -->

                       
                        <!-- Post Tag Links End -->
                    </div>
                    <!-- Post Single Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Single Post End -->

@endsection