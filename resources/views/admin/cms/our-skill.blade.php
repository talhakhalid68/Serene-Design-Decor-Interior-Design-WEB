@extends('admin.layouts.main')
@section('title') Dashboard | Our Skills Section @endsection

@section('content')

<div class="main-wrapper main-wrapper-1">
    <div class="navbar-bg"></div>
    
    <!-- Main Content -->
    <div class="main-content">
        <section class="section">
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Edit Our Skills Section</h4>
                            </div>

                            <div class="card-body">
                                {{-- Validation Error Messages --}}
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form action="{{ route('cms.our-skills.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    
                                    <!-- Main Title -->
                                    <div class="form-group">
                                        <label>Section Title *</label>
                                        <input name="section_title" type="text" class="form-control" value="{{ old('section_title', $skills->section_title ?? 'Skills that shape your dream home') }}" required>
                                    </div>

                                     <div class="form-group">
                                        <label>Description *</label>
                                        <textarea name="description" class="form-control" rows="3" required>{{ old('description', $skills->description ?? 'Our dedicated team of designers works closely with you to understand your vision and bring it to life with thoughtful attention to detail.') }}</textarea>
                                    </div>

                                    <hr class="my-4">

                                    <!-- Left Section: Skills -->
                                    <h5 class="mb-3">Skills Information</h5>
                                    
                                    <!-- Skill 1 -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">Skill 1</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Skill Name *</label>
                                                <input name="skill_1_name" type="text" class="form-control" value="{{ old('skill_1_name', $skills->skill_1_name ?? 'Space Planning And Layout') }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Percentage *</label>
                                                <div class="input-group">
                                                    <input name="skill_1_percentage" type="number" class="form-control" min="0" max="100" value="{{ old('skill_1_percentage', $skills->skill_1_percentage ?? 95) }}" required>
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </div>
                                                <small class="form-text text-muted">Enter a value between 0 and 100</small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Skill 2 -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">Skill 2</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Skill Name *</label>
                                                <input name="skill_2_name" type="text" class="form-control" value="{{ old('skill_2_name', $skills->skill_2_name ?? 'Project Challenges And Solutions') }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Percentage *</label>
                                                <div class="input-group">
                                                    <input name="skill_2_percentage" type="number" class="form-control" min="0" max="100" value="{{ old('skill_2_percentage', $skills->skill_2_percentage ?? 85) }}" required>
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </div>
                                                <small class="form-text text-muted">Enter a value between 0 and 100</small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Skill 3 -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">Skill 3</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Skill Name *</label>
                                                <input name="skill_3_name" type="text" class="form-control" value="{{ old('skill_3_name', $skills->skill_3_name ?? 'Sustainability And Eco-Friendly Features') }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Percentage *</label>
                                                <div class="input-group">
                                                    <input name="skill_3_percentage" type="number" class="form-control" min="0" max="100" value="{{ old('skill_3_percentage', $skills->skill_3_percentage ?? 75) }}" required>
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </div>
                                                <small class="form-text text-muted">Enter a value between 0 and 100</small>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- <div class="form-group">
                                        <label>Team Description</label>
                                        <textarea name="team_description" class="form-control" rows="3">{{ old('team_description', $skills->team_description ?? 'Our team of skilled professionals brings years of experience and expertise to every project, ensuring exceptional results that exceed expectations.') }}</textarea>
                                    </div> --}}

                                    <hr class="my-4">

                                    <!-- Right Section: Images -->
                                    <h5 class="mb-3">Gallery Images</h5>
                                    
                                    <div class="row">
                                        <!-- Image 1 -->
                                        <div class="col-md-4 mb-4">
                                            <div class="card">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0">Image 1</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="form-group">
                                                        <label>Upload Image *</label>
                                                        <input name="image_1" type="file" class="form-control" {{ isset($skills->image_1) ? '' : 'required' }}>
                                                        @if(isset($skills->image_1))
                                                            <div class="mt-2">
                                                                <img src="{{ asset($skills->image_1) }}" alt="Current Image" class="img-thumbnail" style="max-height: 150px;">
                                                                <small class="d-block">Current: <a href="{{ asset($skills->image_1) }}" target="_blank">View Image</a></small>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Image 2 -->
                                        <div class="col-md-4 mb-4">
                                            <div class="card">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0">Image 2</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="form-group">
                                                        <label>Upload Image *</label>
                                                        <input name="image_2" type="file" class="form-control" {{ isset($skills->image_2) ? '' : 'required' }}>
                                                        @if(isset($skills->image_2))
                                                            <div class="mt-2">
                                                                <img src="{{ asset($skills->image_2) }}" alt="Current Image" class="img-thumbnail" style="max-height: 150px;">
                                                                <small class="d-block">Current: <a href="{{ asset($skills->image_2) }}" target="_blank">View Image</a></small>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Image 3 -->
                                        <div class="col-md-4 mb-4">
                                            <div class="card">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0">Image 3</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="form-group">
                                                        <label>Upload Image *</label>
                                                        <input name="image_3" type="file" class="form-control" {{ isset($skills->image_3) ? '' : 'required' }}>
                                                        @if(isset($skills->image_3))
                                                            <div class="mt-2">
                                                                <img src="{{ asset($skills->image_3) }}" alt="Current Image" class="img-thumbnail" style="max-height: 150px;">
                                                                <small class="d-block">Current: <a href="{{ asset($skills->image_3) }}" target="_blank">View Image</a></small>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-footer text-right">
                                        <button type="submit" class="btn btn-primary">Update Section</button>
                                    </div>
                                </form>
                            </div> <!-- /card-body -->
                        </div> <!-- /card -->
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

@endsection