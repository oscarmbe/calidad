<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Areas extends Model
{
    protected $table = 'areas';
    protected $fillable = [
        'area',
        'estatus_id',
    ];

    public function estatus()
    {
        return $this->belongsTo(Estatus::class, 'estatus_id');
    }

    public function coordinaciones()
    {
        return $this->hasMany(Coordinaciones::class, 'area_id');
    }

}
