<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class WishlistController extends Controller
{
    /**
     * Display the client-side LocalStorage wishlist page shell.
     */
    public function index(): View
    {
        return view('client.wishlist.index');
    }
}
