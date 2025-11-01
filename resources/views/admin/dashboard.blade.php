@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')

@section('page-header')
<h1 class="h5 mb-0">Admin Dashboard</h1>
@endsection

@section('content')
<!-- @if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif -->
<div class="card border-0 shadow-sm mb-4">
  <div class="card-header bg-white d-flex justify-content-between align-items-center">
    <strong>Users List</strong>
    <a href="{{ url('/create-user') }}" class="btn btn-primary btn-sm">
      <i class="bi bi-person-plus me-1"></i> Create New User
    </a>
  </div>

  <div class="card-body">
    @if(session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
    @endif  
 
    @if($users->count() > 0)
    <div class="table-responsive">
      <table id="usersTable" class="table align-middle table-hover table-striped">
        <thead class="table-light">
          <tr>
            <th scope="col">#</th>
            <th scope="col">Name</th>
            <th scope="col">Email</th>
            <th scope="col">Role</th>
            <th scope="col" class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $index => $user)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td class="fw-semibold">{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
              @php
              $roleColor = match($user->role) {
                'super_admin' => 'danger',
                'admin' => 'primary',
                'user' => 'success',
                default => 'secondary'
              };
              @endphp
              <span class="badge bg-{{ $roleColor }} text-capitalize">{{ $user->role }}</span>
            </td>
            <td class="text-end">
              <div class="btn-group">
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-outline-secondary">
                  <i class="bi bi-pencil"></i>
                </a>
                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline delete-form">
                  @csrf
                  @method('DELETE')
                  <button type="button" class="btn btn-sm btn-outline-danger btn-delete">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    @else
    <div class="text-center py-4 text-muted">
      <i class="bi bi-people fs-3 d-block mb-2"></i>
      No users found.
    </div>
    @endif
  </div>
</div>
@endsection


@push('scripts')
<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
  $(document).ready(function() {
  // Initialize DataTable
    $('#usersTable').DataTable({
      pageLength: 10,
      ordering: true,
      lengthChange: true,
      language: {
        search: "_INPUT_",
        searchPlaceholder: "Search users..."
      }
    });

  // SweetAlert Delete Confirmation
    $('.btn-delete').click(function(e) {
      e.preventDefault();
      const form = $(this).closest('form');
      Swal.fire({
        title: 'Are you sure?',
        text: "This user will be permanently deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
      }).then((result) => {
        if (result.isConfirmed) {
          form.submit();
        }
      });
    });
  });
</script>

@if (session('success'))
<script>
  document.addEventListener("DOMContentLoaded", function() {
    Swal.fire({
      title: 'Success!',
      text: "{{ session('success') }}",
      icon: 'success',
      confirmButtonColor: '#3085d6',
      confirmButtonText: 'OK'
    });
  });
</script>
@endif

@if (session('error'))
<script>
  document.addEventListener("DOMContentLoaded", function() {
    Swal.fire({
      title: 'Error!',
      text: "{{ session('error') }}",
      icon: 'error',
      confirmButtonColor: '#d33',
      confirmButtonText: 'Close'
    });
  });
</script>
@endif
@endpush

