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
		Schema::create('licenses', function (Blueprint $table) {
			$table->increments('lic_id');
			// * License Number
			// $table->string('lic_license_number', 20)->nullable()->index('lic_license_number');
			// * Full Name
			$table->string('lic_fullname', 100)->index('lic_fullname')->nullable();
			// * Referred User
			$table->string('lic_reference', 100)->index('lic_reference')->nullable();
			// * LLR Appliation / Reference Number
			$table->string('lic_refnumber', 20)->index('lic_refnumber')->nullable();
			// * Mobile Number
			$table->string('lic_mobile', 20)->nullable()->index('lic_mobile');
			// ? Email Address
			$table->string('lic_email', 400)->index('lic_email')->nullable();
			// * Class Of Vehicle
			$table->string('lic_vehicle', 50)->nullable()->index('lic_vehicle');
			// * Badge
			$table->string('lic_badge', 25)->nullable()->index('lic_badge')->nullable();
			// * License Start Date
			$table->date('lic_from_date')->nullable()->index('lic_from_date');
			// * License End Date
			$table->date('lic_end_date')->nullable()->index('lic_end_date');
			// * Remainder
			$table->tinyInteger('lic_remainder_flag')->default(0)->index('lic_remainder_flag');
			// * Payable / Total Amount
			$table->float('lic_payable_amount', 10, 2)->default(0)->index('lic_payable_amount');
			// * Paid Amount
			$table->float('lic_paid_amount', 10, 2)->default(0)->index('lic_paid_amount');
			// * Balance Amount
			$table->float('lic_balance_amount', 10, 2)->default(0)->index('lic_balance_amount');
			// * Paid History
			$table->text('lic_paid_history')->nullable();
			// * Reminder History
			$table->text('lic_remainder_history')->nullable();
			// * Photo filename
			$table->string('lic_file_name', 250)->nullable()->index('filename');
			// $table->foreign('lic_refnumber')->references('llr_number')->on('llrs')->onDelete('cascade')->onUpdate('cascade');

			$table->timestamps();
		});

		\App\Models\Settings::seedLicense(50);
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::dropIfExists('licenses');
	}
};
