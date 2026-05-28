<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coordinaciones extends Model
{
    protected $table = 'coordinaciones';
    protected $fillable = [
        'coordinacion_id',
        'coordinacion',
        'estatus_id',
    ];

    public function areas()
    {
        return $this->belongsTo(Areas::class, 'area_id');
    }

    public function estatus()
    {
        return $this->belongsTo(Estatus::class, 'estatus_id');
    }
}
