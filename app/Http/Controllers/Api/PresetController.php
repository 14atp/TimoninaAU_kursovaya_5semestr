<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePresetRequest;
use App\Http\Requests\UpdatePresetRequest;
use App\Models\Preset;
use Illuminate\Http\Request;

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
        // Пока разрешаем смотреть только владельцу (проверка прав будет на шаге 5)
        return response()->json($preset);
    }

    public function update(UpdatePresetRequest $request, Preset $preset)
    {
        // Пока разрешаем обновлять только владельцу (проверка прав будет на шаге 5)
        $preset->update($request->validated());
        return response()->json($preset);
    }

    public function destroy(Preset $preset)
    {
        // Пока разрешаем удалять только владельцу (проверка прав будет на шаге 5)
        $preset->delete();
        return response()->json(null, 204);
    }
}
