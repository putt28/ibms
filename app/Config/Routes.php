<?php

use CodeIgniter\Router\RouteCollection;

/**
 * IBMS routes.
 *
 * Every protected route carries two filters:
 *   auth                  -> valid, active user + company verified in the DB
 *   perm:<module>,<action> -> role permission (view/create/edit/delete/export)
 * The Owner role passes every permission check inside his own company.
 * Company isolation itself is enforced inside every query (Tenant::id()).
 *
 * @var RouteCollection $routes
 */

// small helper: ['filter' => ['auth', 'perm:module,action']]
$p = static fn (string $module, string $action = 'view'): array => [
    'filter' => ['auth', 'perm:' . $module . ',' . $action],
];

// ---------------------------------------------------------------- public
$routes->get('/', 'Home::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout');
$routes->get('register', 'RegisterController::index');
$routes->post('register', 'RegisterController::store');

// ------------------------------------------------------------- dashboard
// every authenticated user lands here; the content adapts to permissions
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

// ------------------------------------------------------------- inventory
$routes->get('inventory', 'Inventory::index', $p('inventory', 'view'));
$routes->get('inventory/reports/stock', 'Inventory::stockReport', $p('inventory', 'view'));
$routes->get('inventory/reports/stock/export-excel', 'Inventory::exportExcel', $p('inventory', 'export'));
$routes->get('inventory/reports/stock/export-pdf', 'Inventory::exportPdf', $p('inventory', 'export'));

$routes->get('inventory/stock-adjustments', 'StockAdjustment::index', $p('inventory', 'view'));
$routes->get('inventory/stock-adjustments/create', 'StockAdjustment::createForm', $p('inventory', 'edit'));
$routes->post('inventory/stock-adjustments/store', 'StockAdjustment::store', $p('inventory', 'edit'));

$routes->get('inventory/products/create', 'Products::createForm', $p('inventory', 'create'));
$routes->post('inventory/products/store', 'Products::create', $p('inventory', 'create'));
$routes->get('inventory/products/edit/(:num)', 'Products::edit/$1', $p('inventory', 'edit'));
$routes->post('inventory/products/update/(:num)', 'Products::update/$1', $p('inventory', 'edit'));
$routes->get('inventory/products/detail/(:num)', 'Products::show/$1', $p('inventory', 'view'));
$routes->post('inventory/products/delete/(:num)', 'Products::delete/$1', $p('inventory', 'delete'));

$routes->get('inventory/categories', 'Categories::index', $p('categories', 'view'));
$routes->get('inventory/categories/create', 'Categories::createForm', $p('categories', 'create'));
$routes->post('inventory/categories/store', 'Categories::store', $p('categories', 'create'));
$routes->get('inventory/categories/edit/(:num)', 'Categories::edit/$1', $p('categories', 'edit'));
$routes->post('inventory/categories/update/(:num)', 'Categories::update/$1', $p('categories', 'edit'));
$routes->post('inventory/categories/delete/(:num)', 'Categories::delete/$1', $p('categories', 'delete'));

$routes->get('inventory/units', 'Units::index', $p('units', 'view'));
$routes->get('inventory/units/create', 'Units::createForm', $p('units', 'create'));
$routes->post('inventory/units/store', 'Units::store', $p('units', 'create'));
$routes->get('inventory/units/edit/(:num)', 'Units::edit/$1', $p('units', 'edit'));
$routes->post('inventory/units/update/(:num)', 'Units::update/$1', $p('units', 'edit'));
$routes->post('inventory/units/delete/(:num)', 'Units::delete/$1', $p('units', 'delete'));

// ------------------------------------------------------------- suppliers
$routes->get('suppliers', 'Suppliers::index', $p('suppliers', 'view'));
$routes->get('suppliers/create', 'Suppliers::createForm', $p('suppliers', 'create'));
$routes->post('suppliers/store', 'Suppliers::store', $p('suppliers', 'create'));
$routes->get('suppliers/detail/(:num)', 'Suppliers::show/$1', $p('suppliers', 'view'));
$routes->get('suppliers/edit/(:num)', 'Suppliers::edit/$1', $p('suppliers', 'edit'));
$routes->post('suppliers/update/(:num)', 'Suppliers::update/$1', $p('suppliers', 'edit'));
$routes->post('suppliers/deactivate/(:num)', 'Suppliers::deactivate/$1', $p('suppliers', 'delete'));
$routes->post('suppliers/activate/(:num)', 'Suppliers::activate/$1', $p('suppliers', 'edit'));

// ------------------------------------------------------------ purchasing
$routes->get('purchasing', 'Purchasing::index', $p('purchasing', 'view'));
$routes->get('purchasing/create', 'Purchasing::createForm', $p('purchasing', 'create'));
$routes->post('purchasing/store', 'Purchasing::store', $p('purchasing', 'create'));
$routes->get('purchasing/receive/(:num)', 'Purchasing::receiveForm/$1', $p('purchasing', 'edit'));
$routes->post('purchasing/receive/(:num)', 'Purchasing::receive/$1', $p('purchasing', 'edit'));

