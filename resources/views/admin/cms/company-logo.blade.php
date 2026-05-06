@extends('admin.layouts.main')
@section('title') Dashboard | Logo Management @endsection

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
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4>Logo Management</h4>
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addLogoModal">
                                    <i class="fas fa-plus mr-2"></i> Add New Logo
                                </button>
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

                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Preview</th>
                                                <th>Upload Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($logos as $logo)
                                                <tr>
                                                    <td>{{ $logo->id }}</td>
                                                    <td>
                                                        <img src="{{ asset($logo->image_path) }}" alt="Logo" class="img-thumbnail" style="max-height: 50px;">
                                                    </td>
                                                    <td>{{ $logo->created_at->format('M d, Y') }}</td>
                                                    <td>
                                                        <form action="{{ route('cms.logos.destroy', $logo->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this logo?')">
                                                                <i class="fas fa-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center">No logos found</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div> <!-- /card-body -->
                        </div> <!-- /card -->
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Add Logo Modal -->
<div class="modal fade" id="addLogoModal" tabindex="-1" role="dialog" aria-labelledby="addLogoModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addLogoModalLabel">Add New Logo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addLogoForm" action="{{ route('cms.logos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="logoImage">Logo Image *</label>
                        <input name="logo_image" type="file" class="form-control" id="logoImage" required accept="image/*">
                        <small class="form-text text-muted">Supported formats: JPG, PNG, SVG. Max size: 2MB.</small>
                    </div>
                    
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" form="addLogoForm" class="btn btn-primary">Upload Logo</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Reset form when modal is closed
    $('#addLogoModal').on('hidden.bs.modal', function () {
        $('#addLogoForm')[0].reset();
    });
</script>
@endpush