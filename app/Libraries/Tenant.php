<?php

namespace App\Libraries;

/**
 * Single source of the active company.
 *
 * The id is NEVER taken from a form, URL or request: it comes from the user
 * record loaded from the database by AuthFilter (Permission::boot). The
 * session value is only an echo for convenience and is re-verified on every
 * request.
 */
final class Tenant
{
    public static function id(): int
    {
        $companyId = Permission::companyId();

        if ($companyId <= 0) {
            throw new \RuntimeException(
                'Akun belum memiliki perusahaan aktif.'
            );
        }

        return $companyId;
    }
}
