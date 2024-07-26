<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    protected $table ='posts';

    protected $fillable = [
        'username',
        'email'
    ];

    public $timestamps = false;
}
