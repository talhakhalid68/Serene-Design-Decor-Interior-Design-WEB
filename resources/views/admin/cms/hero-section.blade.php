@extends('admin.layouts.main')
@section('title') Dashboard | Hero Section @endsection

@section('content')

<div class="main-wrapper main-wrapper-1">
    <div class="navbar-bg"></div>


        <!-- Main Content -->
            <div class="main-content">
                <section class="section">
                    <div class="section-body">
                        <div class="row">
                            <div class="col-12 ">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Edit Hero Section</h4>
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

                                       <form action="{{ route('cms.hero.update') }}" method="POST" enctype="multipart/form-data">
                                            @csrf

                                            <div class="form-group">
                                                <label>Title 1</label>
                                                <input name="title_1" type="text" class="form-control" value="{{ old('title_1', $hero->title_1 ?? '') }}" required>
                                            </div>

                                            <div class="form-group">
                                                <label>Title 2</label>
                                                <input name="title_2" type="text" class="form-control" value="{{ old('title_2', $hero->title_2 ?? '') }}" required>
                                            </div>

                                            <div class="form-group">
                                                <label>Description</label>
                                                <textarea name="description" class="form-control" required>{{ old('description', $hero->description ?? '') }}</textarea>
                                            </div>

                                            <div class="form-group">
                                                <label>Video *</label>
                                                <input name="video" type="file" class="form-control" {{ isset($hero->video) ? '' : 'required' }}>
                                                @if(isset($hero->video))
                                                    <small>Current: <a href="{{ asset($hero->video) }}" target="_blank">View Video</a></small>
                                                @endif
                                            </div>

                                            <div class="form-group">
                                                <label>Button 1 Title</label>
                                                <input name="btn_1" type="text" class="form-control" value="{{ old('btn_1', $hero->btn_1 ?? '') }}">
                                            </div>

                                            <div class="form-group">
                                                <label>Button 1 URL</label>
                                                <input name="btn_1_url" type="text" class="form-control" value="{{ old('btn_1_url', $hero->btn_1_url ?? '') }}">
                                            </div>

                                            <div class="form-group">
                                                <label>Button 2 Title</label>
                                                <input name="btn_2" type="text" class="form-control" value="{{ old('btn_2', $hero->btn_2 ?? '') }}">
                                            </div>

                                            <div class="form-group">
                                                <label>Button 2 URL</label>
                                                <input name="btn_2_url" type="text" class="form-control" value="{{ old('btn_2_url', $hero->btn_2_url ?? '') }}">
                                            </div>

                                            <div class="card-footer text-right">
                                                <button type="submit" class="btn btn-primary">Update</button>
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
</div>

@endsection


