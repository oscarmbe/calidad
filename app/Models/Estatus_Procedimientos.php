<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estatus_Procedimientos extends Model
{
    protected $table = 'estatus_procedimientos';
    protected $fillable = [
        'estatus',
        'status_id'
    ];
}
