<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsulanSubmission extends Model
{
    protected $table = 'usulan_submissions';

    protected $casts = [
        'usulan' => 'array',
    ];

    protected $guarded = [];
}
