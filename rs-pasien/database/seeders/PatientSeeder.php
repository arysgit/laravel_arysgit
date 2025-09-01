<?php
namespace Database\Seeders;
use App\Models\Patient;
use App\Models\Hospital;
use Illuminate\Database\Seeder;
use Faker\Factory;

class PatientSeeder extends Seeder {
    public function run(): void {
        $faker = Factory::create('id_ID');
        $hospitalIds = Hospital::pluck('id');
        foreach (range(1,30) as $i) {
            Patient::create([
                'hospital_id' => $faker->randomElement($hospitalIds),
                'name'        => $faker->name(),
                'address'     => $faker->address(),
                'phone'       => $faker->phoneNumber()
            ]);
        }
    }
}