// ----------------------------------------------------------------- sales
$routes->get('sales', 'Sales::index', $p('sales', 'view'));
$routes->get('sales/create', 'Sales::create', $p('sales', 'create'));
$routes->post('sales/store', 'Sales::store', $p('sales', 'create'));
$routes->get('sales/detail/(:num)', 'Sales::show/$1', $p('sales', 'view'));
$routes->get('sales/invoice/(:num)', 'Sales::invoice/$1', $p('sales', 'view'));
$routes->post('sales/payment/(:num)', 'Sales::payment/$1', $p('sales', 'edit'));
$routes->post('sales/cancel/(:num)', 'Sales::cancel/$1', $p('sales', 'delete'));

$routes->get('sales/customers', 'Customers::index', $p('customers', 'view'));
$routes->get('sales/customers/create', 'Customers::create', $p('customers', 'create'));
$routes->post('sales/customers/store', 'Customers::store', $p('customers', 'create'));
$routes->get('sales/customers/edit/(:num)', 'Customers::edit/$1', $p('customers', 'edit'));
$routes->post('sales/customers/update/(:num)', 'Customers::update/$1', $p('customers', 'edit'));
$routes->post('sales/customers/deactivate/(:num)', 'Customers::deactivate/$1', $p('customers', 'delete'));

// --------------------------------------------------------------- finance
$routes->get('finance', 'Finance::index', $p('finance', 'view'));

// --------------------------------------------------------------- reports
$routes->get('reports', 'Reports::index', $p('reports', 'view'));
$routes->get('reports/sales', 'Reports::sales', $p('reports', 'view'));
$routes->get('reports/purchasing', 'Reports::purchasing', $p('reports', 'view'));
$routes->get('reports/inventory', 'Reports::inventory', $p('reports', 'view'));

// ------------------------------------------------------------- employees
$routes->get('employees', 'Employees::index', $p('employees', 'view'));
$routes->get('employees/create', 'Employees::create', $p('employees', 'create'));
$routes->post('employees/store', 'Employees::store', $p('employees', 'create'));
$routes->get('employees/edit/(:num)', 'Employees::edit/$1', $p('employees', 'edit'));
$routes->post('employees/update/(:num)', 'Employees::update/$1', $p('employees', 'edit'));
$routes->post('employees/toggle-status/(:num)', 'Employees::toggleStatus/$1', $p('employees', 'delete'));

// ------------------------------------------------------------ attendance
$routes->get('attendance', 'Attendance::index', $p('attendance', 'view'));
$routes->post('attendance/store', 'Attendance::store', $p('attendance', 'create'));
$routes->post('attendance/delete/(:num)', 'Attendance::delete/$1', $p('attendance', 'delete'));
$routes->get('attendance/bulk', 'Attendance::bulk', $p('attendance', 'view'));
$routes->post('attendance/bulk-save', 'Attendance::bulkSave', $p('attendance', 'create'));

// self service (the user's own linked employee record only)
$routes->get('attendance/me', 'EmployeeAttendance::index', $p('my_attendance', 'view'));
$routes->post('attendance/check-in', 'EmployeeAttendance::checkIn', $p('my_attendance', 'create'));
$routes->post('attendance/check-out', 'EmployeeAttendance::checkOut', $p('my_attendance', 'create'));

// --------------------------------------------------------------- payroll
$routes->get('payroll', 'Payroll::index', $p('payroll', 'view'));
$routes->post('payroll/generate', 'Payroll::generate', $p('payroll', 'create'));
$routes->get('payroll/edit/(:num)', 'Payroll::edit/$1', $p('payroll', 'edit'));
$routes->post('payroll/update/(:num)', 'Payroll::update/$1', $p('payroll', 'edit'));
$routes->post('payroll/finalize/(:num)', 'Payroll::finalize/$1', $p('payroll', 'edit'));
$routes->get('payroll/slip/(:num)', 'Payroll::slip/$1', $p('payroll', 'view'));
$routes->get('payroll/export', 'Payroll::export', $p('payroll', 'export'));

// own payslips
$routes->get('payslip', 'Payroll::myPayslips', $p('payslip', 'view'));
$routes->get('payslip/detail/(:num)', 'Payroll::mySlip/$1', $p('payslip', 'view'));

// ------------------------------------------------- users, roles, company
$routes->get('users', 'Users::index', $p('users', 'view'));
$routes->get('users/create', 'Users::create', $p('users', 'create'));
$routes->post('users/store', 'Users::store', $p('users', 'create'));
$routes->get('users/edit/(:num)', 'Users::edit/$1', $p('users', 'edit'));
$routes->post('users/update/(:num)', 'Users::update/$1', $p('users', 'edit'));
$routes->post('users/toggle-status/(:num)', 'Users::toggleStatus/$1', $p('users', 'delete'));
$routes->post('users/reset-password/(:num)', 'Users::resetPassword/$1', $p('users', 'edit'));

$routes->get('roles', 'Roles::index', $p('roles', 'view'));
$routes->get('roles/create', 'Roles::create', $p('roles', 'create'));
$routes->post('roles/store', 'Roles::store', $p('roles', 'create'));
$routes->get('roles/edit/(:num)', 'Roles::edit/$1', $p('roles', 'edit'));
$routes->post('roles/update/(:num)', 'Roles::update/$1', $p('roles', 'edit'));
$routes->post('roles/delete/(:num)', 'Roles::delete/$1', $p('roles', 'delete'));
