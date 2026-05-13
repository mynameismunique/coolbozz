@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-6">Pesanan Saya</h1>
                
                @if($orders->count() > 0)
                    @foreach($orders as $order)
                    <div class="border rounded-lg p-4 mb-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-semibold">{{ $order->order_number }}</p>
                                <p class="text-sm text-gray-600">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div>
                                <span class="px-3 py-1 rounded text-sm 
                                    @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($order->status == 'waiting_verification') bg-blue-100 text-blue-800
                                    @elseif($order->status == 'processing') bg-purple-100 text-purple-800
                                    @elseif($order->status == 'shipped') bg-indigo-100 text-indigo-800
                                    @elseif($order->status == 'completed') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ str_replace('_', ' ', $order->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="mt-2">
                            <p>Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            <a href="{{ route('orders.show', $order->id) }}" class="text-blue-600 mt-2 inline-block">Detail Pesanan</a>
                        </div>
                    </div>
                    @endforeach
                    {{ $orders->links() }}
                @else
                    <p>Belum ada pesanan.</p>
                    <a href="{{ route('home') }}" class="mt-4 inline-block bg-black text-white px-4 py-2 rounded">Belanja Sekarang</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection