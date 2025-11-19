<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class PaisesModel extends Model
{
    protected $table = "rrhh_Pais";
    protected $fillable = [
        'id',
        'Pais',
        'Codigo'
    ];
}
