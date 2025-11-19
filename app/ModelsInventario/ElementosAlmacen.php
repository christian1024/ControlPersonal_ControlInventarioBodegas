<?php

namespace App\ModelsInventario;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ElementosAlmacen extends Model
{
    protected $table = 'inv_elementos_almacen';
    protected $fillable = [
        'id_elemento', 'id_caracteristicas', 'valor'
    ];

    static function caracteristicas($idElemento)
    {
        $result = DB::table('inv_elementos_almacen as iea')
            ->select('ice.caracteristica', 'iea.valor')
            ->leftJoin('inv_caracteristicas_elementos as ice', 'iea.id_caracteristicas', '=', 'ice.id')
            ->where('iea.id_elemento', $idElemento)
            ->get();
        return $result;
    }
}
