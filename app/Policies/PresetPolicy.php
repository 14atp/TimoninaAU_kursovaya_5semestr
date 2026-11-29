<?php

namespace App\Policies;

use App\Models\Preset;
use App\Models\User;

class PresetPolicy
{
    // Может ли пользователь посмотреть пресет?
    public function view(User $user, Preset $preset): bool
    {
        // 1. Если он владелец — да
        if ($user->id === $preset->user_id) return true;
        
        // 2. Если пресет публичный — да
        if ($preset->is_public) return true;
        
        // 3. Если владелец выдал ему доступ в таблице preset_accesses — да
        return $preset->accesses()->where('user_id', $user->id)->exists();
    }

    // Может ли пользователь редактировать пресет?
    public function update(User $user, Preset $preset): bool
    {
        // Только владелец или тот, кому разрешили редактировать (can_edit = true)
        if ($user->id === $preset->user_id) return true;
        
        return $preset->accesses()
            ->where('user_id', $user->id)
            ->where('can_edit', true)
            ->exists();
    }

    // Может ли пользователь удалить пресет?
    public function delete(User $user, Preset $preset): bool
    {
        // Удалять может ТОЛЬКО владелец
        return $user->id === $preset->user_id;
    }
}
