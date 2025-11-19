<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class AreasModel extends Model
{
    protected $table = "rrhh_areas";
    protected $fillable = [
        'id',
        'Area',
        'Estado',
    ];
}
