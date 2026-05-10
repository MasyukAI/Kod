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

    public static function identityTableColumns(): array
    {
        return self::IDENTITY_TABLE_COLUMNS;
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
}
