
@push('styles')

 <style>
    /* Custom Styles */
    .navbar {
      background-color: #ffffff;
      box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }
    .navbar-brand {
      font-weight: 700;
      color: #2d2d2d;
      font-size: 1.5rem;
    }
    .navbar-brand span {
      color: #0d6efd;
    }
    .nav-link {
      font-weight: 500;
      color: #333 !important;
      transition: color 0.3s ease;
    }
    .nav-link:hover {
      color: #0d6efd !important;
    }
    .search-box {
      position: relative;
    }
    .search-box input {
      border-radius: 30px;
      padding-left: 40px;
    }
    .search-box i {
      position: absolute;
      top: 50%;
      left: 15px;
      transform: translateY(-50%);
      color: #777;
    }
    .cart-icon {
      position: relative;
    }
    .cart-icon .badge {
      position: absolute;
      top: 0;
      right: -5px;
      background-color: #dc3545;
      font-size: 0.7rem;
    }
  </style>
    
@endpush

<div>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
        <a class="navbar-brand" href="#">Shop<span>Mate</span></a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Shop</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Categories</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Deals</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
            </ul>

            <form class="d-flex search-box me-3" role="search">
            <i class="bi bi-search"></i>
            <input class="form-control" type="search" placeholder="Search products..." aria-label="Search">
            </form>

            <div class="d-flex align-items-center">
            <a href="#" class="text-dark me-3"><i class="bi bi-person fs-5"></i></a>
            <a href="#" class="text-dark cart-icon">
                <i class="bi bi-cart fs-5"></i>
                <span class="badge rounded-pill">3</span>
            </a>
            </div>
        </div>
        </div>
    </nav>
</div>