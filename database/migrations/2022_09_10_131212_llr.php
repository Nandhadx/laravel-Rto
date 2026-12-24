<?php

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
		Schema::create('llrs', function (Blueprint $table) {
			$table->increments('llr_id');
			// * Full Name
			$table->string('llr_fullname', 100)->index('llr_fullname')->nullable();
			// * Referred User
			$table->string('llr_reference', 100)->index('llr_reference')->nullable();
			// * LLR Appliation / Reference Number
			$table->string('llr_number', 20)->index('llr_number')->nullable();
			// * Mobile Number
			$table->string('llr_mobile', 20)->nullable()->index('llr_mobile');
			// ? Email Address
			$table->string('llr_email', 400)->index('llr_email')->nullable();
			// * Class Of Vehicle
			$table->string('llr_vehicle', 50)->nullable()->index('llr_vehicle');
			// * Badge
			$table->string('llr_badge', 25)->nullable()->index('llr_badge')->nullable();
			// * LLR Start Date
			$table->date('llr_from_date')->nullable()->index('llr_from_date');
			// * LLR End Date (Today Date > LLR End Date>0)
			$table->date('llr_end_date')->nullable()->index('llr_end_date');
			// * Remainder
			$table->tinyInteger('llr_remainder_flag')->default(0)->index('llr_remainder_flag');
			// * Payable Amount
			$table->float('llr_payable_amount', 10, 2)->default(0)->index('llr_payable_amount');
			// * Paid Amount
			$table->float('llr_paid_amount', 10, 2)->default(0)->index('llr_paid_amount');
			// * Balance Amount
			$table->float('llr_balance_amount', 10, 2)->default(0)->index('llr_balance_amount');
			// * Paid History
			$table->text('llr_paid_history')->nullable();
			// * Reminder History
			$table->text('llr_remainder_history')->nullable();
			//file upload
			$table->string('llr_file_name', 250)->nullable()->index('llr_file_name');

			$table->timestamps();
		});

		// if no need dummy records comment the below line
		\App\Models\Settings::seedLlr(50);
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::dropIfExists('llrs');
	}
};
