<?php

namespace App\Http\Controllers;

use App\ModelsInventario\Almacen;
use App\ModelsInventario\CaracteristicasElemento;
use App\ModelsInventario\Elemento;
use App\ModelsInventario\ElementosAlmacen;
use App\ModelsInventario\TipoElemento;
use App\User;
use Illuminate\Http\Request;

class InvElemetosController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /*
     * vista tipo de elementos
     */
    function index()
    {
        $tipoElementos = TipoElemento::all();
        return view('Inventario.Elementos.CrearElemento', compact('tipoElementos'));
    }

    /*
     * retornar la vista de crear elemento
     */
    function viewCreateElemento($idTipo)
    {
        $elemento = TipoElemento::query()->where('id', $idTipo)->first();
        $almacenes = Almacen::all();
        $users = User::all();
        if ($elemento) {
            $caracteristicas = CaracteristicasElemento::query()->where('id_elemento', $idTipo)->get();
            return view('Inventario.Elementos.CrearElementoView', compact('caracteristicas', 'users', 'elemento', 'almacenes'));
        }
    }

    /*
     * Crear elemento
     */
    function SaveElement(Request $request)
    {
        if ($request->ajax()) {
            $create = Elemento::query()
                ->create([
                    'id_almacen' => $request->get('AlmacenId'),
                    'id_elemento' => $request->get('TipoElemento'),
                    'creado_por' => auth()->user()->id,
                    'asignado_a' => $request->get('AsignadoId'),
                ]);
            if ($create) {
                $caracteristicas = CaracteristicasElemento::query()->where('id_elemento', $request->get('TipoElemento'))->get();
                if ($caracteristicas) {
                    foreach ($caracteristicas as $caracteristica) {
                        ElementosAlmacen::query()->create([
                            'id_elemento' => $create->id,
                            'id_caracteristicas' => $caracteristica->id,
                            'valor' => $request->get($caracteristica->id),
                        ]);
                    }
                }
                return response()->json([
                    'ok' => 1
                ]);
            }
        }
    }

    /*
     * Eliminar
     */
    function delete($id)
    {
        $idElemento = decrypt($id);
        $delete = Elemento::query()->where('id', $idElemento)
            ->update([
                'eliminado_por' => auth()->user()->id
            ]);
        if ($delete) {
            return response()->json([
                'ok' => 1,
                'r' => $idElemento
            ]);
        }
    }

    /*
     * Actualizar
     */
    function UpdateAsignacion(Request $request)
    {
        $idElemento = decrypt($request->get('id'));
        $delete = Elemento::query()->where('id', $idElemento)
            ->update([
                'asignado_a' => ($request->get('AsignadoId') == 'null') ? null : $request->get('AsignadoId')
            ]);
        if ($delete) {
            return response()->json([
                'ok' => 1,
                'r' => $idElemento
            ]);
        }
    }

}
