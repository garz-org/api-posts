<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Review extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'reviews';

    protected $fillable = [
        'publicacion_id',
        'estrellas',
        'ubicacion',
    ];

    public function Publicacion() {
        return $this->belongsTo(Publicacion::class);
    }
}
