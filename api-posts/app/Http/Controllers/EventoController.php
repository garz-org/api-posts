<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EventoController extends Controller
{
    use HasFactory, SoftDeletes;

    protected $table = 'interactuan';

    protected $fillable = [
        'persona_id',
        'publicacion_id',
        'like',
    ];
}
