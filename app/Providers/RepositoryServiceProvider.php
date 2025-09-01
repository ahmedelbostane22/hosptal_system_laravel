<?php

namespace App\Providers;

use App\Interface\doctor_dashboard\DiagnosisRepositoryInterface;
use App\Interface\doctor_dashboard\InvoicesRepositoryInterface;
use App\Interface\doctor_dashboard\LaboratoriesRepositoryInterface;
use App\Interface\Doctors\DoctorRepositoryInterface;
use App\Interface\doctor_dashboard\RaysRepositoryInterface;
use App\Interface\RayEmployee\RayEmployeeRepositoryInterface;
use App\Interface\Sections\SectionsRepositoryInterface;
use App\Interface\Services\SingleServiceRepositoryInterface;
use App\Interface\insurances\insuranceRepositoryInterface;
use App\Interface\Ambulances\AmbulanceRepositoryInterface;
use App\Interface\Patients\PatientRepositoryInterface;
use App\Interface\Finance\PaymentRepositoryInterface;
use App\Interface\Finance\ReceiptRepositoryInterface;
use App\Interface\LaboratorieEmployee\LaboratorieEmployeeRepositoryInterface;
use App\Repository\Ambulances\AmbulanceRepository;
use App\Repository\insurances\insuranceRepository;
use App\Repository\Doctors\DoctorRepository;
use App\Repository\RayEmployee\RayEmployeeRepository;
use App\Repository\Patients\PatientRepository;
use App\Repository\Sections\SectionRepository;
use App\Repository\Services\SingleServiceRepository;
use Illuminate\Support\ServiceProvider;
use App\Repository\Finance\ReceiptRepository;
use App\Repository\Finance\PaymentRepository;
use App\Repository\LaboratorieEmployee\LaboratorieEmployeeRepository;
use App\Repository\doctor_dashboard\DiagnosisRepository;
use App\Repository\doctor_dashboard\InvoicesRepository;
use App\Repository\doctor_dashboard\LaboratoriesRepository;
use App\Repository\doctor_dashboard\RaysRepository;
class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(SectionsRepositoryInterface::class, SectionRepository::class);
        $this->app->bind(DoctorRepositoryInterface::class, DoctorRepository::class);
        $this->app->bind(SingleServiceRepositoryInterface::class, SingleServiceRepository::class);
        $this->app->bind(insuranceRepositoryInterface::class, insuranceRepository::class);
        $this->app->bind(AmbulanceRepositoryInterface::class, AmbulanceRepository::class);
        $this->app->bind(PatientRepositoryInterface::class, PatientRepository::class);
        $this->app->bind(PaymentRepositoryInterface::class, PaymentRepository::class);
        $this->app->bind(ReceiptRepositoryInterface::class, ReceiptRepository::class);
        $this->app->bind(RayEmployeeRepositoryInterface::class, RayEmployeeRepository::class);
        $this->app->bind(LaboratorieEmployeeRepositoryInterface::class, LaboratorieEmployeeRepository::class);



                // Dashboard_doctor
                $this->app->bind(InvoicesRepositoryInterface::class, InvoicesRepository::class);
                $this->app->bind(DiagnosisRepositoryInterface::class, DiagnosisRepository::class);
                $this->app->bind(RaysRepositoryInterface::class, RaysRepository::class);
                $this->app->bind(LaboratoriesRepositoryInterface::class, LaboratoriesRepository::class);

                //Dashboard_Ray_Employee
                $this->app->bind('App\Interface\Dashboard_Ray_Employee\InvoicesRepositoryInterface',
                    'App\Repository\Dashboard_Ray_Employee\InvoicesRepository');

                //Dashboard_Laboratorie_Employee
                $this->app->bind('App\Interface\Dashboard_Laboratorie_Employee\InvoicesRepositoryInterface',
                    'App\Repository\Dashboard_Laboratorie_Employee\InvoicesRepository');

    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
