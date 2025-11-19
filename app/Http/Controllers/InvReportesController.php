<?php

namespace App\Http\Controllers;

use App\ModelsInventario\Almacen;
use App\ModelsInventario\Elemento;
use App\ModelsInventario\ElementosAlmacen;
use App\ModelsInventario\TipoElemento;
use App\User;
use PDF;
use CodeItNow\BarcodeBundle\Utils\BarcodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvReportesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /*
     * Vista reporte principal
     */
    function index()
    {
        $sedes = Almacen::all();
        $tipoElementos = TipoElemento::all();
        return view('Inventario.Reportes.General', compact('sedes', 'tipoElementos'));
    }

    /*
     * Vista reporte fechas
     */
    function ViewReporteFechas()
    {
        return view('Inventario.Reportes.ConsultaPorFecha');
    }

    /*
     * retornar inventario
     */
    function reporte($idAlmacen, $idElemento)
    {
        $reports = Elemento::reporte($idAlmacen, $idElemento);
        return view('Inventario.Elementos.TablaInventario', compact('reports'));
    }

    /*
     * retornar inventario
     */
    function reporteporFecha($fechaIni, $fechaFin)
    {
        $reports = Elemento::reporteporFecha($fechaIni, $fechaFin);
        $ruta = route('EtiqutasporFecha', ['fechaIni' => $fechaIni, 'fechaFin' => $fechaFin]);
        return view('Inventario.Elementos.TablaInventario', compact('reports', 'ruta'));
    }

    /*
     * retornar inventario
     */
    function EtiqutasporFecha($fechaIni, $fechaFin)
    {
        $etiquetas = Elemento::query()
            ->select(DB::raw('LPAD(id, 12, 0) as id_inventarios'))
            ->whereNull('eliminado_por')
            ->where('created_at', '>=', $fechaIni)
            ->where('created_at', '<=', $fechaFin . ' 23:59:00')
            ->get();
        $codes = [];
        if ($etiquetas) {
            $barcode = new BarcodeGenerator();
            foreach ($etiquetas as $etiqueta) {
                $barcode->setText($etiqueta->id_inventarios);
                $barcode->setType(BarcodeGenerator::Code128);
                $barcode->setScale(2);
                $barcode->setThickness(25);
                $barcode->setFontSize(10);
                $codes[] = $barcode->generate();
            }


        }
        $view = PDF::loadView('Inventario.Reportes.PdfEtiquetas', compact('codes'));
        $view->setPaper('letter', 'portrait');
        return $view->stream('Etiquetas.pdf');
    }

    /*
     * Caracteristicas
     */
    static function caracteristicas($id)
    {
        $caracteristicas = ElementosAlmacen::caracteristicas($id);
        return $caracteristicas;
    }

    /*
    * Vista para buscar inventario
    */
    function ViewSearchInventario()
    {
        return view('Inventario.Reportes.ConsultNInventario');
    }

    /*
    * Vista para buscar inventario
    */
    function SearchInventario(Request $request)
    {
        $request->validate([
            'numero' => 'required'
        ]);
        $users = User::all();
        $result = Elemento::NuInventario($request->get('numero'));
        $code = 1;
        if ($result) {
            $barcode = new BarcodeGenerator();
            $barcode->setText($result->id_inventarios);
            $barcode->setType(BarcodeGenerator::Code128);
            $barcode->setScale(2);
            $barcode->setThickness(25);
            $barcode->setFontSize(10);
            $code = $barcode->generate();
        }

        return view('Inventario.Reportes.ConsultNInventario', compact('result', 'code', 'users'));
    }


}
