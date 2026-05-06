@extends('admin.layouts.main')
@section('title') Dashboard | Why Choose Us Section @endsection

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
                                <h4>Edit Why Choose Us Section</h4>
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

                                <form action="{{route('cms.why.choose.us.update')}}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    
                                    <!-- Main Title -->
                                    <div class="form-group">
                                        <label>Main Title *</label>
                                        <input name="main_title" type="text" class="form-control" value="{{ old('main_title', $whyChooseUs->main_title ?? 'A behind the scenes look at our agency') }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Description</label>
                                        <textarea name="description" class="form-control" required>{{ old('description', $whyChooseUs->description ?? '') }}</textarea>
                                    </div>

                                    <hr class="my-4">

                                    <!-- Services Section -->
                                    <h5 class="mb-3">Services</h5>
                                    
                                    <!-- Service 1 -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">Service 1</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Service Title *</label>
                                                <input name="service_1_title" type="text" class="form-control" value="{{ old('service_1_title', $whyChooseUs->service_1_title ?? 'Tailored Design Solutions') }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Service Description *</label>
                                                <textarea name="service_1_description" class="form-control" rows="3" required>{{ old('service_1_description', $whyChooseUs->service_1_description ?? 'We create custom designs that reflect your unique style and meet your specific requirements.') }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Service 2 -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">Service 2</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Service Title *</label>
                                                <input name="service_2_title" type="text" class="form-control" value="{{ old('service_2_title', $whyChooseUs->service_2_title ?? 'Seamless Project Management') }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Service Description *</label>
                                                <textarea name="service_2_description" class="form-control" rows="3" required>{{ old('service_2_description', $whyChooseUs->service_2_description ?? 'From concept to completion, our streamlined process ensures your project stays on schedule and within budget.') }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Service 3 -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">Service 3</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Service Title *</label>
                                                <input name="service_3_title" type="text" class="form-control" value="{{ old('service_3_title', $whyChooseUs->service_3_title ?? 'Client-Centered Collaboration') }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Service Description *</label>
                                                <textarea name="service_3_description" class="form-control" rows="3" required>{{ old('service_3_description', $whyChooseUs->service_3_description ?? 'We believe in working closely with our clients throughout the design process, ensuring your vision is realized.') }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <hr class="my-4">

                                    <!-- Images Section -->
                                    <h5 class="mb-3">Gallery Images</h5>
                                    
                                    <div class="row">
                                        <!-- Image 1 -->
                                        <div class="col-md-6 mb-4">
                                            <div class="card">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0">Image 1</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="form-group">
                                                        <label>Upload Image *</label>
                                                        <input name="image_1" type="file" class="form-control" {{ isset($whyChooseUs->image_1) ? '' : 'required' }}>
                                                        @if(isset($whyChooseUs->image_1))
                                                            <div class="mt-2">
                                                                <img src="{{ asset($whyChooseUs->image_1) }}" alt="Current Image" class="img-thumbnail" style="max-height: 150px;">
                                                                <small class="d-block">Current: <a href="{{ asset($whyChooseUs->image_1) }}" target="_blank">View Image</a></small>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Image 2 -->
                                        <div class="col-md-6 mb-4">
                                            <div class="card">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0">Image 2</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="form-group">
                                                        <label>Upload Image *</label>
                                                        <input name="image_2" type="file" class="form-control" {{ isset($whyChooseUs->image_2) ? '' : 'required' }}>
                                                        @if(isset($whyChooseUs->image_2))
                                                            <div class="mt-2">
                                                                <img src="{{ asset($whyChooseUs->image_2) }}" alt="Current Image" class="img-thumbnail" style="max-height: 150px;">
                                                                <small class="d-block">Current: <a href="{{ asset($whyChooseUs->image_2) }}" target="_blank">View Image</a></small>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Image 3 -->
                                        <div class="col-md-6 mb-4">
                                            <div class="card">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0">Image 3</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="form-group">
                                                        <label>Upload Image *</label>
                                                        <input name="image_3" type="file" class="form-control" {{ isset($whyChooseUs->image_3) ? '' : 'required' }}>
                                                        @if(isset($whyChooseUs->image_3))
                                                            <div class="mt-2">
                                                                <img src="{{ asset($whyChooseUs->image_3) }}" alt="Current Image" class="img-thumbnail" style="max-height: 150px;">
                                                                <small class="d-block">Current: <a href="{{ asset($whyChooseUs->image_3) }}" target="_blank">View Image</a></small>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Image 4 -->
                                        <div class="col-md-6 mb-4">
                                            <div class="card">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0">Image 4</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="form-group">
                                                        <label>Upload Image *</label>
                                                        <input name="image_4" type="file" class="form-control" {{ isset($whyChooseUs->image_4) ? '' : 'required' }}>
                                                        @if(isset($whyChooseUs->image_4))
                                                            <div class="mt-2">
                                                                <img src="{{ asset($whyChooseUs->image_4) }}" alt="Current Image" class="img-thumbnail" style="max-height: 150px;">
                                                                <small class="d-block">Current: <a href="{{ asset($whyChooseUs->image_4) }}" target="_blank">View Image</a></small>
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