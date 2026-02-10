<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Provider;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::with('provider');

        if ($request->type) {
            $query->where('type', $request->type);
        }
        if ($request->provider_id) {
            $query->where('provider_id', $request->provider_id);
        }
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        $services = $query->orderBy('type')->orderBy('name')->paginate(20);
        $types = Service::select('type')->distinct()->pluck('type');
        $providers = Provider::orderBy('name')->get();
        return view('services.index', compact('services', 'types', 'providers'));
    }

    public function create()
    {
        $providers = Provider::where('is_active', true)->orderBy('name')->get();
        return view('services.create', compact('providers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'description' => 'nullable|string',
            'cost_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'duration' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'max_pax' => 'nullable|integer|min:1',
            'min_pax' => 'nullable|integer|min:1',
            'includes' => 'nullable|string',
            'excludes' => 'nullable|string',
            'image_url' => 'nullable|url',
        ]);

        Service::create($validated);
        return redirect()->route('services.index')->with('success', 'Service created.');
    }

    public function edit(Service $service)
    {
        $providers = Provider::where('is_active', true)->orderBy('name')->get();
        return view('services.edit', compact('service', 'providers'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'description' => 'nullable|string',
            'cost_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'duration' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'max_pax' => 'nullable|integer|min:1',
            'min_pax' => 'nullable|integer|min:1',
            'includes' => 'nullable|string',
            'excludes' => 'nullable|string',
            'image_url' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $service->update($validated);
        return redirect()->route('services.index')->with('success', 'Service updated.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service deleted.');
    }
}
