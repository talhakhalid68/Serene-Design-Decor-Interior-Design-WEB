@extends('admin.layouts.main')
@section('title') Dashboard | About Us Section @endsection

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
                                <h4>Edit About Us Section</h4>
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

                                <form action="{{route('cms.about.update')}}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    
                                    <!-- Left Section -->
                                    <h5 class="mb-3">Left Section (Image & Stats)</h5>
                                    
                                    <div class="form-group">
                                        <label>Design Renderings Image1 *</label>
                                        <input name="left_image" type="file" class="form-control" {{ isset($about->left_image) ? '' : 'required' }}>
                                        @if(isset($about->left_image))
                                            <div class="mt-2">
                                                <img src="{{ asset($about->left_image) }}" alt="Current Image" class="img-thumbnail" style="max-height: 150px;">
                                                <small class="d-block">Current: <a href="{{ asset($about->left_image) }}" target="_blank">View Image</a></small>
                                            </div>
                                        @endif
                                    </div>

                                     <div class="form-group">
                                        <label>Design Renderings Image2 *</label>
                                        <input name="left_image_2" type="file" class="form-control" {{ isset($about->left_image_2) ? '' : 'required' }}>
                                        @if(isset($about->left_image_2))
                                            <div class="mt-2">
                                                <img src="{{ asset($about->left_image_2) }}" alt="Current Image" class="img-thumbnail" style="max-height: 150px;">
                                                <small class="d-block">Current: <a href="{{ asset($about->left_image_2) }}" target="_blank">View Image</a></small>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="form-group">
                                        <label>Experience Stat</label>
                                        <input name="experience_stat" type="text" class="form-control" value="{{ old('experience_stat', $about->experience_stat ?? '15+ Years Of Experience') }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Feedback Stat</label>
                                        <input name="feedback_stat" type="text" class="form-control" value="{{ old('feedback_stat', $about->feedback_stat ?? '95% Positive Feedback') }}" required>
                                    </div>

                                    <hr class="my-4">

                                    <!-- Right Section -->
                                    <h5 class="mb-3">Right Section (Content)</h5>
                                    
                                    <div class="form-group">
                                        <label>Main Title *</label>
                                        <input name="main_title" type="text" class="form-control" value="{{ old('main_title', $about->main_title ?? 'Our passion for design, your vision realized') }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Description *</label>
                                        <textarea name="description" class="form-control" rows="4" required>{{ old('description', $about->description ?? 'Our design philosophy combines creativity with functionality to bring your vision to life. With a team of experienced professionals, we deliver exceptional results tailored to your unique needs.') }}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>Advantage 1 *</label>
                                        <input name="advantage_1" type="text" class="form-control" value="{{ old('advantage_1', $about->advantage_1 ?? 'Creative Expertise') }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Advantage 2 *</label>
                                        <input name="advantage_2" type="text" class="form-control" value="{{ old('advantage_2', $about->advantage_2 ?? 'Client-Centered Approach') }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Contact Person *</label>
                                        <input name="contact_person" type="text" class="form-control" value="{{ old('contact_person', $about->contact_person ?? 'James (Co Founder)') }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Phone Number *</label>
                                        <input name="phone" type="text" class="form-control" value="{{ old('phone', $about->phone ?? '+44 7538 333292') }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Button Text</label>
                                        <input name="button_text" type="text" class="form-control" value="{{ old('button_text', $about->button_text ?? 'Read More') }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Button URL</label>
                                        <input name="button_url" type="text" class="form-control" value="{{ old('button_url', $about->button_url ?? '#') }}">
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