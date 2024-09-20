<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Persona extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'personas';

    public function Publicacion() {
        return $this->hasMany(Publicacion::class);
    }

    public function Interactua() {
        return $this->hasMany(Interactua::class);
    }
}
