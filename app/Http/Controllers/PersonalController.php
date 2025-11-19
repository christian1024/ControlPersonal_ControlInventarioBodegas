<?php

namespace App\Http\Controllers;

use App\Model\Afiliacion;
use App\Model\AreasModel;
use App\Model\CargosModel;
use App\Model\CiudadesModel;
use App\Model\DepartamentosModel;
use App\Model\EmpleadosModel;
use App\Model\ExperienciaLaboralModel;
use App\Model\IdiomasModel;
use App\Model\InformacionAcademia;
use App\Model\SeguridadSocial;
use App\User;
use mysql_xdevapi\Table;
use Response;
use PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use function PHPUnit\Framework\StaticAnalysis\HappyPath\AssertIsArray\consume;


class PersonalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function VistaPersonal()
    {
        $deparamentos = DepartamentosModel::all();
        $Ciudades = CiudadesModel::all();
        $Users = User::all();

        $areas = AreasModel::all();

        $Empleados = DB::table('users as us')
            ->join('rrhh_empleados as em', 'em.idUsers', '=', 'us.id')
            ->join('rrhh_areas as ar', 'ar.id', '=', 'em.IdArea')
            ->join('rrhh_cargos as car', 'car.id', '=', 'em.IdCargo')
            ->select([
                'us.name',
                'em.NumeroDocumento',
                'ar.Area',
                'car.Cargo',

            ])
            ->where('em.estado', '=', 1)
            ->get();
        //dd($Empleados);
        return view('Personal.Personal', compact('deparamentos', 'Ciudades', 'Users', 'Empleados', 'areas'));
    }

    public function crearEmpleados(Request $request)
    {
       // dd($request->all());
        $request->validate([
            "Tipo_Doc" => 'required',
            "Numero_Documento" => 'required',
            "Fecha_Expedicion" => 'required',
            "Fecha_Nacimiento" => 'required',
            "name" => 'required',
            "RH" => 'required',
            "Genero" => 'required',
            "movil" => 'required',
            "IDpaisNa" => 'required',
            "Departamento_NacimientoNa" => 'required',
            "Ciudad_NacimientoNa" => 'required',
            "DireccionRecidencia" => 'required',
            "BarrioRecidencia" => 'required',
            "IDpaisReci" => 'required',
            "Departamento_Recidencia" => 'required',
            "Ciudad_Recidencia" => 'required',
            "Tipo_Vivienda" => 'required',
            "LibretaMilitar" => 'required',
            "Departamento_Expedicion" => 'required',
            "Ciudad_Expedicion" => 'required',
            "Ciudad_Laboral" => 'required',
            "Tipo_Persona" => 'required',
            "Estado_Civil" => 'required',
            "Fecha_Inicio_laboral" => 'required',
            "Area" => 'required',
            "idCargos" => 'required',
            "TipoContrato" => 'required',
            "Fecha_Inicio_Contrato" => 'required',
            "Correo" => 'required',
            "password" => 'required',
            "IdiomaNativo" => 'required',
            "img" => 'required',
            "HojaVida" => 'required',
        ]);

        if (empty($request->file('img'))) {
            $nameimg = '';
        } else {
            $file = $request->file('img');
            $nameimg = $request->get('Numero_Documento') . $file->getClientOriginalName();
            $file->move(public_path() . '/FotosEmpleados/', $nameimg);
        }
        if (empty($request->file('HojaVida'))) {
            $namehJ = '';
        } else {
            $file = $request->file('HojaVida');
            $namehJ = $request->get('Numero_Documento') . $file->getClientOriginalName();
            $file->move(public_path() . '/HojasVidaFisicas/', $namehJ);
        }

        $IdUser =User::create([
            'name' => $request['name'],
            'email' => $request['Correo'],
            'password' => Hash::make($request['password'])
        ]);

        //$IdUser = User::select('id')->where('email', '=', $request->get('Correo'))->first();
        //dd($IdUser->id);

        EmpleadosModel::create([
            'NumeroDocumento' => $request->get('Numero_Documento'),
            'FechaNacimiento' => $request->get('Fecha_Nacimiento'),
            'TelefonoMovil' => $request->get('Movil'),
            'TelefonoFijo' => $request->get('Fijo'),
            'DireccionRecidencia' => $request->get('DireccionRecidencia'),
            'BarrioRecidencia' => $request->get('BarrioRecidencia'),
            'LibretaMilitar' => $request->get('LibretaMilitar'),
            'DistritoClase' => $request->get('Distrito'),
            'FechaExpedicionCedula' => $request->get('Fecha_Expedicion'),
            'FechaIncio' => $request->get('Fecha_Inicio_laboral'),
            'FechaIncioContrato' => $request->get('Fecha_Inicio_Contrato'),
            'NumeroContrato' => $request->get('Numero_Contrato'),
            'idTipoDocumento' => $request->get('Tipo_Doc'),
            'idUsers' => $IdUser->id,
            'idGenero' => $request->get('Genero'),
            'idPaisNacimiento' => $request->get('IDpaisNa'),
            'idDepartamentoNacimiento' => $request->get('Departamento_NacimientoNa'),
            'idCiudadNacimiento' => $request->get('Ciudad_NacimientoNa'),
            'idTipoPersona' => $request->get('Tipo_Persona'),
            'idEstadoCivil' => $request->get('Estado_Civil'),
            'idPaisResidencia' => $request->get('IDpaisReci'),
            'idDepartamentoResidencia' => $request->get('Departamento_Recidencia'),
            'idCiudadResidencia' => $request->get('Ciudad_Recidencia'),
            'idTipoVivienda' => $request->get('Tipo_Vivienda'),
            'idGrupoSanguineo' => $request->get('RH'),
            'idDepartamentoExpedicion' => $request->get('Departamento_Expedicion'),
            'idCiudadExpedicion' => $request->get('Ciudad_Expedicion'),
            'idCiudadLaboral' => $request->get('Ciudad_Laboral'),
            'IdCargo' => $request->get('idCargos'),
            'IdArea' => $request->get('Area'),
            'IdTipoContrato' => 1,
            'estado' => 1,
            'imagen' => $nameimg,
            'hojavida' => $namehJ,
            'idiomaNativo' => $request->get('IdiomaNativo'),
        ]);
        DB::table('permission_user')->insert([
            ['permission_id' => 1, 'user_id' => $IdUser->id],
            ['permission_id' => 3, 'user_id' => $IdUser->id],
            ['permission_id' => 6, 'user_id' => $IdUser->id],
            ['permission_id' => 7, 'user_id' => $IdUser->id],
            ['permission_id' => 8, 'user_id' => $IdUser->id],
            ['permission_id' => 10, 'user_id' => $IdUser->id]
        ]);

        session()->flash('creado', 'creado');
        return back()->with('creado', '');
    }

    /**************************** funciones Detalles Empleado **************************/

    public function DetallesEmpleado($Dato)
    {
        //dd(base64_decode($Dato));

        $documento = DB::table('rrhh_tipoidentificacion')->select('id', 'Identificacion')->get();
        $rhs = DB::table('rrhh_gruposanguineo')->select('id', 'Rh')->get();
        $Generos = DB::table('rrhh_generos')->select('id', 'Genero')->get();
        $pais = DB::table('rrhh_pais')->select('id', 'Pais')->get();
        $tipoViviendas = DB::table('rrhh_tipovivienda')->select('id', 'TipoVivienda')->get();
        $tipoPersonas = DB::table('rrhh_tipopersona')->select('id', 'TipoPersona')->get();
        $Estodocicils = DB::table('rrhh_estadocivil')->select('id', 'EstadoCivil')->get();

        $contratos = DB::table('rrhh_tipocontrato')->select('id', 'TipoContrato')->get();

        $deparamentos = DepartamentosModel::all();
        $Ciudades = CiudadesModel::all();
        $areas = AreasModel::all();
        $cargos = CargosModel::all();

        $detalles = DB::table('rrhh_empleados as em')
            ->join('users as us', 'us.id', '=', 'em.idUsers')
            ->select([
                'em.*',
                'us.*'
            ])
            ->where('em.NumeroDocumento', base64_decode($Dato))
            ->first();
//dd($detalles);
        $estudios = DB::table('rrhh_informacion_academica as ido')
            ->join('rrhh_empleados as em', 'em.id', '=', 'ido.idEmpleado')
            ->select([
                'ido.*'
            ])
            ->where('em.NumeroDocumento', base64_decode($Dato))
            ->get();

        $idiomas = DB::table('rrhh_idiomas as ido')
            ->join('rrhh_empleados as em', 'em.id', '=', 'ido.idEmpleado')
            ->select([
                'ido.*'
            ])
            ->where('em.NumeroDocumento', base64_decode($Dato))
            ->get();
        $SeguridadSocial = DB::table('rrhh_seguridad_social')
            ->join('rrhh_empleados as em', 'em.id', '=', 'rrhh_seguridad_social.idEmpleado')
            ->join('rrhh_afiliaciones', 'rrhh_afiliaciones.id', '=', 'rrhh_seguridad_social.id')
            ->select([
                'seguridadSocialTable',
                'PensionCompartia',
                'MesaPensionalSuspendida',
                'PagoExtranjero',
                'TipoAfiliacio',
                'entidad',
                'FechaAfiliacion',
            ])
            ->where('em.NumeroDocumento', base64_decode($Dato))
            ->get();
        //dd($SeguridadSocial);
        $Exlaborals = DB::table('rrhh_experiencia_laboral as Exlab')
            ->join('rrhh_empleados as em', 'em.id', '=', 'Exlab.idEmpleado')
            ->join('rrhh_departamentos as dp', 'dp.id', '=', 'Exlab.idDepartamento')
            ->join('rrhh_ciudades as cd', 'cd.id', '=', 'Exlab.idCiudad')
            ->select([
                'Exlab.*',
                'dp.Nombre as NombreDepar',
                'cd.Nombre as NombreCiud'
            ])
            ->where('em.NumeroDocumento', base64_decode($Dato))
            ->get();
        //dd($Exlaborals);
        return view('Personal.DetallesEmpleado',
            compact('detalles', 'documento', 'rhs', 'Generos', 'pais', 'tipoViviendas', 'tipoPersonas', 'deparamentos',
                'Ciudades', 'Estodocicils', 'idiomas', 'Exlaborals', 'areas', 'contratos', 'cargos', 'estudios', 'SeguridadSocial'));


    }

    public function updateEmpleados(Request $request)
    {
        //dd($request->all());
        $request->validate([
            'Tipo_Doc' => 'required',
            'Numero_Documento' => 'required',
            'Fecha_Expedicion' => 'required',
            'Fecha_Nacimiento' => 'required',
            'name' => 'required',
            'RH' => 'required',
            'Genero' => 'required',
            'IDpaisNa' => 'required',
            'Departamento_NacimientoNa' => 'required',
            'Ciudad_NacimientoNa' => 'required',
            'DireccionRecidencia' => 'required',
            'BarrioRecidencia' => 'required',
            'IDpaisReci' => 'required',
            'Departamento_Recidencia' => 'required',
            'Ciudad_Recidencia' => 'required',
            'Tipo_Vivienda' => 'required',
            'LibretaMilitar' => 'required',
            'Departamento_Expedicion' => 'required',
            'Ciudad_Expedicion' => 'required',
            'Ciudad_Laboral' => 'required',
            'Tipo_Persona' => 'required',
            'Estado_Civil' => 'required',
            'Fecha_Inicio_laboral' => 'required',
            'Fecha_Inicio_Contrato' => 'required',
        ]);
        $iduser = EmpleadosModel::select('idUsers')->where('NumeroDocumento', $request->get('Numero_Documento'))->first();
        //dd($iduser->idUsers);

        EmpleadosModel::where('NumeroDocumento', '=', $request->get('Numero_Documento'))
            ->update([
                'FechaNacimiento' => $request->get('Fecha_Nacimiento'),
                'TelefonoMovil' => $request->get('movil'),
                'TelefonoFijo' => $request->get('fijo'),
                'DireccionRecidencia' => $request->get('DireccionRecidencia'),
                'BarrioRecidencia' => $request->get('BarrioRecidencia'),
                'LibretaMilitar' => $request->get('LibretaMilitar'),
                'DistritoClase' => $request->get('Distrito'),
                'FechaExpedicionCedula' => $request->get('Fecha_Expedicion'),
                'FechaIncio' => $request->get('Fecha_Inicio_laboral'),
                'FechaIncioContrato' => $request->get('Fecha_Inicio_Contrato'),
                'NumeroContrato' => $request->get('Numero_Contrato'),
                'idTipoDocumento' => $request->get('Tipo_Doc'),
                'idGenero' => $request->get('Genero'),
                'idPaisNacimiento' => $request->get('IDpaisNa'),
                'idDepartamentoNacimiento' => $request->get('Departamento_NacimientoNa'),
                'idCiudadNacimiento' => $request->get('Ciudad_NacimientoNa'),
                'idTipoPersona' => $request->get('Tipo_Persona'),
                'idEstadoCivil' => $request->get('Estado_Civil'),
                'idPaisResidencia' => $request->get('IDpaisReci'),
                'idDepartamentoResidencia' => $request->get('Departamento_Recidencia'),
                'idCiudadResidencia' => $request->get('Ciudad_Recidencia'),
                'idTipoVivienda' => $request->get('Tipo_Vivienda'),
                'idGrupoSanguineo' => $request->get('RH'),
                'idDepartamentoExpedicion' => $request->get('Departamento_Expedicion'),
                'idCiudadExpedicion' => $request->get('Ciudad_Expedicion'),
                'idCiudadLaboral' => $request->get('Ciudad_Laboral'),
                'IdCargo' => $request->get('idCargos'),
                'IdArea' => $request->get('Area'),
                'IdTipoContrato' => 1
            ]);
        User::where('id', '=', $iduser->idUsers)
            ->update([
                'name' => $request->get('name')
            ]);
        return redirect('/Detalles/' . base64_encode($request->get('Numero_Documento')) . '/empelado');
    }


    public function NewIdioma(Request $request)
    {
        //dd($request->all());
        $IEmpleado = EmpleadosModel::select('id')->where('NumeroDocumento', '=', $request->get('id'))->first();

        $create = IdiomasModel::create([
            'idEmpleado' => $IEmpleado->id,
            'idiomaAdicionalHablado' => $request->get('IdiomaAdicional'),
            'NivelIdiomaHablado' => $request->get('NivelIdiomaPronunciacion'),
            'NivelIdiomaLectura' => $request->get('NivelIdiomaLectura'),
            'NivelIdiomaEscrito' => $request->get('NivelIdiomaEscritura')
        ]);
        if ($create) {
            return redirect('/Detalles/' . base64_encode($request->get('id')) . '/empelado');
        }

    }

    public function NewExperiencialaboral(Request $request)
    {
        // dd($request->all());
        $IEmpleado = EmpleadosModel::select('id')->where('NumeroDocumento', '=', $request->get('id'))->first();

        $create = ExperienciaLaboralModel::create([
            'idEmpleado' => $IEmpleado->id,
            'empresa' => $request->get('Empresa'),
            'cargo' => $request->get('Cargo'),
            'FechaIngreso' => $request->get('FechaIngreso'),
            'FechaRetiro' => $request->get('FechaRetiro'),
            'JefeInmediato' => $request->get('jefe'),
            'TelefonoJefe' => $request->get('Numjefe'),
            'Funciones' => $request->get('Funcion'),
            'direccion' => $request->get('Direccion'),
            'TelefonoEmpresa' => $request->get('TelEmpresa'),
            'MotivoRetiro' => $request->get('MotivoRetiro'),
            'Observacion' => $request->get('Observacion'),
            'idDepartamento' => $request->get('Departamentompre'),
            'idCiudad' => $request->get('Ciudadempre')
        ]);
        if ($create) {
            return redirect('/Detalles/' . base64_encode($request->get('id')) . '/empelado');
        }

    }

    public function descargarhoja($dato)
    {

        $file = public_path() . '/HojasVidaFisicas/' . $dato;

        $headers = array(
            'Content-Type: application/pdf',
        );
        return Response::download($file, 'HojadeVida.pdf', $headers);
    }

    public function inactivarEmpleado($dato)
    {
        //dd($dato);
        EmpleadosModel::where('NumeroDocumento', base64_decode($dato))->update(['estado' => 0]);
        return redirect('/Personal');
    }

    public function newinfoAcademica(Request $request)
    {
        //dd($request->all());
        $IEmpleado = EmpleadosModel::select('id')->where('NumeroDocumento', '=', $request->get('id'))->first();

        $create = InformacionAcademia::create([
            'idEmpleado' => $IEmpleado->id,
            'Institucion' => $request->get('Instituto'),
            'Titulo' => $request->get('Titulo'),
            'FechaFinal' => $request->get('FechaFinalizacion'),
        ]);
        if ($create) {
            return redirect('/Detalles/' . base64_encode($request->get('id')) . '/empelado');
        }
    }

    public function newSeguridadSocial(Request $request)
    {
        //dd($request->all());
        $IEmpleado = EmpleadosModel::select('id')->where('NumeroDocumento', '=', $request->get('id'))->first();

        $create = Afiliacion::create([
            'idEmpleado' => $IEmpleado->id,
            'TipoAfiliacio' => $request->get('TipoAfiliacion'),
            'entidad' => $request->get('Entidad'),
            'FechaAfiliacion' => $request->get('FechaFinalizacion'),
        ]);
        $create = SeguridadSocial::create([
            'idEmpleado' => $IEmpleado->id,
            'seguridadSocialTable' => $request->get('RiesgoProfesional'),
            'PensionCompartia' => $request->get('radioCom'),
            'MesaPensionalSuspendida' => $request->get('radioSus'),
            'PagoExtranjero' => $request->get('radioExte'),
        ]);
        if ($create) {
            return redirect('/Detalles/' . base64_encode($request->get('id')) . '/empelado');
        }
    }

    /***************************** FUNCIONES PARA VALIDAR SI EL EMPLEADO EXISTE **************************/

    public function ExisteEmpleado(Request $request)
    {
        //dd($request->all());
        $existe = EmpleadosModel::where('NumeroDocumento', $request->get('dato'))->first();
        if ($existe) {
            return response()->json([
                'ok' => 1
            ]);
        }
    }

    public function ExisteEmail(Request $request)
    {
        //dd($request->all());
        $existe = User::where('email', $request->get('dato'))->first();
        if ($existe) {
            return response()->json([
                'ok' => 1
            ]);
        }
    }

    function carne($NumeroDocumento)
    {

        //$IEmpleado = EmpleadosModel::select('imagen')->where('NumeroDocumento', '=', $NumeroDocumento)->first();
        $detalles = DB::table('rrhh_empleados as em')
            ->join('users as us', 'us.id', '=', 'em.idUsers')
            ->join('rrhh_gruposanguineo as rh', 'rh.id', '=', 'em.idGrupoSanguineo')
            ->select([
                'em.*',
                'us.*',
                'rh.Rh',
            ])
            ->where('em.NumeroDocumento', '=', $NumeroDocumento)
            ->first();
//dd($detalles);
//dd($IEmpleado);
        //return view('Personal.carnet',compact('detalles'));
        $view = PDF::loadView('Personal.carnet', compact('detalles'));
        $view->setPaper([0, 0, 205, 323], 'portrait');
        //$view = PDF::loadView('Personal.carnet', compact('detalles'))->setPaper([0, 0, 305, 323], 'portrait');
        return $view->stream('CARNET.pdf');

        //return view('Personal.carnet', compact('detalles'));

    }

    /***************************** FUNCIONES PARA LLENAR  SELECT DINAMICOS **************************/
    public function Departamentos(Request $request)
    {
        //dd($request->all());
        if ($request->ajax()) {
            $ciudades = DepartamentosModel::where('IdPais', $request['Pais'])->get();

            //dd($ciudades);
            return response()->json(['Data' => $ciudades]);
        }
    }

    public function Ciudades(Request $request)
    {
        if ($request->ajax()) {
            $ciudades = CiudadesModel::where('IdDepartamento', $request['Depar'])->get();
            return response()->json(['Data' => $ciudades]);
        }

    }

    public function Areas(Request $request)
    {
        if ($request->ajax()) {
            $Cargos = CargosModel::where('IdArea', $request['dato'])->get();
            return response()->json(['Data' => $Cargos]);
        }

    }
}
