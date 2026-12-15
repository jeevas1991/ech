<?php

namespace App\Support;

final class Roles
{
    public const string Admin = 'admin';

    public const string FrontDesk = 'front_desk';

    public const string Ward = 'ward';

    public const string Accounts = 'accounts';

    public const string Pharmacy = 'pharmacy';

    public const string Viewer = 'viewer';

    public const string Tv = 'tv';

    /**
     * Role => permissions it receives.
     *
     * @return array<string, array<int, string>>
     */
    public static function matrix(): array
    {
        return [
            self::Admin => Permissions::all(),

            self::FrontDesk => [
                Permissions::AdmissionsView,
                Permissions::AdmissionsCreate,
                Permissions::AdmissionsUpdate,
                Permissions::RoomsChange,
                Permissions::ReportsView,
                Permissions::TvView,
            ],

            self::Ward => [
                Permissions::AdmissionsView,
                Permissions::DischargeInitiate,
                Permissions::ClearanceSummary,
                Permissions::RoomsChange,
                Permissions::TvView,
            ],

            self::Accounts => [
                Permissions::AdmissionsView,
                Permissions::ClearanceAccounts,
                Permissions::ReportsView,
                Permissions::TvView,
            ],

            self::Pharmacy => [
                Permissions::AdmissionsView,
                Permissions::ClearancePharmacy,
                Permissions::ReportsView,
                Permissions::TvView,
            ],

            self::Viewer => [
                Permissions::AdmissionsView,
                Permissions::ReportsView,
                Permissions::TvView,
            ],

            self::Tv => [
                Permissions::TvView,
            ],
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function all(): array
    {
        return array_keys(self::matrix());
    }
}
