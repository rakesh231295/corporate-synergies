<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\SiteSetting;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::active()->get();
        $settings = SiteSetting::getAllAsArray();
        return view('web.services', compact('services', 'settings'));
    }

    public function show(string $slug)
    {
        $service  = Service::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $settings = SiteSetting::getAllAsArray();

        // Parse FAQ text format "Q: ...\nA: ..."
        $faqs = [];
        if (!empty($service->faq)) {
            $lines   = explode("\n", trim($service->faq));
            $current = null;
            foreach ($lines as $line) {
                $line = trim($line);
                if (preg_match('/^Q:\s*(.+)/i', $line, $m)) {
                    $current = ['q' => $m[1], 'a' => ''];
                } elseif (preg_match('/^A:\s*(.+)/i', $line, $m) && $current !== null) {
                    $current['a'] = $m[1];
                    $faqs[]       = $current;
                    $current      = null;
                }
            }
        }

        // Related services (same order, excluding current)
        $relatedServices = Service::active()
            ->where('id', '!=', $service->id)
            ->take(3)
            ->get();

        return view('web.service-detail', compact('service', 'settings', 'faqs', 'relatedServices'));
    }
}
