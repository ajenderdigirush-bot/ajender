@extends('layouts.dashboard')

@section('title', 'My Dashboard')

@section('page-header')
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h1 class="h4 mb-0">My Dashboard</h1>
  </div>
@endsection

@section('content')
  <div class="card">
    <div class="card-body">
      <p class="mb-1">Hello, {{ Auth::user()->name }} 👋</p>
      <p class="text-muted">Here’s a quick look at your recent activity.</p>

      <div class="row g-3">
        <div class="col-md-6">
          <div class="border rounded p-3 h-100">
            <div class="small text-muted mb-1">My Orders</div>
            <div class="fw-semibold">3 active orders</div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="border rounded p-3 h-100">
            <div class="small text-muted mb-1">Account Status</div>
            <div class="fw-semibold text-success">Verified</div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
