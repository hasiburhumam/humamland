<?php

namespace App\Console\Commands;

use App\Models\EmployeeSalary;
use App\Services\LogTracker;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class EmployeeSalaryGenerate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'employee:salary-generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'The Salary Process Will Start On 1st day of every month';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        DB::beginTransaction();
        try {
            $employees = DB::table('employees')->where('status', 'active')->get();
            foreach ($employees as $employee) {
                $salary_generate = new EmployeeSalary();
                $salary_generate->owner_id = $employee->owner_id;
                $salary_generate->merchant_id = $employee->merchant_id;
                $salary_generate->employee_id = $employee->id;
                $salary_generate->salary_amount = intval($employee->basic_salary) + intval($employee->others_salary);
                $salary_generate->paid_amount = 0;
                $salary_generate->due_amount = 0;
                $salary_generate->salary_generate_date = Carbon::now();
                $salary_generate->salary_month = Carbon::now()->format('F');
                $salary_generate->salary_year = Carbon::now()->format('Y');
                $salary_generate->save();
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            LogTracker::failLog($th, null);
        }
    }
}
