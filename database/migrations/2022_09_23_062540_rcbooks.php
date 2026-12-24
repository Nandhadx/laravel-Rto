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
		Schema::create('rcbooks', function (Blueprint $table) {

			// auto increment
			$table->increments('rcb_id')->unsigned();

			// RC book works
			$table->string('rcb_work', 500)->nullable()->index('rcb_work')->default(NULL);

			// Registration Certificate book (RC Book) number
			$table->string('rcb_regno', 50)->nullable()->index('rcb_regno')->default(NULL);

			// Vehicle Model
			$table->string('rcb_vehicle_model', 30)->index('rcb_vehicle_model')->nullable();

			// Job In Date
			$table->date('rcb_job_in_date')->nullable()->index('rcb_job_in_date')->default(NULL);

			// Job Finieshed On
			$table->date('rcb_job_finished_on')->nullable()->index('rcb_job_finished_on')->default(NULL);

			// Delivered On
			$table->text('rcb_chassis_no',30)->nullable()->index('rcb_chassis_no')->default(NULL);

			// Fitness certificate due date
			$table->date('rcb_fc_due')->nullable()->index('rcb_fc_due');

			// Green Tax due date
			$table->date('rcb_gt_due')->nullable()->index('rcb_gt_due');

			// Pollution under control
			$table->date('rcb_puc_due')->nullable()->index('rcb_puc_due');

			// Road Tax, which is also known as Motor Vehicle (MV) Tax
			$table->date('rcb_mv_tax_due')->nullable()->index('rcb_mv_tax_due');

			// Permit due
			$table->date('rcb_permit_due')->nullable()->index('rcb_permit_due');

			// Insurance due
			$table->date('rcb_insurance_due')->nullable()->index('rcb_insurance_due');

			// Customer Name
			$table->string('rcb_customer_name', 100)->nullable()->index('rcb_customer_name')->default(NULL);

			// Customer Mobile
			$table->string('rcb_customer_mobile', 20)->nullable()->index('rcb_customer_mobile')->default(NULL);

			// Customer Type
			$table->tinyInteger('rcb_customer_type')->nullable()->index('rcb_customer_type')->default(NULL);

			// Email Address
			$table->string('rcb_customer_email', 400)->index('rcb_customer_email')->nullable()->default(NULL);

			// Remainder Flag
			$table->tinyInteger('rcb_remainder_flag')->nullable()->index('rcb_remainder_flag')->default(NULL);

			// Work Status
			$table->tinyInteger('rcb_status')->nullable()->index('rcb_status')->default(NULL);

			// Total Payable Amount
			$table->decimal('rcb_payable_amount', 10, 2)->nullable()->index('rcb_payable_amount')->default(NULL);

			// Total Paid amount
			$table->decimal('rcb_paid_amount', 10, 2)->nullable()->index('rcb_paid_amount')->default(NULL);

			// Balance amount
			$table->decimal('rcb_balance_amount', 10, 2)->nullable()->index('rcb_balance_amount')->default(NULL);

			// * Referred User
			$table->string('rcb_reference', 100)->index('rcb_reference')->nullable();

			// Paid amounts history
			$table->text('rcb_paid_history')->nullable();

			// Work image filename
			$table->string('rcb_file_name', 250)->nullable();

			// laravel default time fildes
			$table->timestamps();
		});

		\App\Models\Settings::seedRcbbok(50);
	}

	/**
	 * Reverse the migrations																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																														.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::dropIfExists('rcbooks');
	}
};
