@extends('admin.layouts.main')
@section('title') Dashboard | FAQS Section @endsection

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
                                <h4>Edit FAQS Section</h4>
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
                                        <form action="{{ route('cms.qa.update') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                 <div class="form-group">
                                                    <label>Section Title *</label>
                                                    <input name="section_title" type="text" class="form-control" value="{{ old('section_title', $qa->section_title ?? 'Have your any question look here now') }}" required>
                                                </div>
                                                 </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Description *</label>
                                                        <textarea name="description" class="form-control" rows="3" required>{{ old('description', $qa->description ?? 'Nostra turma dedicata consilium arctius operatur ut visionem tuam intelligat et eam ad vitam adducat cum magna cura in singula.') }}</textarea>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Right Side Image *</label>
                                                        <input name="image" type="file" class="form-control" {{ isset($staticSection->image) ? '' : 'required' }}>
                                                        @if(isset($qa->image))
                                                            <div class="mt-2">
                                                                <img src="{{ asset($qa->image) }}" alt="Current Image" class="img-thumbnail" style="max-height: 150px;">
                                                                <small class="d-block">Current: <a href="{{ asset($qa->image) }}" target="_blank">View Image</a></small>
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
                                        <h5 class="mb-0">FAQS Management</h5>
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#testimonialModal">
                                            <i class="fas fa-plus mr-2"></i> Add New QA
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Question</th>
                                                        <th>Answer</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $count=1;
                                                    @endphp
                                                    @foreach ($answers as $answer)

                                                    
                                                        <tr>
                                                            <td>{{ $count }}</td>
                                                            
                                                            <td>{{ Str::limit($answer->question, 50) }}</td>
                                                             <td>{{ Str::limit($answer->answer, 50) }}</td>
                                                           
                                                            <td>
                                                                
                                                                <form action="{{ route('cms.qa.destroy', $answer->id) }}" method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this Qa?')">
                                                                        <i class="fas fa-trash"></i> Delete
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                        @php
                                                        $count++;
                                                    @endphp
                                                   @endforeach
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
                <h5 class="modal-title" id="testimonialModalLabel">Add Qa</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="testimonialForm" action="{{ route('cms.qa.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                         <div class="row">
                           <div class="col-md-12">
                                <div class="form-group">
                                    <label for="clientName">Question *</label>
                                    <input name="question" type="text" class="form-control" id="question" required>
                                </div>
                            </div>
                            <div class="col-md-12"> 

                                <div class="form-group">
                                    <label for="clientProfession">Answer *</label>
                                    <input name="answer" type="text" class="form-control" id="answer" required>
                                </div>
                            </div>
                         </div>
              
                 
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" form="testimonialForm" class="btn btn-primary">Save QA</button>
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


