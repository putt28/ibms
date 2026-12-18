<?php

namespace App\Commands;

use App\Libraries\DemoData;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class DemoRemove extends BaseCommand
{
    protected $group       = 'IBMS';
    protected $name        = 'demo:remove';
    protected $description = 'Hapus data demo (hanya perusahaan "PT Demo Sejahtera (DEMO)"). Data perusahaan lain tidak disentuh.';
    protected $usage       = 'demo:remove [--yes]';
    protected $options     = ['--yes' => 'Lewati konfirmasi'];

    public function run(array $params)
    {
        $id = DemoData::companyId();

        if ($id === null) {
            CLI::write('Tidak ada data demo. Tidak ada yang dihapus.', 'yellow');

            return;
        }

        if (CLI::getOption('yes') === null && CLI::prompt('Hapus SEMUA data perusahaan demo "' . DemoData::COMPANY_NAME . '"? Ketik "hapus demo" untuk lanjut') !== 'hapus demo') {
            CLI::write('Dibatalkan.', 'yellow');

            return;
        }

        foreach (DemoData::remove($id) as $table => $n) {
            CLI::write(str_pad($table, 24) . $n);
        }
        CLI::write('Data demo dihapus. Perusahaan lain tidak disentuh.', 'green');
    }
}
