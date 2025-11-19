<?php

namespace App\ModelsInventario;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Elemento extends Model
{
    protected $table = 'inv_elementos';
    protected $fillable = [
        'id_almacen', 'id_elemento', 'creado_por', 'actualizado_por', 'eliminado_por', 'asignado_a'
    ];

    static function reporte($idAlmacen, $idElemnto)
    {
        $result = DB::table('inv_elementos as ie')
            ->select(
                'ie.id',
                DB::raw('LPAD(ie.id, 12, 0) as id_inventarios'),
                'ia.nombre as sede',
                'ite.nombre as elemento',
                'u1.name as creado',
                'u2.name as actualizado',
                'u3.name as asignado',
                'ie.created_at'
            )
            ->leftJoin('inv_almacen as ia', 'ia.id', '=', 'ie.id_almacen')
            ->leftJoin('inv_tipo_elementos as ite', 'ite.id', '=', 'ie.id_elemento')
            ->leftJoin('users as u1', 'ie.creado_por', '=', 'u1.id')
            ->leftJoin('users as u2', 'ie.actualizado_por', '=', 'u2.id')
            ->leftJoin('users as u3', 'ie.asignado_a', '=', 'u3.id')
            ->whereNull('ie.eliminado_por');
        if ($idAlmacen != 0 && $idElemnto != 0) {
            return $result->where('ie.id_almacen', $idAlmacen)
                ->where('ie.id_elemento', $idElemnto)
                ->get();
        } elseif ($idAlmacen != 0) {
            return $result->where('ie.id_almacen', $idAlmacen)
                ->get();
        } elseif ($idElemnto != 0) {
            return $result->where('ie.id_almacen', $idElemnto)
                ->get();
        }

    }

    /*
     * Reporte por fecha
     */
    static function reporteporFecha($ini, $fin)
    {
        $result = DB::table('inv_elementos as ie')
            ->select(
                'ie.id',
                DB::raw('LPAD(ie.id, 12, 0) as id_inventarios'),
                'ia.nombre as sede',
                'ite.nombre as elemento',
                'u1.name as creado',
                'u2.name as actualizado',
                'u3.name as asignado',
                'ie.created_at'
            )
            ->leftJoin('inv_almacen as ia', 'ia.id', '=', 'ie.id_almacen')
            ->leftJoin('inv_tipo_elementos as ite', 'ite.id', '=', 'ie.id_elemento')
            ->leftJoin('users as u1', 'ie.creado_por', '=', 'u1.id')
            ->leftJoin('users as u2', 'ie.actualizado_por', '=', 'u2.id')
            ->leftJoin('users as u3', 'ie.asignado_a', '=', 'u3.id')
            ->whereNull('ie.eliminado_por')
            ->where('ie.created_at', '>=', $ini)
            ->where('ie.created_at', '<=', $fin.' 23:59:00')
            ->get();
        return $result;
    }

    /*
     * Consultar por numero de inventario
     */
    static function NuInventario($idElemnto)
    {
        $result = DB::table('inv_elementos as ie')
            ->select(
                'ie.id',
                DB::raw('LPAD(ie.id, 12, 0) as id_inventarios'),
                'ia.nombre as sede',
                'ite.nombre as elemento',
                'u1.name as creado',
                'u2.name as actualizado',
                'u3.name as asignado',
                'u4.name as eliminado',
                'rre.imagen',
                'ie.created_at'
            )
            ->leftJoin('inv_almacen as ia', 'ia.id', '=', 'ie.id_almacen')
            ->leftJoin('inv_tipo_elementos as ite', 'ite.id', '=', 'ie.id_elemento')
            ->leftJoin('users as u1', 'ie.creado_por', '=', 'u1.id')
            ->leftJoin('users as u2', 'ie.actualizado_por', '=', 'u2.id')
            ->leftJoin('users as u3', 'ie.asignado_a', '=', 'u3.id')
            ->leftJoin('users as u4', 'ie.eliminado_por', '=', 'u4.id')
            ->leftJoin('rrhh_empleados as rre', 'ie.asignado_a', '=', 'rre.idUsers')
            ->where('ie.id', (int)$idElemnto)
            ->first();
        return $result;

    }
}
