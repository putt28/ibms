<?php

namespace App\Libraries;

/**
 * Role / permission engine (Owner + custom roles, per company).
 *
 *  - Owner (roles.is_owner = 1) can do everything inside his own company.
 *  - Every other role is a custom role created by the Owner; its rights are
 *    rows of role_permissions (view / create / edit / delete / export per
 *    module).
 *  - Permissions are read from the database on every request (once per
 *    request, cached in a static), so changing a role takes effect
 *    immediately for users that are already logged in.
 */
final class Permission
{
    public const ACTIONS = ['view', 'create', 'edit', 'delete', 'export'];

    /**
     * module => label, icon, url (menu), actions (supported actions),
     * menu (shown in the sidebar).
     */
    public const MODULES = [
        'dashboard'     => ['label' => 'Dashboard',        'icon' => 'bi-speedometer2',      'url' => 'dashboard',     'actions' => ['view'],                                      'menu' => true],
        'inventory'     => ['label' => 'Inventory',        'icon' => 'bi-box-seam',          'url' => 'inventory',     'actions' => ['view', 'create', 'edit', 'delete', 'export'], 'menu' => true],
        'categories'    => ['label' => 'Kategori Produk',  'icon' => 'bi-tags',              'url' => 'inventory/categories', 'actions' => ['view', 'create', 'edit', 'delete'],   'menu' => false],
        'units'         => ['label' => 'Satuan',           'icon' => 'bi-rulers',            'url' => 'inventory/units', 'actions' => ['view', 'create', 'edit', 'delete'],         'menu' => false],
        'suppliers'     => ['label' => 'Supplier',         'icon' => 'bi-truck',             'url' => 'suppliers',     'actions' => ['view', 'create', 'edit', 'delete'],           'menu' => true],
        'purchasing'    => ['label' => 'Purchasing',       'icon' => 'bi-cart-plus',         'url' => 'purchasing',    'actions' => ['view', 'create', 'edit'],                     'menu' => true],
        'customers'     => ['label' => 'Pelanggan',        'icon' => 'bi-person-lines-fill', 'url' => 'sales/customers', 'actions' => ['view', 'create', 'edit', 'delete'],         'menu' => false],
        'sales'         => ['label' => 'Sales',            'icon' => 'bi-receipt',           'url' => 'sales',         'actions' => ['view', 'create', 'edit', 'delete'],           'menu' => true],
        'finance'       => ['label' => 'Finance',          'icon' => 'bi-wallet2',           'url' => 'finance',       'actions' => ['view'],                                      'menu' => true],
        'reports'       => ['label' => 'Reports',          'icon' => 'bi-bar-chart',         'url' => 'reports',       'actions' => ['view', 'export'],                             'menu' => true],
        'employees'     => ['label' => 'Employees',        'icon' => 'bi-people',            'url' => 'employees',     'actions' => ['view', 'create', 'edit', 'delete'],           'menu' => true],
        'attendance'    => ['label' => 'Attendance',       'icon' => 'bi-calendar-check',    'url' => 'attendance',    'actions' => ['view', 'create', 'edit', 'delete'],           'menu' => true],
        'my_attendance' => ['label' => 'Absensi Saya',     'icon' => 'bi-fingerprint',       'url' => 'attendance/me', 'actions' => ['view', 'create'],                             'menu' => true],
        'payroll'       => ['label' => 'Payroll',          'icon' => 'bi-cash-stack',        'url' => 'payroll',       'actions' => ['view', 'create', 'edit', 'delete', 'export'], 'menu' => true],
        'payslip'       => ['label' => 'My Payslip',       'icon' => 'bi-file-earmark-text', 'url' => 'payslip',       'actions' => ['view'],                                      'menu' => true],
        'users'         => ['label' => 'User Management',  'icon' => 'bi-person-gear',       'url' => 'users',         'actions' => ['view', 'create', 'edit', 'delete'],           'menu' => true],
        'roles'         => ['label' => 'Role & Permission', 'icon' => 'bi-shield-lock',      'url' => 'roles',         'actions' => ['view', 'create', 'edit', 'delete'],           'menu' => true],
    ];

    /** @var array<string,mixed>|null verified identity of the current request */
    private static ?array $identity = null;

    /** @var array<string,array<string,bool>> module => action => bool */
    private static array $grants = [];

    /**
     * Called by AuthFilter after the database confirmed who the user is.
     *
     * @param array $user users row joined with roles (role_name, is_owner)
     */
    public static function boot(array $user): void
    {
        self::$identity = [
            'user_id'    => (int) $user['id'],
            'company_id' => (int) $user['company_id'],
            'role_id'    => (int) $user['role_id'],
            'role_name'  => (string) $user['role_name'],
            'is_owner'   => (int) $user['is_owner'] === 1,
            'full_name'  => (string) $user['full_name'],
        ];
        self::$grants = [];

        if (self::$identity['is_owner']) {
            return;
        }

        $rows = \Config\Database::connect()->table('role_permissions')
            ->where('role_id', self::$identity['role_id'])
            ->get()->getResultArray();

        foreach ($rows as $row) {
            self::$grants[$row['module']] = [
                'view'   => (bool) $row['can_view'],
                'create' => (bool) $row['can_create'],
                'edit'   => (bool) $row['can_edit'],
                'delete' => (bool) $row['can_delete'],
                'export' => (bool) $row['can_export'],
            ];
        }
    }

    public static function reset(): void
    {
        self::$identity = null;
        self::$grants = [];
    }

    public static function booted(): bool
    {
        return self::$identity !== null;
    }

    public static function identity(): ?array
    {
        return self::$identity;
    }

    public static function companyId(): int
    {
        return self::$identity['company_id'] ?? 0;
    }

    public static function userId(): int
    {
        return self::$identity['user_id'] ?? 0;
    }

    public static function isOwner(): bool
    {
        return self::$identity['is_owner'] ?? false;
    }

    public static function can(string $module, string $action = 'view'): bool
    {
        if (self::$identity === null || !isset(self::MODULES[$module])) {
            return false;
        }
        if (!in_array($action, self::MODULES[$module]['actions'], true)) {
            return false;
        }
        if (self::$identity['is_owner']) {
            return true;
        }
        // Every write action requires nothing less than "view" on the module.
        if ($action !== 'view' && empty(self::$grants[$module]['view'])) {
            return false;
        }
        return !empty(self::$grants[$module][$action]);
    }

    public static function canAny(string ...$modules): bool
    {
        foreach ($modules as $m) {
            if (self::can($m, 'view')) {
                return true;
            }
        }
        return false;
    }

    /** Full grant matrix of the current user (for the role editor subset rule). */
    public static function matrix(): array
    {
        $out = [];
        foreach (self::MODULES as $module => $def) {
            foreach ($def['actions'] as $action) {
                $out[$module][$action] = self::can($module, $action);
            }
        }
        return $out;
    }

    /** Sidebar entries visible for the current user, in display order. */
    public static function menu(): array
    {
        $menu = [];
        foreach (self::MODULES as $key => $def) {
            if (!self::can($key, 'view')) {
                continue;
            }
            if (!$def['menu']) {
                // categories / units / customers have their own pages but live
                // inside Inventory / Sales; show them directly only when the
                // parent module is not available.
                $parent = ['categories' => 'inventory', 'units' => 'inventory', 'customers' => 'sales'][$key] ?? null;
                if ($parent !== null && self::can($parent, 'view')) {
                    continue;
                }
            }
            $menu[$key] = $def + ['ready' => true];
        }
        return $menu;
    }
}
