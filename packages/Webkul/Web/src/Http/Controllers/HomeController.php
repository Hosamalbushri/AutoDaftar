<?php

namespace Webkul\Web\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display web storefront home page.
     */
    public function index(): View
    {
        return view('web::home.index');
    }
}
