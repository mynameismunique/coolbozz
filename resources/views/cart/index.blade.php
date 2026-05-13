@extends('layouts.app')

@section('content')
<div class="container">
    <h1 style="font-size: 2rem; margin-bottom: 2rem;">Keranjang Belanja</h1>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if(count($cartItems) > 0)
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($cartItems as $id => $item)
                <tr>
                    <td>{{ $item['name'] }} @if(isset($item['options']['size'])) ({{ $item['options']['size'] }}) @endif</td>
                    <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('cart.update', $id) }}" method="POST" style="display: flex; gap: 0.5rem;">
                            @csrf
                            @method('PUT')
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" 
                                   style="width: 70px; padding: 0.5rem; border: 1px solid #ddd; border-radius: 8px;">
                            <button type="submit" style="background: #1a1a1a; color: white; border: none; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer;">Update</button>
                        </form>
                    </td>
                    <td>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: #e63946; color: white; border: none; padding: 0.5rem 1rem; border-radius: 8px; cursor: pointer;">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="cart-total">
            <h3>Total: Rp {{ number_format($total, 0, ',', '.') }}</h3>
            <a href="#" class="btn btn-primary" style="margin-top: 1rem;">Checkout</a>
        </div>
    @else
        <p>Keranjang kosong.</p>
        <a href="{{ route('home') }}" class="btn btn-primary" style="margin-top: 1rem;">Belanja Sekarang</a>
    @endif
</div>
@endsection