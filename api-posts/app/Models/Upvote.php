<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Upvote extends Model
{
    use HasFactory;

    protected $table ='upvotes';

    protected $fillable = [
        'usuario_id',
        'post_id',
        'upvote'
    ];

    public $timestamps = false;
}
