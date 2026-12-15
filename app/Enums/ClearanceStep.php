<?php

namespace App\Enums;

enum ClearanceStep: string
{
    case SummaryCommitted = 'summary_committed';
    case SummaryCompleted = 'summary_completed';
    case Accounts = 'accounts';
    case Pharmacy = 'pharmacy';

    public function label(): string
    {
        return match ($this) {
            self::SummaryCommitted => 'Summary committed',
            self::SummaryCompleted => 'Summary completed',
            self::Accounts => 'Accounts clearance',
            self::Pharmacy => 'Pharmacy clearance',
        };
    }

    /**
     * The admissions column that stores this step's completion timestamp.
     */
    public function column(): string
    {
        return match ($this) {
            self::SummaryCommitted => 'summary_committed_at',
            self::SummaryCompleted => 'summary_completed_at',
            self::Accounts => 'accounts_cleared_at',
            self::Pharmacy => 'pharmacy_cleared_at',
        };
    }

    /**
     * @return array<int, string>
     */
    public static function columns(): array
    {
        return array_map(fn (self $step): string => $step->column(), self::cases());
    }

    /**
     * Permission required to record this step.
     */
    public function permission(): string
    {
        return match ($this) {
            self::SummaryCommitted, self::SummaryCompleted => \App\Support\Permissions::ClearanceSummary,
            self::Accounts => \App\Support\Permissions::ClearanceAccounts,
            self::Pharmacy => \App\Support\Permissions::ClearancePharmacy,
        };
    }
}
