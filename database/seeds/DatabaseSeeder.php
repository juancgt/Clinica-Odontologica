<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(UsersTableSeeder::class);
        DB::table('perfil')->insert([
            'nombre'  => 'ADMINISTRADOR',
            'paterno'     => 'ADMINISTRADOR',
            'materno'     => '',
            'ci'     => '99998888',
            'direccion'     => 'CALLE',
            'telefono'     => '11122',
            'foto'     => '',
        ]);

        DB::table('users')->insert([
            'name'  => 'admin',
            'email'     => 'admin@gmail.com',
            'password'  => bcrypt('123456'),
            'id_perfil' => '1',
        ]);

        DB::table('permissions')->insert([
            'name' => 'ROLES',
            'display_name' => 'ROLES',
            'description' => 'ROLES'
        ]);
        DB::table('permissions')->insert([
            'name' => 'USUARIO',
            'display_name' => 'USUARIO',
            'description' => 'USUARIO'
        ]);
        DB::table('permissions')->insert([
            'name' => 'PATOLOGIA',
            'display_name' => 'PATOLOGIA',
            'description' => 'PATOLOGIA'
        ]);
        DB::table('permissions')->insert([
            'name' => 'PACIENTE',
            'display_name' => 'PACIENTE',
            'description' => 'PACIENTE'
        ]);
        DB::table('permissions')->insert([
            'name' => 'TURNO',
            'display_name' => 'TURNO',
            'description' => 'TURNO'
        ]);
        DB::table('permissions')->insert([
            'name' => 'CITA',
            'display_name' => 'CITA',
            'description' => 'CITA'
        ]);
        DB::table('permissions')->insert([
            'name' => 'PLAN_TRATAMIENTO',
            'display_name' => 'PLAN TRATAMIENTO',
            'description' => 'PLAN TRATAMIENTO'
        ]);

        DB::table('roles')->insert([
            'name' => 'ADMINISTRADOR',
            'display_name' => 'ADMINISTRADOR',
            'description' => 'ADMINISTRADOR'
        ]);

        DB::table('permission_role')->insert([
            'permission_id' => '1',
            'role_id' => '1'
        ]);

        DB::table('role_user')->insert([
            'user_id' => '1',
            'role_id' => '1'
        ]);
    }
}
