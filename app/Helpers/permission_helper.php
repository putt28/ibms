<?php

use App\Libraries\Permission;

if (!function_exists('can')) {
    /** can('sales', 'create') - permission check for views/controllers. */
    function can(string $module, string $action = 'view'): bool
    {
        return Permission::can($module, $action);
    }
}

if (!function_exists('is_owner')) {
    function is_owner(): bool
    {
        return Permission::isOwner();
    }
}

if (!function_exists('company_name')) {
    function company_name(): string
    {
        return (string) session()->get('company_name');
    }
}
