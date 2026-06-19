<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Tampilkan halaman keranjang belanja.
     */
    public function cart()
    {
        return view('cart');
    }

    /**
     * Tampilkan halaman checkout.
     */
    public function checkout()
    {
        return view('checkout');
    }
}
