@extends('admin.layouts.main')
@section('title') Dashboard | Testimonials Section @endsection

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
                                <h4>Edit Testimonials Section</h4>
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

                                <!-- Static Section Form -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">Static Section</h5>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('cms.testimonials.static.update') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Description *</label>
                                                        <textarea name="description" class="form-control" rows="3" required>{{ old('description', $staticSection->description ?? 'Trusted by thousand of people & companies.') }}</textarea>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Right Side Image *</label>
                                                        <input name="image" type="file" class="form-control" {{ isset($staticSection->image) ? '' : 'required' }}>
                                                        @if(isset($staticSection->image))
                                                            <div class="mt-2">
                                                                <img src="{{ asset($staticSection->image) }}" alt="Current Image" class="img-thumbnail" style="max-height: 150px;">
                                                                <small class="d-block">Current: <a href="{{ asset($staticSection->image) }}" target="_blank">View Image</a></small>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="card-footer text-right">
                                                <button type="submit" class="btn btn-primary">Update Static Section</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Testimonials Management -->
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Testimonials Management</h5>
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#testimonialModal">
                                            <i class="fas fa-plus mr-2"></i> Add New Testimonial
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Client</th>
                                                        <th>Comment</th>
                                                        <th>Rating</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($testimonials as $testimonial)
                                                        <tr>
                                                            <td>{{ $testimonial->id }}</td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    @if($testimonial->image)
                                                                        <img src="{{ asset($testimonial->image) }}" alt="{{ $testimonial->name }}" class="img-thumbnail mr-2" style="max-height: 40px; max-width: 40px;">
                                                                    @endif
                                                                    <div>
                                                                        <div>{{ $testimonial->name }}</div>
                                                                        <small class="text-muted">{{ $testimonial->profession }}</small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>{{ Str::limit($testimonial->comment, 50) }}</td>
                                                            <td>
                                                                @for($i = 1; $i <= 5; $i++)
                                                                    @if($i <= $testimonial->rating)
                                                                        <i class="fas fa-star text-warning"></i>
                                                                    @else
                                                                        <i class="far fa-star text-warning"></i>
                                                                    @endif
                                                                @endfor
                                                                ({{ $testimonial->rating }}/5)
                                                            </td>
                                                            <td>
                                                                {{-- <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#testimonialModal" data-id="{{ $testimonial->id }}" data-name="{{ $testimonial->name }}" data-profession="{{ $testimonial->profession }}" data-comment="{{ $testimonial->comment }}" data-rating="{{ $testimonial->rating }}" data-image="{{ $testimonial->image }}">
                                                                    <i class="fas fa-edit"></i> Edit
                                                                </button> --}}
                                                                <form action="{{ route('cms.testimonials.destroy', $testimonial->id) }}" method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this testimonial?')">
                                                                        <i class="fas fa-trash"></i> Delete
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="5" class="text-center">No testimonials found</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- /card-body -->
                        </div> <!-- /card -->
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Testimonial Modal -->
<div class="modal fade" id="testimonialModal" tabindex="-1" role="dialog" aria-labelledby="testimonialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="testimonialModalLabel">Add Testimonial</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="testimonialForm" action="{{ route('cms.testimonials.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="testimonial_id" id="testimonial_id" value="">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="clientName">Client Name *</label>
                                <input name="name" type="text" class="form-control" id="clientName" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="clientProfession">Client Profession *</label>
                                <input name="profession" type="text" class="form-control" id="clientProfession" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="clientRating">Rating *</label>
                                <select name="rating" class="form-control" id="clientRating" required>
                                    <option value="1">1 Star</option>
                                    <option value="2">2 Stars</option>
                                    <option value="3">3 Stars</option>
                                    <option value="4">4 Stars</option>
                                    <option value="5" selected>5 Stars</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="clientImage">Client Image</label>
                                <input name="image" type="file" class="form-control" id="clientImage" accept="image/*">
                                <div id="imagePreview" class="mt-2" style="display: none;">
                                    <img src="" alt="Preview" class="img-thumbnail" style="max-height: 150px;">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="clientComment">Comment *</label>
                        <textarea name="comment" class="form-control" id="clientComment" rows="4" required></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" form="testimonialForm" class="btn btn-primary">Save Testimonial</button>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        // Handle edit button click
        $('#testimonialModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var modal = $(this);
            
            // Check if this is an edit operation
            if (button.data('id')) {
                // Set form to update mode
                modal.find('.modal-title').text('Edit Testimonial');
                
                // Create the update URL with the ID
                var updateUrl = '{{ url('admin/cms/testimonials') }}/' + button.data('id');
                modal.find('#testimonialForm').attr('action', updateUrl);
                
                // Add method spoofing for PUT request
                if (modal.find('#testimonialForm input[name="_method"]').length === 0) {
                    modal.find('#testimonialForm').prepend('<input type="hidden" name="_method" value="PUT">');
                } else {
                    modal.find('#testimonialForm input[name="_method"]').val('PUT');
                }
                
                modal.find('#testimonial_id').val(button.data('id'));
                
                // Populate form fields
                modal.find('#clientName').val(button.data('name'));
                modal.find('#clientProfession').val(button.data('profession'));
                modal.find('#clientComment').val(button.data('comment'));
                modal.find('#clientRating').val(button.data('rating'));
                
                // Show current image if exists
                if (button.data('image')) {
                    modal.find('#imagePreview img').attr('src', '{{ asset('') }}' + button.data('image'));
                    modal.find('#imagePreview').show();
                } else {
                    modal.find('#imagePreview').hide();
                }
            } else {
                // Reset form for new testimonial
                modal.find('.modal-title').text('Add New Testimonial');
                modal.find('#testimonialForm').attr('action', '{{ route('cms.testimonials.store') }}');
                
                // Remove method spoofing if exists
                modal.find('#testimonialForm input[name="_method"]').remove();
                
                modal.find('#testimonialForm')[0].reset();
                modal.find('#imagePreview').hide();
            }
        });
        
        // Handle image preview
        $('#clientImage').change(function() {
            var input = this;
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                
                reader.onload = function(e) {
                    $('#imagePreview img').attr('src', e.target.result);
                    $('#imagePreview').show();
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        });
        
        // Reset form when modal is closed
        $('#testimonialModal').on('hidden.bs.modal', function () {
            $('#testimonialForm')[0].reset();
            $('#imagePreview').hide();
        });
    });
</script>
@endsection


