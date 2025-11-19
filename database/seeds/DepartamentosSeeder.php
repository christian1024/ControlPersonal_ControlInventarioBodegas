<?php

use App\Model\CiudadesModel;
use App\Model\DepartamentosModel;
use App\Model\EmpleadosModel;
use App\Model\PaisesModel;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartamentosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        PaisesModel::create(['Pais' => 'Colombia', 'Codigo' => '57']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '5', 'Nombre' => 'ANTIOQUIA']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '8', 'Nombre' => 'ATLANTICO']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '11', 'Nombre' => 'BOGOTA']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '13', 'Nombre' => 'BOLIVAR']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '15', 'Nombre' => 'BOYACA']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '17', 'Nombre' => 'CALDAS']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '18', 'Nombre' => 'CAQUETA']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '19', 'Nombre' => 'CAUCA']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '20', 'Nombre' => 'CESAR']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '23', 'Nombre' => 'CORDOBA']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '25', 'Nombre' => 'CUNDINAMARCA']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '27', 'Nombre' => 'CHOCO']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '41', 'Nombre' => 'HUILA']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '44', 'Nombre' => 'LA GUAJIRA']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '47', 'Nombre' => 'MAGDALENA']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '50', 'Nombre' => 'META']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '52', 'Nombre' => 'NARIÑO']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '54', 'Nombre' => 'N. DE SANTANDER']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '63', 'Nombre' => 'QUINDIO']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '66', 'Nombre' => 'RISARALDA']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '68', 'Nombre' => 'SANTANDER']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '70', 'Nombre' => 'SUCRE']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '73', 'Nombre' => 'TOLIMA']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '76', 'Nombre' => 'VALLE DEL CAUCA']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '81', 'Nombre' => 'ARAUCA']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '85', 'Nombre' => 'CASANARE']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '86', 'Nombre' => 'PUTUMAYO']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '88', 'Nombre' => 'SAN ANDRES']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '91', 'Nombre' => 'AMAZONAS']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '94', 'Nombre' => 'GUAINIA']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '95', 'Nombre' => 'GUAVIARE']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '97', 'Nombre' => 'VAUPES']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '99', 'Nombre' => 'VICHADA']);
        DepartamentosModel::create(['IdPais' => '1', 'Codigo' => '3', 'Nombre' => 'OTROS']);

        DB::table('rrhh_estadocivil')->insert(array(
            array('EstadoCivil' => 'Soltero'),
            array('EstadoCivil' => 'Casado'),
            array('EstadoCivil' => 'Union Libre'),
            array('EstadoCivil' => 'Viudo'),
            array('EstadoCivil' => 'Divorciado')
        ));

        DB::table('rrhh_Areas')->insert(array(
            array('Area' => 'administrativa', 'estado' => '1'),
            array('Area' => 'ejecutiva', 'estado' => '1'),
            array('Area' => 'operativo', 'estado' => '1')
        ));

        DB::table('rrhh_Cargos')->insert(array(
            array('idArea' => '1','Cargo' => 'Profesional Adminsitrativo', 'estado' => '1'),
            array('idArea' => '1','Cargo' => 'Ingeniero de sistemas', 'estado' => '1'),
            array('idArea' => '1','Cargo' => 'Revisor Fiscal', 'estado' => '1'),
            array('idArea' => '1','Cargo' => 'Asesoria Revisoria Fiscal (Asesorias)', 'estado' => '1'),

            array('idArea' => '2','Cargo' => 'Asistente Presidencia ', 'estado' => '1'),
            array('idArea' => '2','Cargo' => 'Vicepresidente CSO', 'estado' => '1'),
            array('idArea' => '2','Cargo' => 'Asistente Gerencia', 'estado' => '1'),
            array('idArea' => '2','Cargo' => 'Gerente Administrativa General', 'estado' => '1'),

            array('idArea' => '3','Cargo' => 'Relaciones públicas e institucionales (Campo)', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Asistente Relaciones públicas e institucionales (Campo)', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Abogado -CL', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Jefe Auditores de campo', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auditores-Campo #1C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auditores-Campo #2C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auditores-Campo #1B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auditores-Campo #2B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auditores-Campo #3B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Servicios Generales', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Jefe de RRHH -  CL', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Coordinador de RRHH', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliar Nòmina', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Coordinadora de Reclutadores (Caldas)', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Reclutadores (Caldas) (Solo trabajan 4 meses al año)', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Coordinadora de Reclutadores (Bolivar)', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Reclutadores (Bolivar) (solo trabajan 4 meses en el año)', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Administraciòn de Personal-campo', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Administraciòn de Personal-campo', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliar administrativo - CL', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Coordinadores de Seguridad 1C - 2B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Personal de Seguridad Física 6C - 10B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliares Centro de Seguridad', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Personal Seguridad entradas, Salidas y Peatones Campamento', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Personal Seguridad Polvorines', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Gerente HSEQ', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliar HSEQ #1C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliar HSEQ #1B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Biólogo Flora- #1C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Biólogo Flora- #1B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => '4persxtitulo -la consigue director de seguridad', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Ambientales 4 por Zona', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'calidad 3 2 y 1  1 central 1-b 1c', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Gerente Adminstrativo   (Cgena)', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Asistente Gerencia', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'JEFE Operativo (Campo)#1CL', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'JEFE Operativo (Campo)#1BL', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Asistente Operativo (Campo)#1CL', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Asistente Operativo (Campo)#1BL', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Asistente Operativo (Campo)#2BL', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Capataces (Campo) 46C-81B-20Cc TTL-147', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Conductores (Campo) Volquetas', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Conductores (Campo) camionetas(60???)', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Eléctrico (Campo) #1C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Eléctrico (Campo) #2C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Eléctrico (Campo) #1B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Eléctrico (Campo) #2B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Eléctrico (Campo) #3B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Mecánico (Campo) #1C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Mecánico (Campo) #2C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Mecánico (Campo) #1B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Mecánico (Campo) #2B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Mecánico (Campo) #3B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliares Eléc(Campo) #1C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliares Eléc(Campo) #2C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliares Eléc(Campo) #1B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliares Eléc(Campo) #2B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliares Eléc(Campo) #3B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliares Eléc(Campo) #4B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliares Mec (Campo) #1C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliares Mec (Campo) #2C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliares Mec (Campo) #1B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliares Mec (Campo) #2B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliares Mec (Campo) #3B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliares Mec (Campo) #4B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Perforadores / Operarios 5,000 x turno', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'trabajadora social-ZONA -campo#1C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'trabajadora social-ZONA -campo#1B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Coordinadores de almacen - campo#1C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Coordinadores de almacen - campo#1B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Jefe Coordinador Mantenimiento', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Gerente de Transporte', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Coordinador Transporte (Campo)#1C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Coordinador Transporte (Campo)#1B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Coordinador Transporte (Campo)#2B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Jefe Transporte (Campo) #1C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Jefe Transporte (Campo) #1B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Coordinadores Combustible(Alba)', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Isleros campo#1C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Isleros campo#2C', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Isleros campo#1B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Isleros campo#2B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Isleros campo#3B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Isleros campo#4B', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Gerente de Operación', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Auxiliar contable', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Veedores', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Asistente de Gerencia', 'estado' => '1'),
            array('idArea' => '3','Cargo' => 'Coordinador administrativo', 'estado' => '1'),
        ));

        DB::table('rrhh_generos')->insert(array(
            array('Genero' => 'Masculino'),
            array('Genero' => 'Femenino')

        ));
        DB::table('rrhh_gruposanguineo')->insert(array(
            array('Rh' => 'A-'),
            array('Rh' => 'A+'),
            array('Rh' => 'AB-'),
            array('Rh' => 'AB+'),
            array('Rh' => 'B-'),
            array('Rh' => 'B+'),
            array('Rh' => 'O'),
            array('Rh' => 'O-'),
            array('Rh' => 'O+')
        ));
        DB::table('rrhh_tipoidentificacion')->insert(array(
            array('Identificacion' => 'Cedula'),
            array('Identificacion' => 'Cedula Extranjeria'),
            array('Identificacion' => 'Pasaporte'),
            array('Identificacion' => 'tarjeta Identidad'),
            array('Identificacion' => 'Nuip')
        ));

        DB::table('rrhh_tipopersona')->insert(array(
            array('TipoPersona' => 'Aspirante'),
            array('TipoPersona' => 'Empleado'),
            array('TipoPersona' => 'Contratista')
        ));
        DB::table('rrhh_tipovivienda')->insert(array(
            array('TipoVivienda' => 'Vivienda Familiar'),
            array('TipoVivienda' => 'Arriendo'),
            array('TipoVivienda' => 'Vivienda Propia Con hipoteca'),
            array('TipoVivienda' => 'Vivienda Propia Sin hipoteca'),
        ));
        DB::table('rrhh_tipocontrato')->insert(array(
            array('TipoContrato' => 'Indefinido'),
            array('TipoContrato' => 'Aprendizaje'),
            array('TipoContrato' => 'Temporal')
        ));


        /*User::query()->create([
            'name' => 'Aministrador',
            'email' => 'administrador@viccencigh.com',
            'password' => Hash::make('Administrador2020*'),
            'perfil' => '1'
        ]);
        User::query()->create([
            'name' => 'Empleado',
            'email' => 'empleado@viccencigh.com',
            'password' => Hash::make('Empleado2020*'),
        ]);
        User::query()->create([
            'name' => 'christian mauricio rodriguez rodriguez',
            'email' => 'cristancho807@gmail.com',
            'password' => Hash::make('Adminsistemas2020*')
        ]);*/

    }
}
