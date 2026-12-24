<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{

		Schema::create('products', function (Blueprint $table) {
			$table->increments('prod_id');
			$table->string('prod_name',250)->index('prod_name')->nullable();
			$table->string('prod_code',100)->index('prod_code')->nullable();
			$table->integer('prod_attr_brands')->length(11)->index('prod_attr_brands')->nullable();
			$table->integer('prod_attr_color')->length(11)->index('prod_attr_color')->nullable();
			$table->integer('prod_attr_type')->length(11)->index('prod_attr_type')->nullable();
			$table->integer('prod_attr_size')->length(11)->index('prod_attr_size')->nullable();
			$table->integer('prod_attr_model')->length(11)->index('prod_attr_model')->nullable();
			$table->integer('prod_stock_total')->length(11)->index('prod_stock_total')->nullable();
			$table->integer('prod_stock')->length(11)->index('prod_stock')->nullable();
			$table->dateTime('prod_stock_added')->nullable();
			$table->dateTime('prod_stock_updated')->nullable();
			$table->timestamps();
		});
	}
	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::dropIfExists('products');
	}
};
