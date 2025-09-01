<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DoctorTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctors = Doctor::factory()->count(30)->create();


               $Appointments = Appointment::all();

        foreach ($doctors as $doctor){
           $Appointments = Appointment::all()->random()->id;
           $doctor->doctorappointments()->attach($Appointments);
       }
    }
}
