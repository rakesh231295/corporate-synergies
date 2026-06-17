<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::getAllAsArray();
        $services = Service::active()->get();

        return view('web.contact', compact('settings', 'services'));
    }

    public function submit(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'service' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:2000',
        ]);

        ContactInquiry::create($request->only('name', 'email', 'phone', 'service', 'message'));

        return redirect()->route('contact')
            ->with('success', 'Thank you! We have received your inquiry and will get back to you shortly.');
    }
}
