<?php

namespace App\Enums;

enum AdmissionStatus: string
{
    case InAdmission = 'in_admission';
    case DischargeInitiated = 'discharge_initiated';
    case Discharged = 'discharged';

    public function label(): string
    {
        return match ($this) {
            self::InAdmission => 'In admission',
            self::DischargeInitiated => 'Discharge initiated',
            self::Discharged => 'Discharged',
        };
    }

    public function isActive(): bool
    {
        return $this !== self::Discharged;
    }

    /**
     * @return array<int, string>
     */
    public static function activeValues(): array
    {
        return [self::InAdmission->value, self::DischargeInitiated->value];
    }
}
