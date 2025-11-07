@extends('layout.admin')

@push('styles')

<style>
       body {
      min-height: 100vh;
      overflow-x: hidden;
    }
    .sidebar {
      min-width: 200px;
      max-width: 250px;
      background-color: #343a40;
      color: white;
      min-height: 100vh;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
    }
    .sidebar .nav-link:hover {
      background-color: #495057;
    }
    .content {
      padding: 20px;
      width: 100%;
    }
    .navbar-custom {
      background-color: #6c757d;
    }
</style>

@endpush

@section('content')

   <div class="d-flex">
    <!-- Sidebar -->
    <nav class="sidebar d-flex flex-column p-3">
      <a href="#" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <span class="fs-4">Dashboard</span>
      </a>
      <hr>
      <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
          <a href="#" class="nav-link text-white">Home</a>
        </li>
        <li>
          <a href="#productSubmenu" data-bs-toggle="collapse" class="nav-link text-white">Product</a>
          <div class="collapse" id="productSubmenu">
            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
              <li><a href="#" class="nav-link text-white ps-4">Show Product</a></li>
              <li><a href="#" class="nav-link text-white ps-4">Create Product</a></li>
              <li><a href="#" class="nav-link text-white ps-4">Product Reports</a></li>
            </ul>
          </div>
        </li>
        <li>
          <a href="#categorySubmenu" data-bs-toggle="collapse" class="nav-link text-white">Category</a>
          <div class="collapse" id="categorySubmenu">
            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
              <li><a href="#" class="nav-link text-white ps-4">Show Category</a></li>
              <li><a href="#" class="nav-link text-white ps-4">Create Category</a></li>
            </ul>
          </div>
        </li>
        <li>
          <a href="#" class="nav-link text-white">Orders</a>
        </li>
        <li>
          <a href="#" class="nav-link text-white">Settings</a>
        </li>
      </ul>
    </nav>

    <!-- Main content -->
    <div class="content flex-grow-1">
      <!-- Navbar -->
      <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4">
        <div class="container-fluid">
          <a class="navbar-brand" href="#">Admin Panel</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item"><a class="nav-link" href="#">Profile</a></li>
              <li class="nav-item"><a class="nav-link" href="{{ url('/logout') }}">Logout</a></li>
            </ul>
          </div>
        </div>
      </nav>

      <!-- Dashboard Content -->
      <h2>Welcome to Admin Dashboard</h2>
      <p>This is a simple Bootstrap 5 dashboard template with sidebar and navbar.</p>

      <!-- Example cards -->
      <div class="row">
        <div class="col-md-4">
          <div class="card mb-3">
            <div class="card-body">
              <h5 class="card-title">Products</h5>
              <p class="card-text">Manage all products here.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card mb-3">
            <div class="card-body">
              <h5 class="card-title">Categories</h5>
              <p class="card-text">Manage product categories.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card mb-3">
            <div class="card-body">
              <h5 class="card-title">Orders</h5>
              <p class="card-text">Check all orders.</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>


@endsection

@push('scripts')

@endpush