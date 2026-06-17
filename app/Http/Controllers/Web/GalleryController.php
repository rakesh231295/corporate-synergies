<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\SiteSetting;

class GalleryController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::getAllAsArray();

        $galleryGroups = GalleryItem::active()
            ->get()
            ->groupBy('category');

        return view('web.gallery', compact('settings', 'galleryGroups'));
    }
}
