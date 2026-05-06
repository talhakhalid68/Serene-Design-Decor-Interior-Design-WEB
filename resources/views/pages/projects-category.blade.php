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
						<h1 class="text-anime-style-2" data-cursor="-opaque">Our projects</h1>
						<nav class="wow fadeInUp">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="{{route('home')}}">home /</a></li>
								<li class="breadcrumb-item active" aria-current="page">our projects</li>
							</ol>
						</nav>
					</div>
					<!-- Page Header Box End -->
				</div>
			</div>
		</div>
	</div>
	<!-- Page Header End -->

    <!-- Our Project Start -->
    <div class="page-project">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Our Project Nav start -->
                    <div class="our-Project-nav wow fadeInUp">
                        <ul>
                            
                                <li>
                                    <a href="#" class="active-btn" data-filter=".cat-{{ $cat->id }}">
                                        {{ $cat->name }}
                                    </a>
                                </li>
                          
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

<script>
$(document).ready(function() {
    var $grid = $('.project-item-boxes').isotope({
        itemSelector: '.project-item-box',
        layoutMode: 'fitRows'
    });

    $('.our-Project-nav a').on('click', function(e) {
        e.preventDefault();
        $('.our-Project-nav a').removeClass('active-btn');
        $(this).addClass('active-btn');
        var filterValue = $(this).attr('data-filter');
        $grid.isotope({ filter: filterValue });
    });
});
</script>



@endsection