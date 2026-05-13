@extends('layouts.app')

@section('content')
<!-- Hero Slider -->
<section class="hero-slider">
    <div class="container">
        <div class="slider-container">
            <div class="slider-track" id="sliderTrack">
                <div class="slide">
                    <img src="https://placehold.co/1200x500/1a1a1a/white?text=Coolbozz+Collection+1" alt="Slide 1">
                    <div class="slide-content">
                        <h2>New Arrival</h2>
                        <p>Discover the latest collection</p>
                        <a href="{{ route('products.index') }}" class="slide-btn">Shop Now →</a>
                    </div>
                </div>
                <div class="slide">
                    <img src="https://placehold.co/1200x500/2d2d2d/white?text=Coolbozz+Collection+2" alt="Slide 2">
                    <div class="slide-content">
                        <h2>Streetwear Style</h2>
                        <p>Look different with Coolbozz</p>
                        <a href="{{ route('products.index') }}" class="slide-btn">Shop Now →</a>
                    </div>
                </div>
                <div class="slide">
                    <img src="https://placehold.co/1200x500/1a1a1a/white?text=Exclusive+Collaboration" alt="Slide 3">
                    <div class="slide-content">
                        <h2>Limited Edition</h2>
                        <p>Get yours before it's gone</p>
                        <a href="{{ route('products.index') }}" class="slide-btn">Shop Now →</a>
                    </div>
                </div>
            </div>
            <button class="slider-btn slider-prev" id="prevBtn">❮</button>
            <button class="slider-btn slider-next" id="nextBtn">❯</button>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="categories" data-aos="fade-up">
    <div class="container">
        <div class="category-grid">
            <a href="#" class="category-item" data-aos="zoom-in" data-aos-duration="300">MEN</a>
            <a href="#" class="category-item" data-aos="zoom-in" data-aos-duration="300" data-aos-delay="50">LADIES</a>
            <a href="#" class="category-item" data-aos="zoom-in" data-aos-duration="300" data-aos-delay="100">KIDS</a>
            <a href="#" class="category-item" data-aos="zoom-in" data-aos-duration="300" data-aos-delay="150">COLLAB</a>
            <a href="#" class="category-item" data-aos="zoom-in" data-aos-duration="300" data-aos-delay="200">HOT DEALS</a>
            <a href="#" class="category-item" data-aos="zoom-in" data-aos-duration="300" data-aos-delay="250">STORE</a>
            <a href="#" class="category-item" data-aos="zoom-in" data-aos-duration="300" data-aos-delay="300">BLOG</a>
        </div>
    </div>
</section>

<!-- Promo 50% OFF -->
<section class="promo-section" data-aos="fade-up">
    <div class="container">
        <div class="promo-grid">
            <div class="promo-card promo-offer" data-aos="fade-right">
                <span class="promo-badge">GET SPECIAL OFFER</span>
                <div class="discount-number">50% OFF</div>
                <p class="promo-code">USE VOUCHER CODE <strong>ITSNEW3SCO</strong></p>
                <p>FIRST TRANSACTION</p>
                <a href="{{ route('products.index') }}" class="shop-now-btn">SHOP NOW →</a>
            </div>
            <div class="promo-card promo-point" data-aos="fade-left">
                <div class="point-icon">✨</div>
                <h3>SHOP ONLINE & GET POINT</h3>
                <p>1000 point = Rp1.000</p>
                <p>point yang dapat digunakan langsung untuk transaksi berikutnya.</p>
                <div class="point-code">CODE: <strong>3SECOND</strong></div>
            </div>
        </div>
    </div>
</section>

<!-- Best Sellers -->
<section class="bestseller-section" data-aos="fade-up">
    <div class="container">
        <h2 class="section-title">Explore Our Best Sellers</h2>
        <div class="product-grid" id="productGrid">
            <!-- Products will be loaded via AJAX or you can loop from controller -->
        </div>
    </div>
</section>

<!-- Featured Collaboration -->
<section class="featured-section" data-aos="zoom-in">
    <div class="container">
        <div class="featured-card">
            <h2 class="featured-title">JULIUS KAISEN</h2>
            <p class="featured-sub">Limited Edition Collaboration</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">SHOP NOW →</a>
            <div class="featured-code">CODE: <strong>3SECOND</strong></div>
        </div>
    </div>
</section>

<!-- Reward Info -->
<section class="reward-section" data-aos="flip-up">
    <div class="container">
        <div class="reward-icon">🎯</div>
        <p class="reward-text">
            <strong>1000 point = Rp1.000</strong><br>
            point yang dapat digunakan langsung untuk transaksi berikutnya.
        </p>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Slider functionality
    let currentIndex = 0;
    const slides = document.querySelectorAll('.slide');
    const track = document.getElementById('sliderTrack');
    const totalSlides = slides.length;

    function updateSlider() {
        track.style.transform = `translateX(-${currentIndex * 100}%)`;
    }

    document.getElementById('prevBtn')?.addEventListener('click', () => {
        currentIndex = (currentIndex > 0) ? currentIndex - 1 : totalSlides - 1;
        updateSlider();
    });

    document.getElementById('nextBtn')?.addEventListener('click', () => {
        currentIndex = (currentIndex < totalSlides - 1) ? currentIndex + 1 : 0;
        updateSlider();
    });

    // Auto slide every 5 seconds
    setInterval(() => {
        currentIndex = (currentIndex < totalSlides - 1) ? currentIndex + 1 : 0;
        updateSlider();
    }, 5000);
</script>
@endpush