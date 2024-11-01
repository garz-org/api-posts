<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Interactua extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'interactuan';

    protected $fillable = [
        'persona_id',
        'publicacion_id',
        'like',
    ];

    public function Persona() {
        return $this->belongsTo(Persona::class);
    }

    public function Publicacion() {
        return $this->belongsTo(Publicacion::class);
    }
}
