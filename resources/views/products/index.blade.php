@extends('layouts.app')

@section('content')
<div class="container">
    <div class="hero">
        <h1>Coolbozz Apparel</h1>
        <p>Streetwear style dengan kualitas terbaik. Tampil beda dengan Coolbozz.</p>
    </div>

    <h2 class="section-title">Koleksi Terbaru</h2>

    @if($products->count() > 0)
        <div class="product-grid">
            @foreach($products as $product)
            <a href="{{ route('products.show', $product->id) }}" class="product-card">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="product-image">
                <div class="product-info">
                    <h3 class="product-name">{{ $product->name }}</h3>
                    <p class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
            </a>
            @endforeach
        </div>
        {{ $products->links() }}
    @else
        <p class="text-center">Belum ada produk.</p>
    @endif
</div>
@endsection