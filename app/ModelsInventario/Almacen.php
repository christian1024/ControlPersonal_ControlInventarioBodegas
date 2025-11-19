<?php

namespace App\ModelsInventario;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Almacen extends Model
{
    protected $table = 'inv_almacen';
    protected $fillable = [
        'nombre', 'id_cuidad'
    ];

    /*
     * Obtener los almacene
     */
    static function getAlmacenes()
    {
        $result = DB::table('inv_almacen AS ia')
            ->select('ia.id', 'ia.nombre', 'c.Nombre as ciudad')
            ->leftJoin('rrhh_ciudades as c', 'ia.id_cuidad', '=', 'c.id')
            ->get();
        return $result;
    }
}
