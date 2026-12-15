<?php

namespace Database\Seeders;

use App\Models\Bed;
use App\Models\Consultant;
use App\Models\PaymentMode;
use App\Models\Ward;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Seeds the ward/bed master, the consultant and payment-mode pick lists from
 * the JSON produced by tools/import_xlsx.py (originally the Bed and
 * Consultant Name tabs of IP Details_new.xlsx).
 */
class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/hospital.json');

        if (! is_file($path)) {
            throw new RuntimeException(
                'Missing database/seeders/data/hospital.json — run: python tools/import_xlsx.py'
            );
        }

        /** @var array<string, mixed> $data */
        $data = json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);

        $wards = [];
        foreach ($data['wards'] as $ward) {
            $wards[$ward['code']] = Ward::updateOrCreate(
                ['code' => $ward['code']],
                ['name' => $ward['name'], 'sort_order' => $ward['sort_order'], 'is_active' => true],
            );
        }

        foreach ($data['beds'] as $bed) {
            Bed::updateOrCreate(
                ['code' => $bed['code']],
                [
                    'ward_id' => $wards[$bed['ward_code']]->id,
                    'sort_order' => $bed['sort_order'],
                    'is_active' => true,
                ],
            );
        }

        foreach ($data['payment_modes'] as $mode) {
            PaymentMode::updateOrCreate(
                ['code' => $mode['code']],
                ['name' => $mode['name'], 'sort_order' => $mode['sort_order'], 'is_active' => true],
            );
        }

        foreach ($data['consultants'] as $consultant) {
            Consultant::updateOrCreate(['name' => $consultant['name']], ['is_active' => true]);
        }
    }
}
