<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'company_id',
        'category_name',
        'description'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
}