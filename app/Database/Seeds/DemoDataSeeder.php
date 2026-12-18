<?php

namespace App\Database\Seeds;

use App\Libraries\CompanyProvisioner;
use App\Libraries\DemoData;
use App\Libraries\Permission;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;

/**
 * Data demo realistis untuk SATU perusahaan demo terpisah ("PT Demo Sejahtera (DEMO)").
 *
 *   php spark db:seed DemoDataSeeder         (aman dijalankan berulang: sudah ada -> dilewati)
 *   php spark demo:remove                    (hapus data demo saja)
 *
 * - Tidak pernah menyentuh perusahaan lain; semua baris membawa company_id demo.
 * - Stok, rata-rata biaya, mutasi, pembayaran dihitung dengan aturan yang sama
 *   dengan aplikasi; stok tidak pernah negatif.
 * - Password akun demo: env DEMO_PASSWORD, atau acak dan ditampilkan SEKALI.
 */
class DemoDataSeeder extends Seeder
{
    private int $cid;
    private array $stock = [];   // product_id => qty
    private array $avg = [];     // product_id => average cost
    private array $lastCost = [];
    private int $ownerId;

    public function run(): void
    {
        if (ENVIRONMENT === 'production' && getenv('DEMO_ALLOW_PRODUCTION') !== '1') {
            CLI::error('Lingkungan production: seeder demo ditolak (set DEMO_ALLOW_PRODUCTION=1 hanya bila benar-benar disengaja).');

            return;
        }

        if (DemoData::companyId() !== null) {
            CLI::write('Data demo sudah ada - dilewati (tidak ada duplikasi). Hapus dulu dengan "php spark demo:remove" bila ingin membuat ulang.', 'yellow');

            return;
        }

        foreach (['demo_owner', 'demo_penjualan', 'demo_gudang', 'demo_keuangan', 'demo_hrd', 'demo_karyawan'] as $u) {
            if ($this->db->table('users')->where('username', $u)->countAllResults() > 0) {
                CLI::error("Username '$u' sudah dipakai di perusahaan lain; seeder dibatalkan agar tidak bentrok.");

                return;
            }
        }

        mt_srand(20261217);   // deterministik
        $password = getenv('DEMO_PASSWORD') ?: substr(bin2hex(random_bytes(8)), 0, 12) . 'Aa1';

        $made = CompanyProvisioner::create([
            'company_name' => DemoData::COMPANY_NAME,
            'owner_name'   => 'Rina Pratama (Owner Demo)',
            'username'     => 'demo_owner',
            'email'        => 'demo_owner@demo.ibms.test',
            'password'     => $password,
        ]);
        $this->cid     = $made['company_id'];
        $this->ownerId = $made['owner_user_id'];

        try {
            $this->db->transException(true)->transStart();
            $users = $this->seedRolesAndUsers($password);
            $this->seedOperational($users);
            $this->db->transComplete();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            $this->db->transException(false);
            $this->db->resetTransStatus();
            DemoData::remove($this->cid);   // bersihkan sisa (hanya perusahaan demo)
            CLI::error('Seeder gagal dan dibatalkan: ' . $e->getMessage() . ' @' . $e->getLine());

            return;
        }
        $this->db->transException(false);

        CLI::write('Data demo selesai dibuat untuk "' . DemoData::COMPANY_NAME . '".', 'green');
        CLI::write('Login (password sama untuk semua akun demo, tampil sekali ini saja): ' . $password, 'yellow');
        CLI::write('Akun: demo_owner, demo_penjualan, demo_gudang, demo_keuangan, demo_hrd, demo_karyawan');
    }

