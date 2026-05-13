@extends('layouts.app')

@section('content')
<div class="container">
    <div class="product-detail">
        <div class="product-detail-image">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
        </div>
        <div class="product-detail-info">
            <h1>{{ $product->name }}</h1>
            <p class="product-detail-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p class="product-detail-description">{{ $product->description }}</p>
            <p class="product-detail-stock">Stok: <strong>{{ $product->stock }}</strong></p>

            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                
                @if($product->sizes)
                <div class="form-group">
                    <label>Ukuran</label>
                    <select name="size">
                        @foreach(json_decode($product->sizes) as $size)
                            <option value="{{ $size }}">{{ $size }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Tambah ke Keranjang</button>
                    <a href="{{ route('home') }}" class="btn btn-outline">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection