<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
	/**
	 * Seed the application's database.
	 *
	 * @return void
	 */
	public function run()
	{
		// \App\Models\User::factory(10)->create();

		// \App\Models\User::factory()->create([
		//     'name' => 'Test User',
		//     'email' => 'test@example.com',
		// ]);

		DB::table('users')->insert([
			'name' => 'admin',
			'email' => 'admin@exciteon.com',
			'password' => bcrypt('demo4321'),
			'email_verified_at' => date('Y-m-d H:i:s'),
		]);
		DB::table('users')->insert([
			'name' => 'info',
			'email' => 'info@exciteon.com',
			'password' => bcrypt('demo4321'),
			'email_verified_at' => date('Y-m-d H:i:s'),
		]);
	}
}
