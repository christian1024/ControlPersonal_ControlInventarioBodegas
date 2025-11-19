<?php

namespace App\Http\Controllers;

use App\Model\DepartamentosModel;
use App\ModelsInventario\Almacen;
use Illuminate\Http\Request;

class InvSedeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /*
     * Vista de crear
     */
    function ViewCreate()
    {
        $departamentos = DepartamentosModel::all();
        $almacenes = Almacen::getAlmacenes();
        return view('Inventario.sede.Create', compact('departamentos', 'almacenes'));
    }

    /*
     * Crear sede
     */
    function CreateSede(Request $request)
    {
        if ($request->get('id') != 0) {
            $request->validate([
                'id' => 'required',
                'Nombre' => 'required',
                'Pais' => 'required',
                'Departamento' => 'required',
                'Ciudad' => 'required',
            ]);
            $create = Almacen::query()
                ->where('id', $request->get('id'))
                ->update([
                    'nombre' => $request->get('Nombre'),
                    'id_cuidad' => $request->get('Ciudad'),
                ]);
            if ($create) {
                return redirect(route('ViewCreateAlmacen'))->with('tiket', 'ok');

            } else {
                return redirect(route('ViewCreateAlmacen'))->with('no', 'No fue posible crear el almacén');
            }
        } else {
            $request->validate([
                'Nombre' => 'required',
                'Pais' => 'required',
                'Departamento' => 'required',
                'Ciudad' => 'required',
            ]);
            $create = Almacen::query()
                ->create([
                    'nombre' => $request->get('Nombre'),
                    'id_cuidad' => $request->get('Ciudad'),
                ]);
            if ($create) {
                return redirect(route('ViewCreateAlmacen'))->with('tiket', $create->id);

            } else {
                return redirect(route('ViewCreateAlmacen'))->with('no', 'No fue posible crear el almacén');
            }
        }
    }

    /*
     * Eliminar sede
     */
    function delete($id)
    {
        $idSede = decrypt($id);
        $delete = Almacen::query()->where('id', $idSede)->delete();
        if ($delete) {
            return back()->with('delete', 'La eliminación se realizó correctamente');
        }
    }

    /*
     * Crear sede
     */
    function EditSede(Request $request)
    {

    }
}
