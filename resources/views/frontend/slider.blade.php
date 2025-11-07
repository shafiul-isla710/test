
@push('styles')
    <style>
  #heroSlider .carousel-item img {
    height: 450px; /* ইচ্ছামতো height */
    object-fit: cover; /* image crop করে সুন্দরভাবে fit করবে */
  }
</style>
@endpush

<div class="container-fluid">
    <div id="heroSlider" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
            <img src="{{ asset('image/one.jpg') }}" class="d-block w-100" alt="Slider 1">
            </div>
            <div class="carousel-item">
            <img src="{{ asset('image/two.jpg') }}" class="d-block w-100" alt="Slider 2">
            </div>
            <div class="carousel-item">
            <img src="{{ asset('image/three.jpg') }}" class="d-block w-100" alt="Slider 3">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div>
