<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresetAccess extends Model
{
    use HasFactory;

    protected $fillable = [
        'preset_id',
        'user_id',
        'can_edit',
    ];

    protected $casts = [
        'can_edit' => 'boolean',
    ];

    public function preset()
    {
        return $this->belongsTo(Preset::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
