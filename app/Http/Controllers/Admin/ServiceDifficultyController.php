<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceDifficulty;
use Illuminate\Http\Request;

class ServiceDifficultyController extends Controller
{
    public function index()
    {
        $difficulties = ServiceDifficulty::orderBy('sort_order')->paginate(10);
        return view('admin.service-difficulties.index', compact('difficulties'));
    }

    public function create()
    {
        return view('admin.service-difficulties.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'slug' => 'required|string|max:255|unique:service_difficulties',
            'label' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'css_class' => 'nullable|string|max:255',
            'sort_order' => 'integer|min:0',
        ]);

        ServiceDifficulty::create($data);

        return redirect()->route('admin.service-difficulties.index')
            ->with('success', 'Уровень сложности создан');
    }

    public function edit(ServiceDifficulty $serviceDifficulty)
    {
        return view('admin.service-difficulties.edit', compact('serviceDifficulty'));
    }

    public function update(Request $request, ServiceDifficulty $serviceDifficulty)
    {
        $data = $request->validate([
            'slug' => 'required|string|max:255|unique:service_difficulties,slug,' . $serviceDifficulty->id,
            'label' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'css_class' => 'nullable|string|max:255',
            'sort_order' => 'integer|min:0',
        ]);

        $serviceDifficulty->update($data);

        return redirect()->route('admin.service-difficulties.index')
            ->with('success', 'Уровень сложности обновлен');
    }

    public function destroy(ServiceDifficulty $serviceDifficulty)
    {
        $serviceDifficulty->delete();

        return back()->with('success', 'Уровень сложности удален');
    }
}
