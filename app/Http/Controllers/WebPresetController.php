<?php

namespace App\Http\Controllers;

use App\Models\Preset;
use Illuminate\Http\Request;

class WebPresetController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        // Показываем свои пресеты ИЛИ публичные пресеты других пользователей
        $presets = \App\Models\Preset::where('user_id', $request->user()->id)
            ->orWhere('is_public', true)
            ->latest()
            ->get();
            
        return view('presets.index', compact('presets'));
    }

    public function create()
    {
        return view('presets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'payload' => 'required|json',
            'is_public' => 'boolean',
        ]);

        $validated['payload'] = json_decode($validated['payload'], true);
        $validated['is_public'] = $request->has('is_public');

        $request->user()->presets()->create($validated);

        return redirect()->route('web.presets.index')->with('success', 'Пресет создан!');
    }

    public function show(Preset $preset)
    {
        if (auth()->id() !== $preset->user_id && !$preset->is_public) {
            abort(403, 'Нет доступа');
        }
        return view('presets.show', compact('preset'));
    }
    
    public function edit(Preset $preset)
    {
        if (auth()->id() !== $preset->user_id) {
            abort(403, 'Только владелец может редактировать');
        }
        return view('presets.edit', compact('preset'));
    }

    public function update(Request $request, Preset $preset)
    {
        if (auth()->id() !== $preset->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'payload' => 'required|json',
            'is_public' => 'boolean',
        ]);

        $validated['payload'] = json_decode($validated['payload'], true);
        $validated['is_public'] = $request->has('is_public');

        $preset->update($validated);

        return redirect()->route('web.presets.index')->with('success', 'Пресет обновлен!');
    }

    public function destroy(Preset $preset)
    {
        if (auth()->id() !== $preset->user_id) {
            abort(403);
        }
        $preset->delete();
        return redirect()->route('web.presets.index')->with('success', 'Пресет удален!');
    }
}