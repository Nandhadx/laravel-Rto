<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		Schema::create('settings', function (Blueprint $table) {
        	$table->increments('set_id');
        	$table->string('set_from_email', 300)->index('fromemail')->nullable();
			$table->unsignedInteger('set_remainder_days')->default(30)->index('remainderflag');
			$table->timestamps();
		});
		$NOW = date('Y-m-d H:i:s');
		DB::table('settings')->insert(
			array(
				'set_from_email' => 'admin@exciteon.com',
				'set_remainder_days' => 30,
				'created_at' => $NOW,
				'updated_at' => $NOW,
			)
		);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('settings');
    }
};
