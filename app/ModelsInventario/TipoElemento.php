<?php

namespace App\ModelsInventario;

use Illuminate\Database\Eloquent\Model;

class TipoElemento extends Model
{
    protected $table = 'inv_tipo_elementos';
    protected $fillable = [
        'nombre'
    ];
}
