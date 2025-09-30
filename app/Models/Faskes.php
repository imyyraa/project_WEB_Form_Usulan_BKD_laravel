<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faskes extends Model
{
    protected $table = 'faskes';

    protected $casts = [
        'formasi' => 'array',
        'desk_kebutuhan' => 'array',
    ];

    protected $guarded = [];
}
