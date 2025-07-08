@extends('backend.layouts.app')

@section('content')

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<div class="container">
    <h2>Seller Categories</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="text-right mb-3">
        <button type="button" class="btn btn-primary add-btn" data-toggle="modal" data-target="#categoryModal">
            + Add Seller Category
        </button>
    </div>


    <table class="table table-bordered" id="categoryTable">
        <thead>
            <tr>
                <th>Name</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr id="row-{{ $category->id }}">
                <td width="60%">{{ $category->name }}</td>
                <td>
                   <button class="btn toggle-status {{ $category->status == 1 ? 'btn-success' : 'btn-secondary' }}"
                            data-id="{{ $category->id }}">
                        {{ $category->status == 1 ? 'Active' : 'Inactive' }}
                    </button>
                </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-info edit-btn" data-id="{{ $category->id }}">Edit</button>
         
                        <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $category->id }}">Delete</button>
                    </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Optional: Loading Spinner -->
<div id="loader" style="display:none;">Loading...</div>



<div class="modal fade" id="categoryModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="categoryForm" method="POST">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Add Category</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="category_id">
          <div class="form-group">
            <label>Category Name</label>
            <input type="text" class="form-control" id="category_name" name="name" required>
            <small id="errorMsg" class="text-danger d-none"></small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
          <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>






<script>
$(document).ready(function () {
    // Edit
    $('.edit-btn').on('click', function () {
        let id = $(this).data('id');

        $.get("{{ url('admin/sellercategories/edit') }}/" + id, function (data) {
            $('#modalTitle').text('Edit Category');
            $('#category_id').val(data.id);
            $('#category_name').val(data.name);
            $('#categoryModal').modal('show');
        }).fail(function () {
            alert("Error loading data.");
        });
    });
});
</script>




<script>
$(document).ready(function () {

    // Add
    $('.add-btn').click(function () {
        $('#modalTitle').text('Add Category');
        $('#category_id').val('');
        $('#category_name').val('');
        $('#categoryModal').modal('show');
    });

    // Save (Create or Update)
    $('#categoryForm').on('submit', function(e) {
        e.preventDefault();

        let id = $('#category_id').val();
        let name = $('#category_name').val();
        let url = id
                ? "{{ url('admin/sellercategories/update') }}/" + id
                : "{{ url('admin/sellercategories/store') }}";

        $.ajax({
            url: url,
            method: 'POST',
            data: {
                name: name,
                _token: '{{ csrf_token() }}'
            },
            success: function(res) {
                if (res.success) {
                    $('#categoryModal').modal('hide');
                    location.reload();
                }
            },
            error: function(xhr) {
                const res = xhr.responseJSON;
                if (res.errors && res.errors.name) {
                    $('#errorMsg').text(res.errors.name[0]).removeClass('d-none');
                }
            }
        });
    });

    // Edit
    $('.edit-btn').click(function () {
        let id = $(this).data('id');
        $.get(`/sellercategories/edit/${id}`, function (data) {
            $('#modalTitle').text('Edit Category');
            $('#category_id').val(data.id);
            $('#category_name').val(data.name);
            $('#categoryModal').modal('show');
        });
    });

    // Delete
    $('.delete-btn').click(function () {
        let id = $(this).data('id');
        if (!confirm('Are you sure?')) return;

        $.ajax({
            url: "{{ url('admin/sellercategories/delete') }}/" + id,
            method: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(res) {
                if (res.success) {
                    $('#row-' + id).remove();
                }
            }
        });
    });
});
</script>





{{-- <script>
    // Submit new category
    $('#addCategoryForm').on('submit', function(e) {
        e.preventDefault();

        let name = $('#category_name').val();
        let token = '{{ csrf_token() }}';

        $.ajax({
            url: "{{ route('seller.cat.store') }}",
            method: 'POST',
            data: {
                name: name,
                status: 0, // default active
                _token: token
            },
            success: function(response) {
                location.reload(); // or dynamically add to table
            },
            error: function(xhr) {
                const res = xhr.responseJSON;
                if (res.errors && res.errors.name) {
                    $('#errorMsg').text(res.errors.name[0]).removeClass('d-none');
                }
            }
        });
    });
</script> --}}



{{-- seller category toggle function --}}
<script>
    $('.toggle-status').click(function() {
    const button = $(this);
    const id = button.data('id');

    $.ajax({
        url: "{{ route('sellercategories.toggleStatus') }}",
        method: "POST",
        data: {
            id: id,
            _token: '{{ csrf_token() }}'
        },
        beforeSend: function() {
            button.prop('disabled', true);
        },
        success: function(response) {
            if (response.success) {
                if (response.status == 1) {
                    button.removeClass('btn-secondary').addClass('btn-success').text('Active');
                } else {
                    button.removeClass('btn-success').addClass('btn-secondary').text('Inactive');
                }
            }
            button.prop('disabled', false);
        },
        error: function() {
            alert("Something went wrong!");
            button.prop('disabled', false);
        }
    });
});
</script>
@endsection