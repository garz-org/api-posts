<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Interactua extends Model
{
    use HasFactory;

    protected $table = 'interactuan';

    protected $fillable = [
        'persona_id',
        'publicacion_id',
        'like',
    ];
}
