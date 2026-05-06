@extends('admin.layouts.main')
@section('title') Dashboard | Site Settings @endsection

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
                                <h4>Site Settings</h4>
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

                                @if(session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                <form action="{{route('admin.settings.update')}}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    
                                    <!-- Site Logo Section -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h5 class="mb-0">Site Logos</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Site Logo *</label>
                                                        <input name="site_logo" type="file" class="form-control" {{ isset($settings->site_logo) ? '' : 'required' }}>
                                                        @if(isset($settings->site_logo))
                                                            <div class="mt-2">
                                                                <img src="{{ asset($settings->site_logo) }}" alt="Site Logo" class="img-thumbnail" style="max-height: 100px;">
                                                                <small class="d-block">Current: <a href="{{ asset($settings->site_logo) }}" target="_blank">View Logo</a></small>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Footer Logo *</label>
                                                        <input name="footer_logo" type="file" class="form-control" {{ isset($settings->footer_logo) ? '' : 'required' }}>
                                                        @if(isset($settings->footer_logo))
                                                            <div class="mt-2">
                                                                <img src="{{ asset($settings->footer_logo) }}" alt="Footer Logo" class="img-thumbnail" style="max-height: 100px;">
                                                                <small class="d-block">Current: <a href="{{ asset($settings->footer_logo) }}" target="_blank">View Logo</a></small>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Contact Information Section -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h5 class="mb-0">Contact Information</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Phone Number *</label>
                                                        <input name="phone" type="text" class="form-control" value="{{ old('phone', $settings->phone ?? '') }}" required>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Email Address *</label>
                                                        <input name="email" type="email" class="form-control" value="{{ old('email', $settings->email ?? '') }}" required>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label>Address *</label>
                                                <textarea name="address" class="form-control" rows="3" required>{{ old('address', $settings->address ?? '') }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Social Media Links Section -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h5 class="mb-0">Social Media Links</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Facebook URL</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text"><i class="fab fa-facebook-f"></i></span>
                                                            </div>
                                                            <input name="facebook" type="text" class="form-control" value="{{ old('facebook', $settings->facebook ?? '') }}" placeholder="https://facebook.com/yourpage">
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>X (Twitter) URL</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text"><i class="fab fa-x-twitter"></i></span>
                                                            </div>
                                                            <input name="x" type="text" class="form-control" value="{{ old('x', $settings->x ?? '') }}" placeholder="https://x.com/yourprofile">
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Instagram URL</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text"><i class="fab fa-instagram"></i></span>
                                                            </div>
                                                            <input name="instagram" type="text" class="form-control" value="{{ old('instagram', $settings->instagram ?? '') }}" placeholder="https://instagram.com/yourprofile">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-footer text-right">
                                        <button type="submit" class="btn btn-primary">Update Settings</button>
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