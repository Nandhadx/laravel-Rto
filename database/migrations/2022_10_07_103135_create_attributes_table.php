<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		Schema::create('attributes', function (Blueprint $table) {
			$table->increments('attr_id');

			$table->enum('attr_type', ['Brands','Color','Type','Size','Model'])->index('attr_type')->nullable();;

			$table->string('attr_value')->index('attr_value')->nullable();

			$table->timestamps();

        });
		$NOW = date('Y-m-d H:i:s');
		$inserData[]=[
			'attr_type'=> 'Brands',
			'attr_value'=> 'Bs3',
			'created_at'=> $NOW,
			'updated_at'=> $NOW,
		];
		$inserData[]=[
			'attr_type'=> 'Brands',
			'attr_value'=> 'Bs4',
			'created_at'=> $NOW,
			'updated_at'=> $NOW,
		];
		$inserData[]=[
			'attr_type'=> 'Brands',
			'attr_value'=> 'Bs5',
			'created_at'=> $NOW,
			'updated_at'=> $NOW,
		];
			$inserData[]=[
			'attr_type'=> 'Color',
			'attr_value'=> 'Red',
			'created_at'=> $NOW,
			'updated_at'=> $NOW,
		];

		$inserData[]=[
			'attr_type'=> 'Color',
			'attr_value'=> 'Blue',
			'created_at'=> $NOW,
			'updated_at'=> $NOW,
		];
		$inserData[]=[
			'attr_type'=> 'Color',
			'attr_value'=> 'Green',
			'created_at'=> $NOW,
			'updated_at'=> $NOW,
		];



		$inserData[]=[
			'attr_type'=> 'Size',
			'attr_value'=> '200mm',
			'created_at'=> $NOW,
			'updated_at'=> $NOW,
		];
		$inserData[]=[
			'attr_type'=> 'Size',
			'attr_value'=> '20mm',
			'created_at'=> $NOW,
			'updated_at'=> $NOW,
		];

		$inserData[]=[
			'attr_type'=> 'Size',
			'attr_value'=> '10mm',
			'created_at'=> $NOW,
			'updated_at'=> $NOW,
		];



		$inserData[]=[
			'attr_type'=> 'Model',
			'attr_value'=> 'ver-10',
			'created_at'=> $NOW,
			'updated_at'=> $NOW,
		];

		$inserData[]=[
			'attr_type'=> 'Model',
			'attr_value'=> 'ver-20',
			'created_at'=> $NOW,
			'updated_at'=> $NOW,
		];

		$inserData[]=[
			'attr_type'=> 'Model',
			'attr_value'=> 'ver-30',
			'created_at'=> $NOW,
			'updated_at'=> $NOW,
		];
		$inserData[]=[
			'attr_type'=> 'Type',
			'attr_value'=> 'gsm',
			'created_at'=> $NOW,
			'updated_at'=> $NOW,
		];
		$inserData[]=[
			'attr_type'=> 'Type',
			'attr_value'=> 'lte',
			'created_at'=> $NOW,
			'updated_at'=> $NOW,
		];



		DB::table('attributes')->insert($inserData);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('attributes');
    }
};
