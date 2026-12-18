<?php

namespace App\Controllers;

use App\Libraries\Permission;
use App\Libraries\Tenant;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $userId = Permission::userId();
        $companyId = Tenant::id();   // verified by AuthFilter against the database
        $role = (string) (Permission::identity()['role_name'] ?? '');

        $data = [
            'title' => 'Dashboard',
            'menus' => Permission::menu(),
            'role' => $role,
            'fullName' => session()->get('full_name'),
            'companyName' => session()->get('company_name'),
        ];

        // =====================================
        // 2. DASHBOARD KHUSUS KARYAWAN
        // =====================================
        $managementModules = [
            'inventory', 'suppliers', 'purchasing', 'sales', 'finance',
            'reports', 'employees', 'attendance', 'payroll', 'users', 'roles',
        ];
        $isSelfServiceOnly = !Permission::canAny(...$managementModules)
            && Permission::canAny('my_attendance', 'payslip');

        if ($isSelfServiceOnly) {

            $employee = $db->table('employees')
                ->select('
                    id,
                    employee_code,
                    full_name,
                    position,
                    department
                ')
                ->where('user_id', $userId)
                ->where('company_id', $companyId)
                ->get()
                ->getRowArray();

            $lastPayslip = null;

            $attendanceStats = [
                'present' => 0,
                'leave' => 0,
                'sick' => 0,
                'absent' => 0,
            ];

            if ($employee) {

                $employeeId = (int) $employee['id'];

                // Slip gaji milik karyawan tersebut
                $lastPayslip = $db->table('payrolls')
                    ->select('
                        id,
                        payroll_month,
                        payroll_year,
                        net_salary,
                        status
                    ')
                    ->where('company_id', $companyId)
                    ->where('employee_id', $employeeId)
                    ->where('status', 'finalized')
                    ->orderBy('payroll_year', 'DESC')
                    ->orderBy('payroll_month', 'DESC')
                    ->limit(1)
                    ->get()
                    ->getRowArray();

                // Absensi milik karyawan tersebut
                $rows = $db->table('attendances')
                    ->select(
                        'status, COUNT(*) AS total',
                        false
                    )
                    ->where('company_id', $companyId)
                    ->where('employee_id', $employeeId)
                    ->where(
                        'attendance_date >=',
                        date('Y-m-01')
                    )
                    ->where(
                        'attendance_date <=',
                        date('Y-m-t')
                    )
                    ->groupBy('status')
                    ->get()
                    ->getResultArray();

                foreach ($rows as $row) {
                    if (isset($attendanceStats[$row['status']])) {
                        $attendanceStats[$row['status']] =
                            (int) $row['total'];
                    }
                }
            }

            $data['employee'] = $employee;
            $data['lastPayslip'] = $lastPayslip;
            $data['attendanceStats'] = $attendanceStats;

            return view('dashboard/employee', $data);
        }

        // =====================================
        // 3. DATA DEFAULT DASHBOARD
        // =====================================
        $data = array_merge($data, [
            'totalProducts' => 0,
            'totalStock' => 0,
            'inventoryValue' => 0,
            'lowStock' => 0,
            'totalPurchases' => 0,
            'recentPurchases' => [],
            'totalSalesTransactions' => 0,
            'totalSalesAmount' => 0,
            'totalPayments' => 0,
            'totalReceivables' => 0,
            'recentSales' => [],
            'totalEmployees' => 0,
            'finalizedPayrollCount' => 0,
            'finalizedPayrollAmount' => 0,
            'payrollMonth' => (int) date('n'),
            'payrollYear' => (int) date('Y'),
        ]);

        // =====================================
        // 4. INVENTORY DAN PURCHASING
        // =====================================
        if (can('inventory') || can('purchasing')) {

            // Statistik produk perusahaan
            $productStats = $db->table('products')
                ->select("
                    COUNT(*) AS total_products,

                    COALESCE(
                        SUM(current_stock), 0
                    ) AS total_stock,

                    COALESCE(
                        SUM(current_stock * average_cost),
                        0
                    ) AS inventory_value,

                    COALESCE(
                        SUM(
                            CASE
                                WHEN current_stock <= minimum_stock
                                THEN 1
                                ELSE 0
                            END
                        ), 0
                    ) AS low_stock
                ", false)
                ->where('company_id', $companyId)
                ->get()
                ->getRowArray();

            $data['totalProducts'] =
                (int) ($productStats['total_products'] ?? 0);

            $data['totalStock'] =
                (float) ($productStats['total_stock'] ?? 0);

            $data['inventoryValue'] =
                (float) ($productStats['inventory_value'] ?? 0);

            $data['lowStock'] =
                (int) ($productStats['low_stock'] ?? 0);

            // Total Purchase Order perusahaan
            $data['totalPurchases'] = $db
                ->table('purchase_orders')
                ->where('company_id', $companyId)
                ->countAllResults();

            // Riwayat pembelian perusahaan
            $data['recentPurchases'] = $db
                ->table('purchase_orders po')
                ->select('
                    po.po_number,
                    po.order_date,
                    po.total_amount,
                    po.status,
                    s.supplier_name
                ')
                ->join(
                    'suppliers s',
                    's.id = po.supplier_id'
                )
                ->where('po.company_id', $companyId)
                ->orderBy('po.id', 'DESC')
                ->limit(5)
                ->get()
                ->getResultArray();
        }

        // =====================================
        // 5. SALES
        // =====================================
        if (can('sales') || can('finance') || can('reports')) {

            $salesStats = $db->table('sales')
                ->select("
                    COUNT(*) AS total_sales_transactions,

                    COALESCE(
                        SUM(grand_total), 0
                    ) AS total_sales_amount,

                    COALESCE(
                        SUM(paid_amount), 0
                    ) AS total_payments,

                    COALESCE(
                        SUM(grand_total - paid_amount), 0
                    ) AS total_receivables
                ", false)
                ->where('company_id', $companyId)
                ->where('status', 'completed')
                ->get()
                ->getRowArray();

            $data['totalSalesTransactions'] =
                (int) (
                    $salesStats['total_sales_transactions'] ?? 0
                );

            $data['totalSalesAmount'] =
                (float) (
                    $salesStats['total_sales_amount'] ?? 0
                );

            $data['totalPayments'] =
                (float) (
                    $salesStats['total_payments'] ?? 0
                );

            $data['totalReceivables'] =
                (float) (
                    $salesStats['total_receivables'] ?? 0
                );

            // Penjualan terbaru khusus Owner
            if (can('sales')) {

                $data['recentSales'] = $db
                    ->table('sales s')
                    ->select('
                        s.id,
                        s.invoice_number,
                        s.sale_date,
                        s.grand_total,
                        s.paid_amount,
                        s.payment_status,
                        c.customer_name
                    ')
                    ->join(
                        'customers c',
                        'c.id = s.customer_id'
                    )
                    ->where('s.company_id', $companyId)
                    ->where('s.status', 'completed')
                    ->orderBy('s.id', 'DESC')
                    ->limit(5)
                    ->get()
                    ->getResultArray();
            }
        }

        // =====================================
        // 6. HRD DAN PAYROLL
        // =====================================
        if (can('employees') || can('payroll')) {

            $month = (int) date('n');
            $year = (int) date('Y');

            // Jumlah karyawan perusahaan
            $data['totalEmployees'] = $db
                ->table('employees')
                ->where('company_id', $companyId)
                ->where('status', 'active')
                ->countAllResults();

            // Payroll melalui relasi employee
            $payrollStats = $db
                ->table('payrolls p')
                ->select('
                    COUNT(*) AS total_finalized,
                    COALESCE(
                        SUM(p.net_salary), 0
                    ) AS total_net
                ', false)
                ->join(
                    'employees e',
                    'e.id = p.employee_id'
                )
                ->where('p.company_id', $companyId)
                ->where('e.company_id', $companyId)
                ->where('p.payroll_month', $month)
                ->where('p.payroll_year', $year)
                ->where('p.status', 'finalized')
                ->get()
                ->getRowArray();

            $data['finalizedPayrollCount'] =
                (int) (
                    $payrollStats['total_finalized'] ?? 0
                );

            $data['finalizedPayrollAmount'] =
                (float) (
                    $payrollStats['total_net'] ?? 0
                );

            $data['payrollMonth'] = $month;
            $data['payrollYear'] = $year;
        }

        // =====================================
        // 7. TAMPILKAN DASHBOARD
        // =====================================
        return view('dashboard/index', $data);
    }
}
