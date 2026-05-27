<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class KatalogController extends Controller
{
    /**
     * Katalog publik ada di /katalog — arahkan ke sana.
     */
    public function index(): RedirectResponse
    {
        return redirect()->route('katalog');
    }
}