    // ------------------------------------------------------------------ roles & users
    private function seedRolesAndUsers(string $password): array
    {
        $now = date('Y-m-d H:i:s');
        $defs = [
            ['Staf Penjualan', 'demo_penjualan', 'Sari Wulandari', ['dashboard' => 'v', 'sales' => 'vce', 'customers' => 'vce', 'inventory' => 'v']],
            ['Staf Gudang', 'demo_gudang', 'Bayu Saputra', ['dashboard' => 'v', 'inventory' => 'vcex', 'categories' => 'vce', 'units' => 'vce', 'suppliers' => 'vce', 'purchasing' => 'vce']],
            ['Staf Keuangan', 'demo_keuangan', 'Maya Anggraini', ['dashboard' => 'v', 'finance' => 'v', 'reports' => 'vx']],
            ['Staf HRD', 'demo_hrd', 'Hendra Kusuma', ['dashboard' => 'v', 'employees' => 'vce', 'attendance' => 'vce', 'payroll' => 'vcex']],
            ['Karyawan Self-Service', 'demo_karyawan', 'Dewi Lestari', ['dashboard' => 'v', 'my_attendance' => 'vc', 'payslip' => 'v']],
        ];
        $map = ['v' => 'view', 'c' => 'create', 'e' => 'edit', 'd' => 'delete', 'x' => 'export'];
        $users = ['owner' => $this->ownerId];

        foreach ($defs as [$roleName, $username, $fullName, $perm]) {
            $this->db->table('roles')->insert([
                'company_id' => $this->cid, 'role_name' => $roleName, 'is_owner' => 0,
                'description' => 'Role contoh (demo) - dapat diubah Owner',
                'created_at' => $now, 'updated_at' => $now,
            ]);
            $rid = (int) $this->db->insertID();

            foreach (Permission::MODULES as $module => $def) {
                $row = ['role_id' => $rid, 'module' => $module];
                foreach (Permission::ACTIONS as $a) {
                    $want = isset($perm[$module]) && str_contains($perm[$module], array_search($a, $map, true));
                    $row['can_' . $a] = ($want && in_array($a, $def['actions'], true)) ? 1 : 0;
                }
                $this->db->table('role_permissions')->insert($row);
            }

            $this->db->table('users')->insert([
                'company_id' => $this->cid, 'role_id' => $rid, 'full_name' => $fullName,
                'username' => $username, 'email' => $username . '@demo.ibms.test',
                'password_hash' => password_hash($password, PASSWORD_DEFAULT), 'status' => 'active',
                'created_at' => $now, 'updated_at' => $now,
            ]);
            $users[$username] = (int) $this->db->insertID();
        }

        return $users;
    }

    // ------------------------------------------------------------------ helpers
    private function ts(string $date, int $h1 = 9, int $h2 = 17): string
    {
        return sprintf('%s %02d:%02d:%02d', $date, mt_rand($h1, $h2), mt_rand(0, 59), mt_rand(0, 59));
    }

    private function day(int $offset): string
    {
        return date('Y-m-d', strtotime(($offset >= 0 ? '+' : '') . $offset . ' days'));
    }

    private function move(int $pid, ?string $ref, ?int $refId, string $type, float $in, float $out, float $cost, string $notes, string $at, int $by): void
    {
        $this->db->table('stock_movements')->insert([
            'company_id' => $this->cid, 'product_id' => $pid, 'reference_type' => $ref, 'reference_id' => $refId,
            'movement_type' => $type, 'quantity_in' => $in, 'quantity_out' => $out, 'unit_cost' => $cost,
            'balance_qty' => $this->stock[$pid], 'balance_value' => round($this->stock[$pid] * $this->avg[$pid], 2),
            'notes' => $notes, 'created_by' => $by, 'created_at' => $at,
        ]);
    }

