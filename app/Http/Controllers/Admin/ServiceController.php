<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Category;
use App\Models\ServiceDifficulty;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with(['category', 'difficulty'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $difficulties = ServiceDifficulty::orderBy('sort_order')->get();
        
        return view('admin.services.create', compact('categories', 'difficulties'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'difficulty_id' => 'required|exists:service_difficulties,id',
            'name' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        Service::create($data);

        return redirect()->route('admin.services.index')
            ->with('success', 'Услуга создана');
    }

    public function edit(Service $service)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $difficulties = ServiceDifficulty::orderBy('sort_order')->get();
        
        return view('admin.services.edit', compact('service', 'categories', 'difficulties'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'difficulty_id' => 'nullable|exists:service_difficulties,id',
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'nullable|integer|min:1',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $service->update($data);

        return redirect()->route('admin.services.index')
            ->with('success', 'Услуга обновлена');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return back()->with('success', 'Услуга удалена');
    }
}

