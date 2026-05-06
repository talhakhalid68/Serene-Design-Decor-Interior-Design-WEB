@extends('admin.layouts.main')
@section('title') Dashboard | Projects @endsection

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
                                    <h4>Edit Project</h4>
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

                               <form action="{{ route('project.update', $service->id) }}" method="POST" enctype="multipart/form-data">
                                   @csrf

                                        <div class="form-group">
                                            <label>Service Title *</label>
                                            <input name="title" type="text" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $service->title) }}" required>
                                            @error('title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label>Slug</label>
                                            <input name="slug" type="text" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $service->slug) }}" readonly>
                                            @error('slug')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label>Category *</label>
                                            <select name="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                                                <option value="">Select Category</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}" {{ old('category_id', $service->category_id) == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('category_id')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label>Short Description *</label>
                                            <textarea name="description" required class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $service->description) }}</textarea>
                                            @error('description')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label>Current Image</label><br>
                                            @if ($service->image)
                                                <img src="{{ asset($service->image) }}" alt="Service Image" width="120" class="img-thumbnail mb-2">
                                            @else
                                                <p>No image uploaded.</p>
                                            @endif
                                        </div>

                                        <div class="form-group">
                                            <label>Replace Image</label>
                                            <input name="image" type="file" class="form-control @error('image') is-invalid @enderror">
                                            @error('image')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label>Meta Title</label>
                                            <input name="meta_title" type="text" class="form-control @error('meta_title') is-invalid @enderror" value="{{ old('meta_title', $service->meta_title) }}">
                                            @error('meta_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label>Meta Description</label>
                                            <textarea name="meta_description" class="form-control @error('meta_description') is-invalid @enderror" rows="2">{{ old('meta_description', $service->meta_description) }}</textarea>
                                            @error('meta_description')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label>Meta Keywords</label>
                                            <input name="meta_keywords" type="text" class="form-control @error('meta_keywords') is-invalid @enderror" value="{{ old('meta_keywords', $service->meta_keywords) }}" placeholder="e.g. web, app, design">
                                            @error('meta_keywords')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label>Status *</label>
                                            <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                                                <option value="">Select</option>
                                                <option value="1" {{ old('status', $service->status) == '1' ? 'selected' : '' }}>Active</option>
                                                <option value="0" {{ old('status', $service->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                            @error('status')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label>Content</label>
                                            <textarea name="content" class="form-control ck-editor @error('content') is-invalid @enderror">{{ old('content', $service->content) }}</textarea>
                                            @error('content')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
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
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const titleInput = document.querySelector('input[name="title"]');
        const slugInput = document.querySelector('input[name="slug"]');

        if (titleInput && slugInput) {
            titleInput.addEventListener('input', function () {
                const slug = titleInput.value
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-') // Replace non-alphanumeric with -
                    .replace(/^-+|-+$/g, '');    // Trim - from start/end
                slugInput.value = slug;
            });
        }
    });
</script>

<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll('.ck-editor').forEach((textarea) => {
            ClassicEditor
                .create(textarea, {
                    ckfinder: {
                        uploadUrl: "{{ route('ckeditor.upload') }}?_token={{ csrf_token() }}"
                    }
                })
                .catch(error => {
                    console.error(error);
                });
        });
    });
</script>
@endsection


