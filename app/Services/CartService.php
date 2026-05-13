<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class CartService
{
    protected $cart;

    public function __construct()
    {
        $this->cart = Session::get('cart', []);
    }

    public function add($productId, $name, $price, $quantity = 1, $options = [])
    {
        if (isset($this->cart[$productId])) {
            $this->cart[$productId]['quantity'] += $quantity;
        } else {
            $this->cart[$productId] = [
                'name' => $name,
                'price' => $price,
                'quantity' => $quantity,
                'options' => $options
            ];
        }
        Session::put('cart', $this->cart);
    }

    public function update($productId, $quantity)
    {
        if ($quantity <= 0) {
            $this->remove($productId);
        } else {
            $this->cart[$productId]['quantity'] = $quantity;
            Session::put('cart', $this->cart);
        }
    }

    public function remove($productId)
    {
        unset($this->cart[$productId]);
        Session::put('cart', $this->cart);
    }

    public function getContent()
    {
        return $this->cart;
    }

    public function total()
    {
        $total = 0;
        foreach ($this->cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    public function clear()
    {
        Session::forget('cart');
    }

    public function count()
    {
        return count($this->cart);
    }

    public function totalItems()
    {
        $total = 0;
        foreach ($this->cart as $item) {
            $total += $item['quantity'];
        }
        return $total;
    }
}