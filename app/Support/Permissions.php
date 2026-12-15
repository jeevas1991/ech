<?php

namespace App\Support;

/**
 * Single source of truth for permission names, used by middleware, policies,
 * the seeder and the React navigation.
 */
final class Permissions
{
    public const string AdmissionsView = 'admissions.view';

    public const string AdmissionsCreate = 'admissions.create';

    public const string AdmissionsUpdate = 'admissions.update';

    public const string DischargeInitiate = 'discharge.initiate';

    public const string ClearanceSummary = 'clearance.summary';

    public const string ClearanceAccounts = 'clearance.accounts';

    public const string ClearancePharmacy = 'clearance.pharmacy';

    public const string RoomsChange = 'rooms.change';

    public const string ReportsView = 'reports.view';

    public const string MastersManage = 'masters.manage';

    public const string UsersManage = 'users.manage';

    public const string TvView = 'tv.view';

    public const string AuditView = 'audit.view';

    /**
     * @return array<int, string>
     */
    public static function all(): array
    {
        return [
            self::AdmissionsView,
            self::AdmissionsCreate,
            self::AdmissionsUpdate,
            self::DischargeInitiate,
            self::ClearanceSummary,
            self::ClearanceAccounts,
            self::ClearancePharmacy,
            self::RoomsChange,
            self::ReportsView,
            self::MastersManage,
            self::UsersManage,
            self::TvView,
            self::AuditView,
        ];
    }
}