    // ------------------------------------------------------------------ operational data
    private function seedOperational(array $u): void
    {
        $db  = $this->db;
        $cid = $this->cid;
        $cat = array_column($db->table('categories')->where('company_id', $cid)->get()->getResultArray(), 'id', 'category_name');
        $unit = array_column($db->table('units')->where('company_id', $cid)->get()->getResultArray(), 'id', 'unit_symbol');

        // ---- suppliers
        $sup = [];
        foreach ([
            ['PT Nusantara Elektronik Jaya', 'Budi Hartono', '0215550101', 'sales@nej.demo.test', 'Jl. Mangga Dua Raya 12, Jakarta Utara'],
            ['CV Mitra Kantor Sentosa', 'Ani Rahmawati', '0224445522', 'order@mks.demo.test', 'Jl. Braga 45, Bandung'],
            ['PT Rumah Tangga Makmur', 'Agus Salim', '0318887766', 'info@rtm.demo.test', 'Jl. Rungkut Industri 8, Surabaya'],
            ['UD Pangan Sejahtera', 'Lilis Suryani', '0274123987', 'pangan@ps.demo.test', 'Jl. Kaliurang Km 7, Sleman'],
            ['PT Distribusi Gadget Prima', 'Kevin Wijaya', '0215559090', 'cs@dgp.demo.test', 'Jl. Glodok Plaza 3, Jakarta Barat'],
        ] as $i => [$n, $c, $p, $e, $a]) {
            $db->table('suppliers')->insert(['company_id' => $cid, 'supplier_code' => sprintf('SUP-DEMO-%03d', $i + 1), 'supplier_name' => $n,
                'contact_person' => $c, 'phone' => $p, 'email' => $e, 'address' => $a, 'status' => 'active',
                'created_at' => $this->day(-95) . ' 09:00:00', 'updated_at' => $this->day(-95) . ' 09:00:00']);
            $sup[] = (int) $db->insertID();
        }

        // ---- customers
        $cus = [];
        foreach ([
            ['Toko Maju Bersama', '081211110001', 'Jl. Pasar Baru 21, Jakarta'], ['CV Karya Utama', '081211110002', 'Jl. Diponegoro 9, Semarang'],
            ['Pelanggan Umum', '081211110003', '-'], ['PT Cahaya Mandiri', '081211110004', 'Jl. Sudirman 100, Jakarta'],
            ['Warung Bu Tini', '081211110005', 'Jl. Melati 5, Yogyakarta'], ['Kantor Notaris Wibowo', '081211110006', 'Jl. Gajah Mada 31, Solo'],
            ['Sekolah Harapan Bangsa', '081211110007', 'Jl. Pendidikan 2, Bekasi'], ['Hotel Permata Indah', '081211110008', 'Jl. Pantai 77, Bali'],
            ['Klinik Sehat Sentosa', '081211110009', 'Jl. Kesehatan 14, Malang'], ['Andi Prasetyo', '081211110010', 'Jl. Kenanga 3, Depok'],
        ] as $i => [$n, $p, $a]) {
            $db->table('customers')->insert(['company_id' => $cid, 'customer_code' => sprintf('CUS-DEMO-%03d', $i + 1), 'customer_name' => $n,
                'phone' => $p, 'email' => 'cust' . ($i + 1) . '@demo.ibms.test', 'address' => $a, 'status' => 'active',
                'created_at' => $this->day(-95) . ' 09:00:00', 'updated_at' => $this->day(-95) . ' 09:00:00']);
            $cus[] = (int) $db->insertID();
        }

        // ---- products [name, category, unit, cost, price, min stock, supplier index]
        $prodDefs = [
            ['Smartphone Android 6/128GB', 'Elektronik', 'pcs', 2400000, 2899000, 5, 4], ['Earbuds Bluetooth TWS', 'Elektronik', 'pcs', 150000, 219000, 10, 4],
            ['Power Bank 10000mAh', 'Elektronik', 'pcs', 120000, 179000, 10, 4], ['Smart TV LED 32 inci', 'Elektronik', 'pcs', 1650000, 1999000, 3, 0],
            ['Kabel USB-C 1m', 'Elektronik', 'pcs', 18000, 35000, 30, 0],
            ['Printer Inkjet Multifungsi', 'Peralatan Kantor', 'pcs', 1100000, 1399000, 3, 1], ['Kertas A4 80gsm', 'Peralatan Kantor', 'dus', 285000, 340000, 8, 1],
            ['Pulpen Gel Hitam', 'Peralatan Kantor', 'box', 38000, 55000, 10, 1], ['Stapler Besar', 'Peralatan Kantor', 'pcs', 28000, 45000, 10, 1],
            ['Keyboard Wireless', 'Peralatan Kantor', 'pcs', 140000, 199000, 8, 1],
            ['Rice Cooker 1,5 Liter', 'Perlengkapan Rumah Tangga', 'pcs', 290000, 389000, 5, 2], ['Kipas Angin Berdiri', 'Perlengkapan Rumah Tangga', 'pcs', 230000, 319000, 5, 2],
            ['Lampu LED 12 Watt', 'Perlengkapan Rumah Tangga', 'pcs', 8500, 15000, 40, 2],
            ['Kopi Arabika 1 kg', 'Makanan dan Minuman', 'kg', 120000, 165000, 10, 3], ['Teh Celup Isi 25', 'Makanan dan Minuman', 'box', 14000, 22000, 20, 3],
            ['Air Mineral 600 ml', 'Makanan dan Minuman', 'dus', 42000, 58000, 15, 3], ['Tas Ransel Laptop', 'Lainnya', 'pcs', 130000, 199000, 8, 4],
            ['Mouse Gaming RGB', 'Elektronik', 'pcs', 95000, 149000, 8, 4],
        ];
        $prod = [];
        foreach ($prodDefs as $i => [$n, $c, $s, $cost, $price, $min, $si]) {
            $db->table('products')->insert(['company_id' => $cid, 'category_id' => $cat[$c], 'unit_id' => $unit[$s],
                'product_code' => sprintf('PRD-DEMO-%03d', $i + 1), 'product_name' => $n, 'purchase_price' => $cost, 'selling_price' => $price,
                'average_cost' => 0, 'current_stock' => 0, 'minimum_stock' => $min, 'description' => 'Produk contoh (demo)', 'status' => 'active',
                'created_at' => $this->day(-95) . ' 09:00:00', 'updated_at' => $this->day(-95) . ' 09:00:00']);
            $pid = (int) $db->insertID();
            $prod[$pid] = ['cost' => $cost, 'price' => $price, 'sup' => $si];
            $this->stock[$pid] = 0.0; $this->avg[$pid] = 0.0; $this->lastCost[$pid] = $cost;
        }
        $pids = array_keys($prod);

        // ---- build chronological events
        $events = [];
        $poNo = 0;
        // 14 purchase orders: tanggal pesan -88 .. -6
        $poPlan = ['received', 'received', 'received', 'received', 'received', 'received', 'received', 'received',
                   'received', 'received', 'partially_received', 'ordered', 'cancelled', 'ordered'];
        foreach ($poPlan as $k => $status) {
            $orderOff = -88 + (int) round($k * 82 / 13);
            $supIdx = $k % 5;
            $mine = array_values(array_filter($pids, fn ($p) => $prod[$p]['sup'] === $supIdx));
            if (count($mine) < 3) {   // supplier dengan sedikit produk: tambahkan beberapa produk lain
                $mine = array_merge($mine, array_slice(array_values(array_diff($pids, $mine)), mt_rand(0, 3), 2));
            }
            shuffle($mine);
            $lines = array_slice($mine, 0, mt_rand(3, min(5, count($mine))));
            $events[] = ['at' => $this->day($orderOff), 'seq' => 0, 'type' => 'po', 'k' => ++$poNo, 'status' => $status, 'sup' => $sup[$supIdx], 'lines' => $lines, 'off' => $orderOff];
        }
        // 46 penjualan: -80 .. -1
        $payPlan = [];
        for ($i = 0; $i < 46; $i++) {
            $off = -80 + (int) floor($i * 79 / 45) + mt_rand(0, 1);
            $off = min($off, -1);
            $r = mt_rand(1, 100);
            $kind = $r <= 62 ? 'paid' : ($r <= 80 ? 'partial' : ($r <= 94 ? 'unpaid' : 'cancel'));
            $events[] = ['at' => $this->day($off), 'seq' => 1, 'type' => 'sale', 'n' => $i + 1, 'kind' => $kind, 'off' => $off];
        }
        usort($events, fn ($a, $b) => [$a['at'], $a['seq']] <=> [$b['at'], $b['seq']]);

        foreach ($events as $ev) {
            if ($ev['type'] === 'po') {
                $this->makePo($ev, $prod, $u);
            } else {
                $this->makeSale($ev, $prod, $cus, $u);
            }
        }

        // satu penyesuaian stok (stock opname) agar riwayat lengkap
        $pid = $pids[6];
        if ($this->stock[$pid] >= 2) {
            $this->stock[$pid] -= 1;
            $this->move($pid, 'stock_adjustment', null, 'adjustment', 0, 1, $this->avg[$pid], 'Stock opname: selisih 1 dus (rusak)', $this->day(-10) . ' 16:30:00', $u['demo_gudang']);
        }

        // sinkronkan stok & biaya akhir ke tabel produk
        foreach ($pids as $pid) {
            $db->table('products')->where('id', $pid)->where('company_id', $cid)->update([
                'current_stock' => $this->stock[$pid], 'average_cost' => round($this->avg[$pid], 2), 'purchase_price' => $this->lastCost[$pid]]);
        }

        $this->seedHr($u);
    }

