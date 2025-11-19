<?php

use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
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
            'name' => 'Empleado',
            'email' => 'empleado@viccencigh.com',
            'password' => Hash::make('Empleado2020*'),
        ]);
        User::query()->create([
            'name' => 'christian mauricio rodriguez rodriguez',
            'email' => 'cristancho807@gmail.com',
            'password' => Hash::make('Adminsistemas2020*')
        ]);
    }
}
