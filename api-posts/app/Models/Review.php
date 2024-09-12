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
        'fecha_hora_inicio',
        'fecha_hora_fin'
    ];

    public function Publicacion() {
        return $this->belongsTo(Publicacion::class);
    }

    protected $primaryKey = 'publicacion_id';
}
