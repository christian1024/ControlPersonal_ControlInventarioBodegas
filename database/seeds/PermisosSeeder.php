<?php

use App\Model\EmpleadosModel;
use App\User;
use Caffeinated\Shinobi\Models\Permission;
use Caffeinated\Shinobi\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PermisosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::query()->create([
            'name' => 'Aministrador',
            'email' => 'administrador@viccencigh.com',
            'password' => Hash::make('Administrador2020*'),
            'perfil' => '1'
        ]);
        User::query()->create([
            'name' => 'Empleadouno',
            'email' => 'empleadouno@viccencigh.com',
            'password' => Hash::make('Empleado2020*'),
        ]);
        User::query()->create([
            'name' => 'Empleadodos',
            'email' => 'empleadodos@viccencigh.com',
            'password' => Hash::make('Empleado2020*'),
        ]);
        User::query()->create([
            'name' => 'Empleadotres',
            'email' => 'empleadotres@viccencigh.com',
            'password' => Hash::make('Empleado2020*'),
        ]);

        /************************** nuevos usuarios viccenci *****************************************************/
        User::query()->create([
            'name' => 'Sandra Maritza Franklin',
            'email' => 'Viccenci.cso@gmail.com',
            'password' => Hash::make('Smaritza2020*'),
        ]);
        User::query()->create([
            'name' => 'JAVIER MAURICIO GOMEZ',
            'email' => 'JMGOMEZF@HOTMAIL.COM',
            'password' => Hash::make('Jmaurici2020.'),
        ]);
        User::query()->create([
            'name' => 'JOSE MIGUEL CEBALLOS FORERO',
            'email' => 'Gerencia@kananceingenieria.com',
            'password' => Hash::make('Jmiguel2020*.'),
        ]);


        /************************************* PERMISOS MENUS ******************************************************/

        Permission::query()->create(['name' => 'menu RRHH', 'slug' => 'menuRRHH', 'description' => 'acceder al menu Personal']);
        Permission::query()->create(['name' => 'menu Inventario', 'slug' => 'menuINV', 'description' => 'acceder al menu inventario']);

        /************************************* PERMISOS SUB MENUS **************************************************/

        Permission::query()->create(['name' => 'menu sub RRHH', 'slug' => 'SubMenuRRHH', 'description' => 'acceder al sub menu de personal']);
        Permission::query()->create(['name' => 'menu sub Inventario', 'slug' => 'SubMenuINV', 'description' => 'acceder al sub menu de inventario']);

        /************************************* PERMISOS Vistas Finales **************************************************/

        Permission::query()->create(['name' => 'crear funcionario', 'slug' => 'CrearFuncionario', 'description' => 'Vista creacion funcionario']);
        Permission::query()->create(['name' => 'Tabla Detalles funcionario', 'slug' => 'TablaDetallesFuncionario', 'description' => 'Vista Tabla Detalles funcionario']);
        Permission::query()->create(['name' => 'boton Detalles funcionario', 'slug' => 'BtnDetallesFuncionario', 'description' => 'boton Detalles funcionario']);
        Permission::query()->create(['name' => 'Imprimir Carnet funcionario', 'slug' => 'BtnCarnetFuncionario', 'description' => 'boton Carnet funcionario']);
        Permission::query()->create(['name' => 'Inactivar funcionario', 'slug' => 'BtnInactivarFuncionario', 'description' => 'boton Inactivar funcionario']);
        Permission::query()->create(['name' => 'Acciones tabla funcionarios', 'slug' => 'FilaAcciones', 'description' => 'Fila acciones de la tabla de los funcionarios ']);


        Role::query()->create(['name'=>'Admin', 'slug'=>'Admin', 'special'=>'ALL-ACCESS']);


        EmpleadosModel::query()->create([
            'NumeroDocumento' => '1111111111',
            'FechaNacimiento' => '2020-04-13',
            'TelefonoMovil' => '3107777777',
            'TelefonoFijo' => '8853059',
            'DireccionRecidencia' => 'carrera 7 A#3-28',
            'BarrioRecidencia' => 'Bogota',
            'LibretaMilitar' => 'NO',
            'FechaExpedicionCedula' => '2020-04-13',
            'FechaIncio' => '2020-04-13',
            'FechaIncioContrato' => '2020-04-13',
            'NumeroContrato' => 'A000001',
            'idTipoDocumento' => 1,
            'idUsers' => 2,
            'idGenero' => 1,
            'idPaisNacimiento' => 1,
            'idDepartamentoNacimiento' => 3,
            'idCiudadNacimiento' => 3,
            'idTipoPersona' =>2,
            'idEstadoCivil' => 1,
            'idPaisResidencia' => 1,
            'idDepartamentoResidencia' => 3,
            'idCiudadResidencia' => 149,
            'idTipoVivienda' => 1,
            'idGrupoSanguineo' => 2,
            'idDepartamentoExpedicion' => 3,
            'idCiudadExpedicion' => 149,
            'idCiudadLaboral' => 553,
            'IdCargo' => 9,
            'IdArea' => 3,
            'IdTipoContrato' => 1,
            'estado' => 1,
            'idiomaNativo' => 'Español'
        ]);

        EmpleadosModel::query()->create([
            'NumeroDocumento' => '2222222',
            'FechaNacimiento' => '2020-04-13',
            'TelefonoMovil' => '3107777777',
            'TelefonoFijo' => '8853059',
            'DireccionRecidencia' => 'carrera 7 A#3-28',
            'BarrioRecidencia' => 'Bogota',
            'LibretaMilitar' => 'NO',
            'FechaExpedicionCedula' => '2020-04-13',
            'FechaIncio' => '2020-04-13',
            'FechaIncioContrato' => '2020-04-13',
            'NumeroContrato' => 'A000001',
            'idTipoDocumento' => 1,
            'idUsers' => 3,
            'idGenero' => 1,
            'idPaisNacimiento' => 1,
            'idDepartamentoNacimiento' => 3,
            'idCiudadNacimiento' => 3,
            'idTipoPersona' =>2,
            'idEstadoCivil' => 1,
            'idPaisResidencia' => 1,
            'idDepartamentoResidencia' => 3,
            'idCiudadResidencia' => 149,
            'idTipoVivienda' => 1,
            'idGrupoSanguineo' => 2,
            'idDepartamentoExpedicion' => 3,
            'idCiudadExpedicion' => 149,
            'idCiudadLaboral' => 553,
            'IdCargo' =>13,
            'IdArea' => 3,
            'IdTipoContrato' => 1,
            'estado' => 1,
            'idiomaNativo' => 'Español'
        ]);

        EmpleadosModel::query()->create([
            'NumeroDocumento' => '3333333',
            'FechaNacimiento' => '2020-04-13',
            'TelefonoMovil' => '3107777777',
            'TelefonoFijo' => '8853059',
            'DireccionRecidencia' => 'carrera 7 A#3-28',
            'BarrioRecidencia' => 'Bogota',
            'LibretaMilitar' => 'NO',
            'FechaExpedicionCedula' => '2020-04-13',
            'FechaIncio' => '2020-04-13',
            'FechaIncioContrato' => '2020-04-13',
            'NumeroContrato' => 'A000001',
            'idTipoDocumento' => 1,
            'idUsers' => 4,
            'idGenero' => 1,
            'idPaisNacimiento' => 1,
            'idDepartamentoNacimiento' => 3,
            'idCiudadNacimiento' => 3,
            'idTipoPersona' =>2,
            'idEstadoCivil' => 1,
            'idPaisResidencia' => 1,
            'idDepartamentoResidencia' => 3,
            'idCiudadResidencia' => 149,
            'idTipoVivienda' => 1,
            'idGrupoSanguineo' => 2,
            'idDepartamentoExpedicion' => 3,
            'idCiudadExpedicion' => 149,
            'idCiudadLaboral' => 553,
            'IdCargo' => 23,
            'IdArea' => 3,
            'IdTipoContrato' => 1,
            'estado' => 1,
            'idiomaNativo' => 'Español'
        ]);

        /*DATOS VICENCCI*/

        EmpleadosModel::query()->create([
            'NumeroDocumento' => '40043904',
            'FechaNacimiento' => '1978-07-07',
            'TelefonoMovil' => '3184535312',
            'TelefonoFijo' => '0',
            'DireccionRecidencia' => 'KR 13A 145-34',
            'BarrioRecidencia' => 'CEDRITOS',
            'LibretaMilitar' => 'NO',
            'FechaExpedicionCedula' => '1996-09-23',
            'FechaIncio' => '2020-07-20',
            'FechaIncioContrato' => '2020-07-20',
            'NumeroContrato' => '0000-01',
            'idTipoDocumento' => '1',
            'idUsers' => '5',
            'idGenero' => '2',
            'idPaisNacimiento' => '1',
            'idDepartamentoNacimiento' => '1',
            'idCiudadNacimiento' => '1',
            'idTipoPersona' =>'1',
            'idEstadoCivil' => '1',
            'idPaisResidencia' => '1',
            'idDepartamentoResidencia' => '1',
            'idCiudadResidencia' => '1',
            'idTipoVivienda' => '1',
            'idGrupoSanguineo' => '1',
            'idDepartamentoExpedicion' => '1',
            'idCiudadExpedicion' => '1',
            'idCiudadLaboral' => '1',
            'IdCargo' => '1',
            'IdArea' => '1',
            'IdTipoContrato' => '1',
            'estado' => '1',
            'idiomaNativo' => 'Español',
        ]);
        EmpleadosModel::query()->create([
            'NumeroDocumento' => '79500938',
            'FechaNacimiento' => '1969-10-06',
            'TelefonoMovil' => '3175385418',
            'TelefonoFijo' => '0',
            'DireccionRecidencia' => 'TRANSVERSAL 77 NO. 83-26',
            'BarrioRecidencia' => 'LA ESPAÑOLA',
            'LibretaMilitar' => 'NO',
            'FechaExpedicionCedula' => '1987-11-20',
            'FechaIncio' => '2020-07-20',
            'FechaIncioContrato' => '2020-07-20',
            'NumeroContrato' => '0000-02',
            'idTipoDocumento' => '1',
            'idUsers' => '6',
            'idGenero' => '1',
            'idPaisNacimiento' => '1',
            'idDepartamentoNacimiento' => '1',
            'idCiudadNacimiento' => '1',
            'idTipoPersona' =>'1',
            'idEstadoCivil' => '1',
            'idPaisResidencia' => '1',
            'idDepartamentoResidencia' => '1',
            'idCiudadResidencia' => '1',
            'idTipoVivienda' => '1',
            'idGrupoSanguineo' => '1',
            'idDepartamentoExpedicion' => '1',
            'idCiudadExpedicion' => '1',
            'idCiudadLaboral' => '1',
            'IdCargo' => '1',
            'IdArea' => '1',
            'IdTipoContrato' => '1',
            'estado' => '1',
            'idiomaNativo' => 'Español',
        ]);
        EmpleadosModel::query()->create([
            'NumeroDocumento' => '79636211',
            'FechaNacimiento' => '1972-01-11',
            'TelefonoMovil' => '3203449321',
            'TelefonoFijo' => '0',
            'DireccionRecidencia' => 'CALLE 22 12A-03 INT 1',
            'BarrioRecidencia' => 'LA ARBOLEDA',
            'LibretaMilitar' => 'NO',
            'FechaExpedicionCedula' => '1991-05-14',
            'FechaIncio' => '2020-07-20',
            'FechaIncioContrato' => '2020-07-20',
            'NumeroContrato' => '000-03',
            'idTipoDocumento' => '1',
            'idUsers' => '7',
            'idGenero' => '1',
            'idPaisNacimiento' => '1',
            'idDepartamentoNacimiento' => '1',
            'idCiudadNacimiento' => '1',
            'idTipoPersona' => '1',
            'idEstadoCivil' => '1',
            'idPaisResidencia' => '1',
            'idDepartamentoResidencia' => '1',
            'idCiudadResidencia' => '1',
            'idTipoVivienda' => '1',
            'idGrupoSanguineo' => '1',
            'idDepartamentoExpedicion' => '1',
            'idCiudadExpedicion' => '1',
            'idCiudadLaboral' => '1',
            'IdCargo' => '1',
            'IdArea' => '1',
            'IdTipoContrato' => '1',
            'estado' => '1',
            'idiomaNativo' => 'Español',
        ]);


        DB::table('role_user')->insert([
            ['role_id' => 1, 'user_id' => 1]
        ]);

        DB::table('permission_user')->insert([
            ['permission_id' => 1, 'user_id' => 2],
            ['permission_id' => 3, 'user_id' => 2],
            ['permission_id' => 6, 'user_id' => 2]
        ]);

        DB::table('permission_user')->insert([
            ['permission_id' => 1, 'user_id' => 3],
            ['permission_id' => 3, 'user_id' => 3],
            ['permission_id' => 6, 'user_id' => 3],
            ['permission_id' => 7, 'user_id' => 3],
            ['permission_id' => 10, 'user_id' => 3]
        ]);

        DB::table('permission_user')->insert([
            ['permission_id' => 1, 'user_id' => 4],
            ['permission_id' => 3, 'user_id' => 4],
            ['permission_id' => 6, 'user_id' => 4],
            ['permission_id' => 7, 'user_id' => 4],
            ['permission_id' => 8, 'user_id' => 4],
            ['permission_id' => 10, 'user_id' => 4]
        ]);

    }
}
