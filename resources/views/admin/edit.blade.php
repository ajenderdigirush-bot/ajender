@extends('layouts.dashboard')

@section('title', 'Edit User')

@section('page-header')
<h1 class="h5 mb-0">Edit User</h1>
<a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">Back</a>
@endsection

@section('content')
@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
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
      <strong>Update User ({{ $user->name }})</strong>
    </div>
    <div class="card-body">
      <form action="{{ route('users.update', $user->id) }}" method="POST" class="row g-3" novalidate>
        @csrf
        @method('PUT')

        {{-- Name --}}
        <div class="col-md-6">
          <label for="name" class="form-label">Full Name</label>
          <input
          type="text"
          id="name"
          name="name"
          value="{{ old('name', $user->name) }}"
          class="form-control @error('name') is-invalid @enderror"
          required
          >
          @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Email --}}
        <div class="col-md-6">
          <label for="email" class="form-label">Email</label>
          <input
          type="email"
          id="email"
          name="email"
          value="{{ old('email', $user->email) }}"
          class="form-control @error('email') is-invalid @enderror"
          required
          >
          @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Password (optional) --}}
        <div class="col-md-6">
          <label for="password" class="form-label">New Password <span class="text-muted">(optional)</span></label>
          <div class="input-group">
            <input
            type="password"
            id="password"
            name="password"
            class="form-control @error('password') is-invalid @enderror"
            placeholder="Leave blank to keep current"
            >
            <button class="btn btn-outline-secondary" type="button" id="togglePassword">Show</button>
            @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
          </div>
        </div>

        {{-- Confirm Password (optional) --}}
        <div class="col-md-6">
          <label for="password_confirmation" class="form-label">Confirm New Password</label>
          <div class="input-group">
            <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            class="form-control"
            placeholder="Re-enter new password"
            >
            <button class="btn btn-outline-secondary" type="button" id="togglePassword2">Show</button>
          </div>
        </div>

        {{-- Role --}}
        <div class="col-md-6">
          <label for="role" class="form-label">Role</label>
          <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
            @foreach($roles as $value => $label)
            <option value="{{ $value }}" {{ old('role', $user->role) === $value ? 'selected' : '' }}>
              {{ $label }}
            </option>
            @endforeach
          </select>
          @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Actions --}}
        <div class="col-12 d-flex gap-2 pt-2">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i> Update User
          </button>
          <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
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
