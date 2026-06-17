<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\SiteSetting;

class HomeController extends Controller
{
    public function index()
    {
        $settings    = SiteSetting::getAllAsArray();
        $latestBlogs = Blog::active()->take(3)->get();

        return view('web.home', compact('settings', 'latestBlogs'));
    }

    public function about()
    {
        $settings = SiteSetting::getAllAsArray();
        return view('web.about', compact('settings'));
    }
}
