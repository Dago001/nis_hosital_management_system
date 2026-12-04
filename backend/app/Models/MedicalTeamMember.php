<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalTeamMember extends Model
{
    protected $fillable = [
        'name',
        'title',
        'department',
        'photo_url',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'display_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order')->orderBy('id');
    }
}
