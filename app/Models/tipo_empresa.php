<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tipo_empresa extends Model
{
// Como tu tabla no sigue la convención exacta de nombres en inglés, desarróllalo así:
    protected $table = 'tipo_empresas';

    // Campos permitidos para llenado masivo
    protected $fillable = ['tipo_empresa', 'estatus'];

    // CRUCIAL: Como tu migración NO tiene "$table->timestamps();", debes desactivarlos aquí
    public $timestamps = false;
}
