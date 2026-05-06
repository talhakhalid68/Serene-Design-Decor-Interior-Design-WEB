@extends('admin.layouts.main')
@section('title') Dashboard | Projects @endsection

@section('content')
<div class="main-content">
    <section class="section">
        <div class="row">
           
            <div class="col-12 col-md-12 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-body">
                           <a href="{{ route('project.create') }}" class="btn btn-primary">
                                Add New
                            </a>

                          </div>
                    </div>
                    
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="table-1">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $a = 1; @endphp
                                    @foreach ($data as $program)
                                        <tr>
                                            <td>{{ $a }}</td>
                                            <td>{{ $program->title }}</td>
                                            <td>{{ $program->category->name ?? 'N/A' }}</td>
                                            <td>
                                                @if ($program->status == 1)
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-danger">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-danger delete-btn" data-url="{{ route('project.destroy', $program->id) }}">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>

                                                <a href="{{ route('project.edit', $program->id) }}" class="btn btn-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @php $a++; @endphp
                                    @endforeach
                                </tbody>
                            </table>

                          
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>




<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const url = this.dataset.url;

            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: 'Deleted!',
                                text: 'Project has been deleted successfully.',
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        } else {
                            Swal.fire('Error!', 'Something went wrong.', 'error');
                        }
                    })
                    .catch(() => {
                        Swal.fire('Error!', 'Unable to delete service.', 'error');
                    });
                }
            });
        });
    });
});
</script>






@endsection