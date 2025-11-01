@extends('layouts.dashboard')

@section('title', 'Create User')

@section('page-header')
<h1 class="h5 mb-0">Create User</h1>
<a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">Back</a>
@endsection

@section('content')
{{-- Flash / Errors --}}
@if (session('status'))
<div class="alert alert-success">{{ session('status') }}</div>
@endif

  <!-- @if ($errors->any())
    <div class="alert alert-danger">
      <strong>There were some problems with your input:</strong>
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif -->  

  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
      <strong>Create New User</strong>
  </div>
  <div class="card-body">
      <form action="{{ url('/store-user') }}" method="POST" class="row g-3" novalidate>
        @csrf

        {{-- Name --}}
        <div class="col-md-6">
          <label for="name" class="form-label">Full Name</label>
          <input
          type="text"
          class="form-control @error('name') is-invalid @enderror"
          id="name"
          name="name"
          value="{{ old('name') }}"
          placeholder="Enter full name"
          required
          >
          @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      {{-- Email --}}
      <div class="col-md-6">
          <label for="email" class="form-label">Email</label>
          <input
          type="email"
          class="form-control @error('email') is-invalid @enderror"
          id="email"
          name="email"
          value="{{ old('email') }}"
          placeholder="name@example.com"
          required
          >
          @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      {{-- Password --}}
      <div class="col-md-6">
          <label for="password" class="form-label">Password</label>
          <div class="input-group">
            <input
            type="password"
            class="form-control @error('password') is-invalid @enderror"
            id="password"
            name="password"
            placeholder="Create a strong password"
            required
            >
            <button class="btn btn-outline-secondary" type="button" id="togglePassword">Show</button>
            @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        </div>
        <div class="form-text">Min 8 chars. Use letters, numbers & symbols for better security.</div>
    </div>

    {{-- Confirm Password --}}
    <div class="col-md-6">
      <label for="password_confirmation" class="form-label">Confirm Password</label>
      <div class="input-group">
        <input
        type="password"
        class="form-control"
        id="password_confirmation"
        name="password_confirmation"
        placeholder="Re-enter password"
        required
        >
        <button class="btn btn-outline-secondary" type="button" id="togglePassword2">Show</button>
    </div>
</div>

{{-- Role --}}
<div class="col-md-6">
  <label for="role" class="form-label">Role</label>
  <select
  id="role"
  name="role"
  class="form-select @error('role') is-invalid @enderror"
  required
  >
  <option value="" disabled {{ old('role') ? '' : 'selected' }}>Select a role</option>
  <!-- <option value="super_admin" {{ old('role')=='super_admin' ? 'selected' : '' }}>Super Admin</option> -->
  <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>Admin</option>
  <option value="user" {{ old('role')=='user' ? 'selected' : '' }}>User</option>
</select>
@error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

{{-- Actions --}}
<div class="col-12 d-flex gap-2 pt-2">
  <button type="submit" class="btn btn-primary">
    <i class="bi bi-person-plus me-1"></i> Create User
</button>
<button type="reset" class="btn btn-outline-secondary">Reset</button>
<!-- <a href="{{ url('/create-user') }}" class="btn btn-light">Create Another</a> -->
</div>
</form>
</div>
</div>

@push('scripts')
<script>
      // Password toggles
  const toggle = (inputId, btnId) => {
    const input = document.getElementById(inputId);
    const btn = document.getElementById(btnId);
    btn.addEventListener('click', () => {
      const isPwd = input.type === 'password';
      input.type = isPwd ? 'text' : 'password';
      btn.textContent = isPwd ? 'Hide' : 'Show';
  });
};
toggle('password', 'togglePassword');
toggle('password_confirmation', 'togglePassword2');
</script>
@endpush
@endsection
