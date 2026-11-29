<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePresetRequest;
use App\Http\Requests\UpdatePresetRequest;
use App\Models\Preset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PresetController extends Controller
{
    public function index(Request $request)
    {
        // Пока возвращаем только пресеты текущего пользователя.
        // Доступ к чужим (публичным или расшаренным) добавим на шаге 5.
        $presets = $request->user()->presets()->latest()->get();
        return response()->json($presets);
    }

    public function store(StorePresetRequest $request)
    {
        $preset = $request->user()->presets()->create($request->validated());
        return response()->json($preset, 201);
    }

    public function show(Preset $preset)
    {
        Gate::authorize('view', $preset);
        return response()->json($preset);
    }

    public function update(UpdatePresetRequest $request, Preset $preset)
    {
        Gate::authorize('update', $preset);
        $preset->update($request->validated());
        return response()->json($preset);
    }

    public function destroy(Preset $preset)
    {
        Gate::authorize('delete', $preset);
        $preset->delete();
        return response()->json(null, 204);
    }
}
