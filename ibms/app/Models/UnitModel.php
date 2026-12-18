<?php

namespace App\Models;

use CodeIgniter\Model;

class UnitModel extends Model
{
    protected $table = 'units';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'company_id',
        'unit_name',
        'unit_symbol'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
}
