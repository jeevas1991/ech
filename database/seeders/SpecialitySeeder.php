<?php

namespace Database\Seeders;

use App\Models\Speciality;
use Illuminate\Database\Seeder;

class SpecialitySeeder extends Seeder
{
    /**
     * Starting list of doctor specialities for the hospital. Safe to run again;
     * existing names are left untouched.
     */
    public function run(): void
    {
        $names = [
            'General Medicine',
            'General Surgery',
            'Cardiology',
            'Orthopaedics',
            'Neurology',
            'Neurosurgery',
            'Nephrology',
            'Urology',
            'Pulmonology',
            'Gastroenterology',
            'Endocrinology',
            'Oncology',
            'Paediatrics',
            'Obstetrics & Gynaecology',
            'ENT',
            'Ophthalmology',
            'Dermatology',
            'Psychiatry',
            'Anaesthesiology',
            'Critical Care',
            'Radiology',
            'Dentistry',
            'Physiotherapy',
            'Emergency Medicine',
        ];

        foreach ($names as $index => $name) {
            Speciality::query()->firstOrCreate(
                ['name' => $name],
                ['sort_order' => $index, 'is_active' => true],
            );
        }
    }
}
