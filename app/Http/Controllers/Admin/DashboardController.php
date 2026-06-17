<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\ContactInquiry;
use App\Models\GalleryItem;
use App\Models\TeamMember;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'blogs'     => Blog::count(),
            'team'      => TeamMember::count(),
            'gallery'   => GalleryItem::count(),
            'inquiries' => ContactInquiry::unread()->count(),
        ];

        $recentInquiries = ContactInquiry::latest()->take(5)->get();
        $recentBlogs     = Blog::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries', 'recentBlogs'));
    }
}