    private function makePo(array $ev, array $prod, array $u): void
    {
        $db = $this->db; $cid = $this->cid;
        $lines = []; $total = 0.0;
        foreach ($ev['lines'] as $pid) {
            $cost = round($prod[$pid]['cost'] * (mt_rand(97, 104) / 100), -2);
            $qty = $prod[$pid]['cost'] > 1000000 ? mt_rand(6, 14) : ($prod[$pid]['cost'] > 100000 ? mt_rand(15, 35) : mt_rand(40, 90));
            $lines[] = ['pid' => $pid, 'cost' => $cost, 'qty' => $qty, 'sub' => $cost * $qty];
            $total += $cost * $qty;
        }
        $orderDate = $ev['at'];
        $db->table('purchase_orders')->insert(['company_id' => $cid, 'po_number' => sprintf('PO-%s-D%03d', date('ymd', strtotime($orderDate)), $ev['k']),
            'supplier_id' => $ev['sup'], 'order_date' => $orderDate, 'expected_date' => date('Y-m-d', strtotime($orderDate . ' +5 days')),
            'total_amount' => $total, 'status' => $ev['status'], 'notes' => 'PO contoh (demo)', 'created_by' => $u['demo_gudang'],
            'created_at' => $this->ts($orderDate), 'updated_at' => $this->ts($orderDate)]);
        $poId = (int) $db->insertID();
        $itemIds = [];
        foreach ($lines as $i => $l) {
            $db->table('purchase_order_items')->insert(['company_id' => $cid, 'purchase_order_id' => $poId, 'product_id' => $l['pid'],
                'quantity' => $l['qty'], 'received_quantity' => 0, 'unit_price' => $l['cost'], 'subtotal' => $l['sub']]);
            $itemIds[$i] = (int) $db->insertID();
        }
        if (!in_array($ev['status'], ['received', 'partially_received'], true)) {
            return;
        }

        $recvDate = date('Y-m-d', strtotime($orderDate . ' +' . mt_rand(2, 4) . ' days'));
        if ($recvDate > date('Y-m-d')) {
            $recvDate = date('Y-m-d');
        }
        $db->table('goods_receipts')->insert(['company_id' => $cid, 'receipt_number' => sprintf('GR-%s-D%03d', date('ymd', strtotime($recvDate)), $ev['k']),
            'purchase_order_id' => $poId, 'received_date' => $recvDate, 'notes' => 'Penerimaan contoh (demo)', 'received_by' => $u['demo_gudang'],
            'created_at' => $this->ts($recvDate)]);
        $grId = (int) $db->insertID();
        $at = $recvDate . ' 13:00:00';

        foreach ($lines as $i => $l) {
            $qty = $ev['status'] === 'partially_received' ? ($i === 0 ? $l['qty'] : (int) floor($l['qty'] / 2)) : $l['qty'];
            if ($qty <= 0) {
                continue;
            }
            $pid = $l['pid'];
            $oldQ = $this->stock[$pid]; $oldA = $this->avg[$pid];
            $newQ = $oldQ + $qty;
            $this->avg[$pid] = round((($oldQ * $oldA) + ($qty * $l['cost'])) / $newQ, 2);
            $this->stock[$pid] = $newQ;
            $this->lastCost[$pid] = $l['cost'];
            $db->table('goods_receipt_items')->insert(['company_id' => $cid, 'goods_receipt_id' => $grId, 'purchase_order_item_id' => $itemIds[$i],
                'product_id' => $pid, 'quantity' => $qty, 'unit_cost' => $l['cost'], 'subtotal' => $qty * $l['cost']]);
            $db->table('purchase_order_items')->where('id', $itemIds[$i])->update(['received_quantity' => $qty]);
            $this->move($pid, 'goods_receipt', $grId, 'in', $qty, 0, $l['cost'], 'Penerimaan barang GR-D' . $ev['k'], $at, $u['demo_gudang']);
        }
    }

