<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Procedimientos extends Model
{
    protected $table = 'procedimientos';
    protected $fillable = [
        'user_id',
        'area_id',
        'coordinacion_id',
        'n_procedimiento',
        'procedimiento',
        'fecha_vigencia',
        'fecha_revision',
        'estatus_procedimiento_id',
        'pdf_path',
    ];

    public function coordinacion()
    {
        return $this->belongsTo(Coordinaciones::class, 'coordinacion_id');
    }

}
