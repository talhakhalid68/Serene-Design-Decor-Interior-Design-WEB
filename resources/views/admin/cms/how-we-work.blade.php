@extends('admin.layouts.main')
@section('title') Dashboard | How We Work Section @endsection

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
                                <h4>Edit How We Work Section</h4>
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

                                <form action="{{route('cms.how.we.work.update')}}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    
                                    <!-- Main Section Title -->
                                    <div class="form-group">
                                        <label>Section Title *</label>
                                        <input name="section_title" type="text" class="form-control" value="{{ old('section_title', $howWeWork->section_title ?? 'From concept to completion in our work') }}" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Section Description</label>
                                        <textarea name="section_description" class="form-control" rows="2">{{ old('section_description', $howWeWork->section_description ?? 'Our comprehensive approach guides you through every stage of the design process, from brainstorming to conceptualization.') }}</textarea>
                                    </div>

                                    
                                    <hr class="my-4">

                                    <!-- Workflow Stages -->
                                    <h5 class="mb-3">Workflow Stages</h5>
                                    
                                    <!-- Stage 1 -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">Stage 1</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Stage Title *</label>
                                                <input name="stage_1_title" type="text" class="form-control" value="{{ old('stage_1_title', $howWeWork->stage_1_title ?? 'Initial Consultation') }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Stage Description *</label>
                                                <textarea name="stage_1_description" class="form-control" rows="3" required>{{ old('stage_1_description', $howWeWork->stage_1_description ?? 'Through one-on-one meetings, we understand your vision and requirements.') }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>Stage Icon</label>
                                                <input name="stage_1_icon" type="file" class="form-control">
                                                @if(isset($howWeWork->stage_1_icon))
                                                    <div class="mt-2">
                                                        <img src="{{ asset($howWeWork->stage_1_icon) }}" alt="Current Icon" class="img-thumbnail" style="max-height: 60px;">
                                                        <small class="d-block">Current: <a href="{{ asset($howWeWork->stage_1_icon) }}" target="_blank">View Icon</a></small>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Stage 2 -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">Stage 2</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Stage Title *</label>
                                                <input name="stage_2_title" type="text" class="form-control" value="{{ old('stage_2_title', $howWeWork->stage_2_title ?? 'Design Planning') }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Stage Description *</label>
                                                <textarea name="stage_2_description" class="form-control" rows="3" required>{{ old('stage_2_description', $howWeWork->stage_2_description ?? 'Select materials, layouts, and furniture and create 3D renderings.') }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>Stage Icon</label>
                                                <input name="stage_2_icon" type="file" class="form-control">
                                                @if(isset($howWeWork->stage_2_icon))
                                                    <div class="mt-2">
                                                        <img src="{{ asset($howWeWork->stage_2_icon) }}" alt="Current Icon" class="img-thumbnail" style="max-height: 60px;">
                                                        <small class="d-block">Current: <a href="{{ asset($howWeWork->stage_2_icon) }}" target="_blank">View Icon</a></small>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Stage 3 -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">Stage 3</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Stage Title *</label>
                                                <input name="stage_3_title" type="text" class="form-control" value="{{ old('stage_3_title', $howWeWork->stage_3_title ?? 'Project Execution') }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Stage Description *</label>
                                                <textarea name="stage_3_description" class="form-control" rows="3" required>{{ old('stage_3_description', $howWeWork->stage_3_description ?? 'Manage and coordinate all aspects of the project according to the design.') }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>Stage Icon</label>
                                                <input name="stage_3_icon" type="file" class="form-control">
                                                @if(isset($howWeWork->stage_3_icon))
                                                    <div class="mt-2">
                                                        <img src="{{ asset($howWeWork->stage_3_icon) }}" alt="Current Icon" class="img-thumbnail" style="max-height: 60px;">
                                                        <small class="d-block">Current: <a href="{{ asset($howWeWork->stage_3_icon) }}" target="_blank">View Icon</a></small>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Stage 4 -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">Stage 4</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Stage Title *</label>
                                                <input name="stage_4_title" type="text" class="form-control" value="{{ old('stage_4_title', $howWeWork->stage_4_title ?? 'Final Review') }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Stage Description *</label>
                                                <textarea name="stage_4_description" class="form-control" rows="3" required>{{ old('stage_4_description', $howWeWork->stage_4_description ?? 'After completion, we conduct a walkthrough of the space with you for final review.') }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>Stage Icon</label>
                                                <input name="stage_4_icon" type="file" class="form-control">
                                                @if(isset($howWeWork->stage_4_icon))
                                                    <div class="mt-2">
                                                        <img src="{{ asset($howWeWork->stage_4_icon) }}" alt="Current Icon" class="img-thumbnail" style="max-height: 60px;">
                                                        <small class="d-block">Current: <a href="{{ asset($howWeWork->stage_4_icon) }}" target="_blank">View Icon</a></small>
                                                    </div>
                                                @endif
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