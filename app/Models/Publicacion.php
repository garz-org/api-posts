<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Publicacion extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'publicaciones';

    protected $fillable = [
        'persona_id',
        'grupo_id',
        'titulo',
        'contenido',
        'archivo',
        'tipo',
    ];

    public function Persona() {
        return $this->belongsTo(Persona::class);
    }

    public function Interactua() {
        return $this->hasMany(Interactua::class);
    }

    public function Evento() {
        return $this->hasMany(Evento::class);
    }

    public function Review() {
        return $this->hasMany(Review::class);
    }

    public function Grupo() {
        return $this->hasOne(Grupo::class);
    }
}