    private function makeSale(array $ev, array $prod, array $cus, array $u): void
    {
        $db = $this->db; $cid = $this->cid;
        $avail = array_values(array_filter(array_keys($prod), fn ($p) => $this->stock[$p] >= 2));
        if (!$avail) {
            return;
        }
        shuffle($avail);
        $items = []; $subtotal = 0.0;
        foreach (array_slice($avail, 0, mt_rand(1, min(4, count($avail)))) as $pid) {
            $max = (int) min(6, floor($this->stock[$pid] / 2));   // sisakan stok
            $qty = max(1, mt_rand(1, max(1, $max)));
            if ($prod[$pid]['price'] < 50000) {
                $qty = min((int) floor($this->stock[$pid] / 2), $qty * mt_rand(3, 8));
            }
            if ($qty < 1) {
                continue;
            }
            $items[] = ['pid' => $pid, 'qty' => $qty, 'price' => $prod[$pid]['price'], 'cost' => $this->avg[$pid]];
            $subtotal += $qty * $prod[$pid]['price'];
        }
        if (!$items) {
            return;
        }
        $discount = mt_rand(1, 100) <= 25 ? round($subtotal * 0.05, -3) : 0;
        $discount = min($discount, $subtotal);
        $grand = $subtotal - $discount;
        $date = $ev['at']; $at = $this->ts($date);
        $kind = $ev['kind'];
        $paid = $kind === 'paid' ? $grand : ($kind === 'partial' ? max(1000, round($grand * mt_rand(30, 60) / 100, -3)) : 0);
        if ($paid >= $grand && $kind === 'partial') {
            $paid = $grand - 1000;
        }
        $status = $kind === 'cancel' ? 'cancelled' : 'completed';
        $pstat = $paid <= 0 ? 'unpaid' : ($paid >= $grand ? 'paid' : 'partial');

        $db->table('sales')->insert(['company_id' => $cid, 'invoice_number' => sprintf('INV-%s-D%04d', date('Ymd', strtotime($date)), $ev['n']),
            'customer_id' => $cus[mt_rand(0, count($cus) - 1)], 'sale_date' => $at, 'subtotal' => $subtotal, 'discount' => $discount,
            'grand_total' => $grand, 'paid_amount' => $paid, 'payment_status' => $pstat, 'status' => $status,
            'notes' => $status === 'cancelled' ? 'Dibatalkan pelanggan (demo)' : 'Penjualan contoh (demo)', 'created_by' => $u['demo_penjualan'],
            'created_at' => $at, 'updated_at' => $at]);
        $sid = (int) $db->insertID();

        foreach ($items as $it) {
            $pid = $it['pid'];
            $db->table('sales_items')->insert(['company_id' => $cid, 'sales_id' => $sid, 'product_id' => $pid, 'quantity' => $it['qty'],
                'selling_price' => $it['price'], 'cost_price' => $it['cost'], 'subtotal' => $it['qty'] * $it['price']]);
            $this->stock[$pid] -= $it['qty'];
            $this->move($pid, 'sales', $sid, 'out', 0, $it['qty'], $it['cost'], 'Penjualan ' . $sid, $at, $u['demo_penjualan']);
            if ($status === 'cancelled') {
                $cancelAt = date('Y-m-d H:i:s', strtotime($at . ' +1 day'));
                if ($cancelAt > date('Y-m-d H:i:s')) {
                    $cancelAt = date('Y-m-d H:i:s');
                }
                $this->stock[$pid] += $it['qty'];
                $this->move($pid, 'sales_cancel', $sid, 'reversal', $it['qty'], 0, $it['cost'], 'Pembatalan penjualan ' . $sid, $cancelAt, $u['owner']);
            }
        }

        if ($paid > 0) {
            // paid: kadang dua cicilan; partial: satu pembayaran
            $parts = ($kind === 'paid' && mt_rand(1, 100) <= 30) ? [round($paid * 0.5, -3), 0] : [$paid, 0];
            $parts[1] = $paid - $parts[0];
            foreach ($parts as $n => $amt) {
                if ($amt <= 0) {
                    continue;
                }
                $pd = date('Y-m-d H:i:s', min(strtotime($at . ' +' . ($n * mt_rand(2, 9)) . ' days'), time()));
                $method = ['cash', 'transfer', 'transfer', 'other'][mt_rand(0, 3)];
                $db->table('payments')->insert(['company_id' => $cid, 'sales_id' => $sid, 'payment_date' => $pd, 'amount' => $amt,
                    'payment_method' => $method, 'reference_number' => $method === 'transfer' ? 'TRX' . mt_rand(100000, 999999) : null,
                    'notes' => 'Pembayaran contoh (demo)', 'created_by' => $u['demo_keuangan'], 'created_at' => $pd]);
            }
        }
    }

