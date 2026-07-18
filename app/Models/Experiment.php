<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experiment extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'summary',
        'description',
        'instructions',
        'variables',
    ];

    protected $casts = [
        'instructions' => 'array',
        'variables' => 'array',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
