<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlikRequest extends Model
{
    protected $guarded = [];

    protected $casts = [
        'agunan' => 'array',
        'tanggal_lahir' => 'date',
    ];

    public function dukcapilChecks()
    {
        return $this->hasMany(DukcapilCheck::class)->latest();
    }
}
