<?php

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	Role::create(['name' => 'super_admin']);
        Role::create(['name' => 'sub_admin']);
        Role::create(['name' => 'school_admin']);
        Role::create(['name' => 'user']);
    }
}