    // ------------------------------------------------------------------ HR
    private function seedHr(array $u): void
    {
        $db = $this->db; $cid = $this->cid;
        $emps = [
            ['EMP-001', 'Rina Pratama', 'female', 'Direktur', 'Manajemen', 12000000, null, '2022-01-10'],
            ['EMP-002', 'Sari Wulandari', 'female', 'Staf Penjualan', 'Penjualan', 5500000, $u['demo_penjualan'], '2023-03-01'],
            ['EMP-003', 'Bayu Saputra', 'male', 'Staf Gudang', 'Gudang', 5200000, $u['demo_gudang'], '2023-05-15'],
            ['EMP-004', 'Maya Anggraini', 'female', 'Staf Keuangan', 'Keuangan', 6500000, $u['demo_keuangan'], '2022-08-01'],
            ['EMP-005', 'Hendra Kusuma', 'male', 'Staf HRD', 'SDM', 6000000, $u['demo_hrd'], '2022-11-07'],
            ['EMP-006', 'Dewi Lestari', 'female', 'Staf Administrasi', 'Administrasi', 4800000, $u['demo_karyawan'], '2024-02-12'],
            ['EMP-007', 'Fajar Nugroho', 'male', 'Kurir', 'Gudang', 4500000, null, '2024-06-03'],
            ['EMP-008', 'Putri Amelia', 'female', 'Staf Penjualan', 'Penjualan', 5300000, null, '2025-01-20'],
        ];
        $ids = [];
        foreach ($emps as $i => [$code, $name, $g, $pos, $dept, $sal, $uid, $join]) {
            $db->table('employees')->insert(['company_id' => $cid, 'user_id' => $uid, 'employee_code' => $code, 'full_name' => $name, 'gender' => $g,
                'phone' => '0812900000' . ($i + 1), 'email' => 'emp' . ($i + 1) . '@demo.ibms.test', 'address' => 'Alamat contoh (demo)',
                'position' => $pos, 'department' => $dept, 'join_date' => $join, 'employment_type' => $i === 6 ? 'contract' : 'permanent',
                'basic_salary' => $sal, 'status' => 'active', 'created_at' => $join . ' 09:00:00', 'updated_at' => $join . ' 09:00:00']);
            $ids[(int) $db->insertID()] = $sal;
        }

        $start = date('Y-m-01', strtotime('first day of -2 month'));
        $end = date('Y-m-d', strtotime('-1 day'));
        $counts = [];   // eid => ym => status counts
        $rows = [];
        for ($d = strtotime($start); $d <= strtotime($end); $d += 86400) {
            if ((int) date('N', $d) >= 6) {
                continue;
            }
            $date = date('Y-m-d', $d); $ym = date('Y-m', $d);
            foreach ($ids as $eid => $_) {
                $r = mt_rand(1, 100);
                $st = $r <= 91 ? 'present' : ($r <= 95 ? 'leave' : ($r <= 98 ? 'sick' : 'absent'));
                $in = $out = null;
                if ($st === 'present') {
                    $in = sprintf('%02d:%02d:00', mt_rand(7, 8), $st === 'present' ? mt_rand(0, 1) ? mt_rand(30, 59) : mt_rand(0, 15) : 0);
                    $out = sprintf('%02d:%02d:00', mt_rand(16, 17), mt_rand(0, 59));
                }
                $rows[] = ['company_id' => $cid, 'employee_id' => $eid, 'attendance_date' => $date, 'check_in' => $in, 'check_out' => $out,
                    'status' => $st, 'notes' => null, 'created_by' => $u['demo_hrd'], 'created_at' => $date . ' 17:30:00', 'updated_at' => $date . ' 17:30:00'];
                $counts[$eid][$ym][$st] = ($counts[$eid][$ym][$st] ?? 0) + 1;
            }
        }
        foreach (array_chunk($rows, 200) as $chunk) {
            $db->table('attendances')->insertBatch($chunk);
        }

        // payroll: 2 bulan lalu & bulan lalu = finalized; bulan ini = draft (sama seperti alur Payroll::generate)
        foreach ([-2, -1, 0] as $m) {
            $ts = strtotime('first day of ' . ($m >= 0 ? '+' : '') . $m . ' month');
            $ym = date('Y-m', $ts);
            foreach ($ids as $eid => $sal) {
                $c = $counts[$eid][$ym] ?? [];
                $present = $c['present'] ?? 0; $absent = $c['absent'] ?? 0;
                if ($present + $absent + ($c['leave'] ?? 0) + ($c['sick'] ?? 0) === 0) {
                    continue;
                }
                $final = $m < 0;
                $allow = $final ? $present * 25000 : 0;
                $deduct = $final ? round($sal * 0.015, -3) + $absent * round($sal / 22, -3) : 0;
                $net = $sal + $allow - $deduct;
                $when = $final ? date('Y-m-d H:i:s', strtotime('last day of ' . date('Y-m', $ts) . ' 17:00:00')) : null;
                $db->table('payrolls')->insert(['company_id' => $cid, 'employee_id' => $eid, 'payroll_month' => (int) date('n', $ts), 'payroll_year' => (int) date('Y', $ts),
                    'basic_salary' => $sal, 'allowance' => $allow, 'deduction' => $deduct, 'net_salary' => $net, 'present_days' => $present,
                    'leave_days' => $c['leave'] ?? 0, 'sick_days' => $c['sick'] ?? 0, 'absent_days' => $absent,
                    'notes' => $final ? 'Uang makan Rp25.000/hari hadir; potongan BPJS 1,5% + absen (demo)' : null,
                    'status' => $final ? 'finalized' : 'draft', 'finalized_at' => $when, 'created_by' => $u['demo_hrd'],
                    'created_at' => $when ?? date('Y-m-d H:i:s'), 'updated_at' => $when ?? date('Y-m-d H:i:s')]);
            }
        }
    }
}
