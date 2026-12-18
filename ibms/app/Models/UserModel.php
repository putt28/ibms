<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'company_id',
        'role_id',
        'full_name',
        'username',
        'email',
        'password_hash',
        'status',
        'last_login'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
}
