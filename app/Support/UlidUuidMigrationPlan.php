<?php

declare(strict_types=1);

namespace App\Support;

use RuntimeException;

final class UlidUuidMigrationPlan
{
    private const array IDENTITY_TABLE_COLUMNS = [
        'actions.id',
        'companies.id',
        'company_invitations.id',
        'company_user.id',
        'connected_accounts.id',
        'earn_commissions.id',
        'earn_payments.id',
        'earn_referrals.id',
        'earners.id',
        'hubs.id',
        'kod_log_sessions.id',
        'kod_logs.id',
        'kod_logs_old.id',
        'kods.id',
        'media.id',
        'ocr_logs.id',
        'permissions.id',
        'personal_access_tokens.id',
        'qrs.id',
        'roles.id',
        'user_payment_methods.id',
        'users.id',
    ];

    private const array DIRECT_REFERENCE_TABLE_COLUMNS = [
        'actions.kod_id' => 'kods.id',
        'companies.user_id' => 'users.id',
        'company_invitations.company_id' => 'companies.id',
        'company_user.company_id' => 'companies.id',
        'company_user.user_id' => 'users.id',
        'connected_accounts.user_id' => 'users.id',
        'earn_commissions.payment_id' => 'earn_payments.id',
        'earn_commissions.referral_id' => 'earn_referrals.id',
        'earn_commissions.user_id' => 'users.id',
        'earn_payments.payment_method_id' => 'user_payment_methods.id',
        'earn_payments.user_id' => 'users.id',
        'earn_referrals.first_kod_id' => 'kods.id',
        'earn_referrals.last_kod_id' => 'kods.id',
        'earn_referrals.referred_user_id' => 'users.id',
        'earners.kod_id' => 'kods.id',
        'hub_zones.kod_id' => 'kods.id',
        'hubs.kod_id' => 'kods.id',
        'hubs.sub_id' => 'kods.id',
        'kod_log_sessions.user_id' => 'users.id',
        'kod_logs.action_id' => 'actions.id',
        'kod_logs.first_kod_id' => 'kods.id',
        'kod_logs.kod_id' => 'kods.id',
        'kod_logs.last_kod_id' => 'kods.id',
        'kod_logs.session_id' => 'kod_log_sessions.id',
        'kod_logs_old.first_kod_id' => 'kods.id',
        'kod_logs_old.kod_id' => 'kods.id',
        'kod_logs_old.last_kod_id' => 'kods.id',
        'kod_logs_old.session_id' => 'kod_log_sessions.id',
        'kods.company_id' => 'companies.id',
        'kods.parent_id' => 'kods.id',
        'kods.user_id' => 'users.id',
        'model_has_permissions.permission_id' => 'permissions.id',
        'model_has_permissions.team_id' => 'companies.id',
        'model_has_roles.role_id' => 'roles.id',
        'model_has_roles.team_id' => 'companies.id',
        'ocr_logs.user_id' => 'users.id',
        'pending_user_emails.user_id' => 'users.id',
        'qrs.kod_id' => 'kods.id',
        'qrs.qr_id' => 'qrs.id',
        'reserved_kods.company_id' => 'companies.id',
        'reserved_kods.user_id' => 'users.id',
        'role_has_permissions.permission_id' => 'permissions.id',
        'role_has_permissions.role_id' => 'roles.id',
        'roles.team_id' => 'companies.id',
        'user_payment_methods.user_id' => 'users.id',
        'user_settings.user_id' => 'users.id',
        'users.current_company_id' => 'companies.id',
        'users.current_connected_account_id' => 'connected_accounts.id',
    ];

    public static function identityTableColumns(): array
    {
        return self::IDENTITY_TABLE_COLUMNS;
    }

    public static function directReferenceTableColumns(): array
    {
        return self::DIRECT_REFERENCE_TABLE_COLUMNS;
    }

    /**
     * @return array{table: string, column: string}
     */
    public static function parseTableColumn(string $tableColumn): array
    {
        $normalizedTableColumn = mb_trim($tableColumn);
        $segments = explode('.', $normalizedTableColumn, 2);

        throw_unless(
            count($segments) === 2 && $segments[0] !== '' && $segments[1] !== '',
            RuntimeException::class,
            "Invalid table column [{$tableColumn}]. Expected format [table.column].",
        );

        return [
            'table' => $segments[0],
            'column' => $segments[1],
        ];
    }

    public static function isSupportedIdentityTableColumn(string $tableColumn): bool
    {
        return in_array(mb_trim($tableColumn), self::IDENTITY_TABLE_COLUMNS, true);
    }

    public static function isSupportedDirectReferenceTableColumn(string $tableColumn): bool
    {
        return array_key_exists(mb_trim($tableColumn), self::DIRECT_REFERENCE_TABLE_COLUMNS);
    }

    public static function progressKey(string $step, string $tableColumn): string
    {
        return mb_strtolower(mb_trim($step).':'.mb_trim($tableColumn));
    }

    public static function shadowColumn(string $column): string
    {
        return $column.'_uuid';
    }

    public static function shadowColumnForTableColumn(string $tableColumn): string
    {
        return self::shadowColumn(self::parseTableColumn($tableColumn)['column']);
    }

    public static function sourceTableColumnForDirectReference(string $tableColumn): string
    {
        $normalizedTableColumn = mb_trim($tableColumn);

        throw_unless(
            array_key_exists($normalizedTableColumn, self::DIRECT_REFERENCE_TABLE_COLUMNS),
            RuntimeException::class,
            "Unsupported direct reference column [{$tableColumn}].",
        );

        return self::DIRECT_REFERENCE_TABLE_COLUMNS[$normalizedTableColumn];
    }
}
