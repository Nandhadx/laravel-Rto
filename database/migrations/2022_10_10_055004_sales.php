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
        Schema::create('sales', function (Blueprint $table) {

            $table->increments('sale_id');
			$table->float('sale_total_amount', 10, 2)->index('sale_total_amount')->nullable();
			$table->float('sale_discount_amount', 10, 2)->index('sale_discount_amount')->nullable();
			$table->float('sale_payable_amount', 10, 2)->default(0.00)->index('sale_payable_amount');
			$table->float('sale_paid_amount', 10, 2)->default(0.00)->index('sale_paid_amount');
			$table->float('sale_balance_amount', 10, 2)->default(0.00)->index('sale_balance_amount');
			$table->string('sale_customer_name',50)->index('sale_customer_name')->nullable();
			$table->text('sale_paid_history')->nullable();
			$table->string('sale_customer_mobile',20)->index('sale_customer_mobile')->nullable();
			$table->string('sale_customer_address',400)->index('sale_customer_address')->nullable();
			$table->dateTime('sale_billed_on')->nullable();
			$table->date('sale_fitting_on')->nullable()->index('sale_fitting_on');
			$table->string('sale_notes',200)->index('sale_notes')->nullable();
			$table->date('sale_billed')->index('sale_billed')->nullable();
			$table->tinyInteger('sale_bill_status')->default(0)->index('sale_bill_status')->nullable();
			$table->tinyInteger('sale_remainder')->default(0)->index('sale_remainder')->nullable();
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
