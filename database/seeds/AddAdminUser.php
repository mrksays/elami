<?php

use Illuminate\Database\Seeder;
use App\User;
class AddAdminUser extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        $user=User::create(
        	[
        		'name'=>'admin',
        		'email'=>'admin@admin.com',
        		'password'=>\Hash::make('admin12345'),
        	]
    	);

    	$user->assignRole('super_admin');
    }
}
