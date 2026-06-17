<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('sort_order')->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.form', ['service' => new Service()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['slug'] = Str::slug($data['title']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('services', 'public');
        }
        if ($request->hasFile('hero_image')) {
            $data['hero_image'] = $request->file('hero_image')->store('services', 'public');
        }

        Service::create($data);
        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('image')) {
            if ($service->image && !str_starts_with($service->image, 'img/')) {
                Storage::disk('public')->delete($service->image);
            }
            $data['image'] = $request->file('image')->store('services', 'public');
        }
        if ($request->hasFile('hero_image')) {
            if ($service->hero_image && !str_starts_with($service->hero_image, 'img/')) {
                Storage::disk('public')->delete($service->hero_image);
            }
            $data['hero_image'] = $request->file('hero_image')->store('services', 'public');
        }

        $service->update($data);
        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        if ($service->image && !str_starts_with($service->image, 'img/')) {
            Storage::disk('public')->delete($service->image);
        }
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Service deleted.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'title'            => 'required|string|max:255',
            'short_description'=> 'nullable|string|max:500',
            'description'      => 'nullable|string',         // Layer 1: rich overview
            'services_include' => 'nullable|string',         // Layer 2: sub-services
            'benefits'         => 'nullable|string',         // Layer 3: benefits
            'who_can_benefit'  => 'nullable|string',
            'why_choose_us'    => 'nullable|string',
            'faq'              => 'nullable|string',
            'image'            => 'nullable|file|image|max:2048',
            'hero_image'       => 'nullable|file|image|max:2048',
            'stat1_num'        => 'nullable|string|max:50',
            'stat1_label'      => 'nullable|string|max:100',
            'stat2_num'        => 'nullable|string|max:50',
            'stat2_label'      => 'nullable|string|max:100',
            'stat3_num'        => 'nullable|string|max:50',
            'stat3_label'      => 'nullable|string|max:100',
            'stat4_num'        => 'nullable|string|max:50',
            'stat4_label'      => 'nullable|string|max:100',
            'sort_order'       => 'nullable|integer|min:0',
            'is_active'        => 'nullable|boolean',
            'show_on_home'     => 'nullable|boolean',
        ]);
    }
}
