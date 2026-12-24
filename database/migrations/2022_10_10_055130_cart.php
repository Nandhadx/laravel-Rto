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
		Schema::create('cart', function (Blueprint $table) {
            $table->increments('cart_id');
			$table->string('cart_token',150)->index('cart_token')->nullable();
			$table->string('cart_prod_code',100)->index('cart_prod_code')->nullable();
			$table->integer('cart_sale_id')->length(10)->index('cart_sale_id')->nullable();
			$table->integer('cart_prod_id')->length(10)->index('cart_prod_id')->nullable();
			$table->integer('cart_quantity')->length(10)->default(0)->index('cart_quantity')->nullable();
			$table->float('cart_amount', 10, 2)->index('cart_amount')->nullable();
			$table->float('cart_total', 10,2)->default(0.00)->index('cart_total')->nullable();
			$table->float('cart_status', 10, 2)->index('sale_customer_name')->nullable();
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
        //
    }
};
