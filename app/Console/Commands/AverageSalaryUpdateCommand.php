<?php

namespace App\Console\Commands;

use App\Models\V1\FamilyPlanning\PatientFp;
use Illuminate\Console\Command;

class AverageSalaryUpdateCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'average:salary-update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $patientSalary = PatientFp::query()
            ->whereNotNull('average_monthly_income')
            //->whereNull('lib_salary_bracket_id')
            ->get();
        foreach ($patientSalary as $patient) {
            if ($patient->average_monthly_income < 10000) {
                $patient->lib_salary_bracket_id = 1;
            } elseif ($patient->average_monthly_income < 20000) {
                $patient->lib_salary_bracket_id = 2;
            } elseif ($patient->average_monthly_income < 30000) {
                $patient->lib_salary_bracket_id = 3;
            } elseif ($patient->average_monthly_income < 40000) {
                $patient->lib_salary_bracket_id = 4;
            } elseif ($patient->average_monthly_income < 50000) {
                $patient->lib_salary_bracket_id = 5;
            } else {
                $patient->lib_salary_bracket_id = 6;
            }
            $patient->save();
            $this->info('Updated patient ID ' . $patient->id . ' with salary bracket ID ' . $patient->lib_salary_bracket_id);
        }
        $this->info('Updating average monthly income for ' . $patientSalary->count() . ' records.');
    }
}
