<?php

namespace App\Filters;

use App\Libraries\Permission;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Authenticates the request against the DATABASE (not just the session):
 * the user must exist and be active, belong to an existing company, and
 * hold a role of that same company. The verified identity is handed to
 * Permission/Tenant for the rest of the request.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $userId = (int) session()->get('user_id');

        if ($userId <= 0) {
            return $this->deny('Silakan login terlebih dahulu.');
        }

        $user = \Config\Database::connect()->table('users u')
            ->select('u.id, u.company_id, u.role_id, u.status, u.full_name,
                      u.username, r.role_name, r.is_owner, r.company_id AS role_company_id,
                      c.name AS company_name')
            ->join('roles r', 'r.id = u.role_id')
            ->join('companies c', 'c.id = u.company_id')
            ->where('u.id', $userId)
            ->get()->getRowArray();

        if (
            !$user
            || $user['status'] !== 'active'
            || (int) $user['company_id'] <= 0
            || (int) $user['role_company_id'] !== (int) $user['company_id']
        ) {
            session()->destroy();

            return $this->deny('Akun tidak aktif atau tidak valid. Silakan hubungi Owner perusahaan Anda.');
        }

        Permission::boot($user);

        // keep the convenience copies in session in sync with the database
        $sess = session();
        if (
            (int) $sess->get('company_id') !== (int) $user['company_id']
            || $sess->get('role_name') !== $user['role_name']
            || $sess->get('company_name') !== $user['company_name']
        ) {
            $sess->set([
                'company_id'   => (int) $user['company_id'],
                'role_id'      => (int) $user['role_id'],
                'role_name'    => $user['role_name'],
                'company_name' => $user['company_name'],
            ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }

    private function deny(string $message)
    {
        return redirect()->to(site_url('login'))->with('error', $message);
    }
}
