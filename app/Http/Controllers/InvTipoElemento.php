<?php

namespace App\Http\Controllers;

use App\ModelsInventario\CaracteristicasElemento;
use App\ModelsInventario\TipoElemento;
use Illuminate\Http\Request;

class InvTipoElemento extends Controller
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
        return view('Inventario.Elementos.TipoElemento', compact('tipoElementos'));
    }

    /*
     * Crear nuevo elemento
     */
    function elementSave(Request $request)
    {
        $request->validate([
            'Elemento' => 'required'
        ]);
        $create = TipoElemento::query()
            ->create([
                'nombre' => $request->get('Elemento')
            ]);
        if ($create) {
            return redirect(route('IndexTipoElemento'))->with('tiket', $create->id);

        } else {
            return redirect(route('IndexTipoElemento'))->with('no', 'No fue posible crear el elemento');
        }

    }

    /*
     * editar elemento
     */
    function elementSaveEdit(Request $request)
    {
        $request->validate([
            'Elemento' => 'required',
            'id' => 'required'
        ]);
        $create = TipoElemento::query()
            ->where('id', $request->get('id'))
            ->update([
                'nombre' => $request->get('Elemento')
            ]);
        if ($create) {
            return redirect(route('IndexTipoElemento'))->with('edit', 'El elemento se edito correctamente');

        } else {
            return redirect(route('IndexTipoElemento'))->with('no', 'No fue posible crear el elemento');
        }

    }

    /*
     * vista caracteristicas elemento
     */
    function viewCaractristicasElement($id)
    {
        $elemento = TipoElemento::query()->where('id', $id)->first();
        $caracteristicas = CaracteristicasElemento::query()->where('id_elemento', $id)->get();
        return view('Inventario.Elementos.CaracteristicasElemento', compact('caracteristicas', 'elemento'));
    }

    /*
     * crear caracteristica
     */
    function NewCaracteristicas(Request $request)
    {
        $request->validate([
            'Caracteristica' => 'required',
            'requerido' => 'required',
            'elemento' => 'required',
        ]);
        $existe = CaracteristicasElemento::query()
            ->where('caracteristica', $request->get('Caracteristica'))
            ->where('id_elemento', $request->get('elemento'))
            ->first();
        if ($existe) {
            return back()->with('no', 'No fue posible crear la caracteristica');
        }
        $create = CaracteristicasElemento::query()
            ->create([
                'caracteristica' => $request->get('Caracteristica'),
                'requerido' => $request->get('requerido'),
                'id_elemento' => $request->get('elemento'),

            ]);
        if ($create) {
            return back()->with('tiket', $create->id);
        } else {
            return back()->with('no', 'No fue posible crear la caracteristica');
        }
    }

    /*
     * editar caracteristica
     */
    function EditCaracteristicas(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'Caracteristica' => 'required',
            'requerido' => 'required',
        ]);
        $existe = CaracteristicasElemento::query()
            ->where('caracteristica', $request->get('Caracteristica'))
            ->where('id_elemento', $request->get('elemento'))
            ->first();
        if ($existe) {
            return back()->with('no', 'No fue posible crear la caracteristica');
        }
        $create = CaracteristicasElemento::query()
            ->where('id', $request->get('id'))
            ->update([
                'caracteristica' => $request->get('Caracteristica'),
                'requerido' => $request->get('requerido'),

            ]);
        if ($create) {
            return back()->with('edit', 'La caracteristica se guardo correctamente');
        } else {
            return back()->with('no', 'No fue posible crear la caracteristica');
        }
    }
}
