@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">All Category</h4>

                    <div class="page-title-right">
                        <div class="d-flex gap-2">
                            <a href="{{ route('add.category') }}" class="btn btn-primary btn-sm">Add Category</a>
                            <a href="{{ route('all.menu') }}" class="btn btn-outline-secondary btn-sm">View Menus</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-body">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <input type="text" id="categorySearch" class="form-control" placeholder="Search categories...">
                                    <button class="btn btn-outline-secondary" type="button" id="clearSearch">Clear</button>
                                </div>
                            </div>
                        </div>

                        <table id="datatable" class="table table-bordered dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Category Name</th>
                                    <th>Image</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->category_name }}</td>
                                        <td>
                                            <img src="{{ $item->image ? asset($item->image) : asset('upload/no_image.jpg') }}" alt="{{ $item->category_name }}" style="width: 90px; height: 60px; object-fit: cover;">
                                        </td>
                                        <td>
                                            <a href="{{ route('edit.category', $item->id) }}" class="btn btn-sm btn-info">
                                                <i data-feather="edit" class="me-1"></i>Edit
                                            </a>
                                            <a href="{{ route('delete.category', $item->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this category?');">
                                                <i data-feather="trash" class="me-1"></i>Delete
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No categories found. <a href="{{ route('add.category') }}">Add the first category</a>.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->

    </div> <!-- container-fluid -->
</div>



@endsection

@push('scripts')
<script>
    // Simple client-side filter for the categories table
    document.addEventListener('DOMContentLoaded', function () {
        const search = document.getElementById('categorySearch');
        const clearBtn = document.getElementById('clearSearch');
        const table = document.querySelector('#datatable tbody');

        if (!search || !table) return;

        search.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            Array.from(table.querySelectorAll('tr')).forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.indexOf(q) !== -1 ? '' : 'none';
            });
        });

        clearBtn?.addEventListener('click', function () {
            search.value = '';
            search.dispatchEvent(new Event('input'));
        });
    });
</script>
@endpush