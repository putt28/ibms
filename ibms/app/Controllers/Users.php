<?php

namespace App\Controllers;

use App\Libraries\Permission;
use App\Libraries\Tenant;

/**
 * User management - strictly inside the Owner's own company.
 *
 * Rules enforced here (not only in the UI):
 *   - every query is scoped to Tenant::id();
 *   - the role of a user must be a role of the same company;
 *   - only an Owner can assign the Owner role or touch an Owner account;
 *   - the last active Owner of a company cannot be demoted/disabled.
 */
class Users extends BaseController
{
    private function db()
    {
        return \Config\Database::connect();
    }

    /** Roles the current user may hand out. */
    private function roles(): array
    {
        $builder = $this->db()->table('roles')
            ->select('id, role_name, is_owner')
            ->where('company_id', Tenant::id())
            ->orderBy('is_owner', 'DESC')
            ->orderBy('role_name', 'ASC');

        if (!Permission::isOwner()) {
            $builder->where('is_owner', 0);
        }

        return $builder->get()->getResultArray();
    }

    private function findUser(int $id): ?array
    {
        return $this->db()->table('users u')
            ->select('u.*, r.is_owner, r.role_name')
            ->join('roles r', 'r.id = u.role_id')
            ->where('u.id', $id)
            ->where('u.company_id', Tenant::id())
            ->get()->getRowArray() ?: null;
    }

    /** A non-owner manager must not manage owner accounts. */
    private function mayManage(array $user): bool
    {
        return Permission::isOwner() || (int) $user['is_owner'] === 0;
    }

    private function roleIsValid(int $roleId): bool
    {
        $role = $this->db()->table('roles')
            ->where('id', $roleId)
            ->where('company_id', Tenant::id())
            ->get()->getRowArray();

        if (!$role) {
            return false;
        }

        return Permission::isOwner() || (int) $role['is_owner'] === 0;
    }

    private function activeOwnerCount(): int
    {
        return $this->db()->table('users u')
            ->join('roles r', 'r.id = u.role_id')
            ->where('u.company_id', Tenant::id())
            ->where('r.is_owner', 1)
            ->where('u.status', 'active')
            ->countAllResults();
    }

    private function usernameExists(string $username, ?int $excludeId = null): bool
    {
        // usernames are globally unique because login does not ask for a company
        $builder = $this->db()->table('users')->where('username', $username);
        if ($excludeId !== null) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }

    private function emailExists(?string $email, ?int $excludeId = null): bool
    {
        if ($email === null) {
            return false;
        }
        $builder = $this->db()->table('users')->where('email', $email);
        if ($excludeId !== null) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }

    private function getFormData(): array
    {
        $email = trim((string) $this->request->getPost('email'));

        return [
            'full_name' => trim((string) $this->request->getPost('full_name')),
            'username'  => trim((string) $this->request->getPost('username')),
            'email'     => $email === '' ? null : strtolower($email),
            'role_id'   => (int) $this->request->getPost('role_id'),
        ];
    }

    private function validateUserData(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        if (mb_strlen($data['full_name']) < 3 || mb_strlen($data['full_name']) > 100) {
            $errors[] = 'Nama lengkap harus 3–100 karakter.';
        }
        if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $data['username'])) {
            $errors[] = 'Username harus 3–50 karakter, hanya huruf, angka, titik, atau underscore.';
        }
        if ($this->usernameExists($data['username'], $excludeId)) {
            $errors[] = 'Username sudah digunakan.';
        }
        if ($data['email'] !== null) {
            if (mb_strlen($data['email']) > 150 || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Format email tidak valid.';
            } elseif ($this->emailExists($data['email'], $excludeId)) {
                $errors[] = 'Email sudah digunakan.';
            }
        }
        if (!$this->roleIsValid($data['role_id'])) {
            $errors[] = 'Role yang dipilih tidak valid.';
        }

        return $errors;
    }

    private function redirectErrors(array $errors, string $url)
    {
        return redirect()->to(site_url($url))->withInput()->with('errors', $errors);
    }

    public function index()
    {
        $users = $this->db()->table('users u')
            ->select('u.id, u.full_name, u.username, u.email, u.status,
                      u.last_login, u.created_at, r.role_name, r.is_owner')
            ->join('roles r', 'r.id = u.role_id')
            ->where('u.company_id', Tenant::id())
            ->orderBy('u.id', 'DESC')
            ->get()->getResultArray();

        return view('users/index', [
            'title'         => 'User Management',
            'users'         => $users,
            'totalUsers'    => count($users),
            'currentUserId' => Permission::userId(),
        ]);
    }

    public function create()
    {
        return view('users/form', [
            'title' => 'Tambah User',
            'mode'  => 'create',
            'user'  => null,
            'roles' => $this->roles(),
        ]);
    }

    public function store()
    {
        $data     = $this->getFormData();
        $password = (string) $this->request->getPost('password');
        $confirm  = (string) $this->request->getPost('password_confirm');

        $errors = $this->validateUserData($data);

        if (strlen($password) < 8) {
            $errors[] = 'Password minimal 8 karakter.';
        }
        if (strlen($password) > 72) {
            $errors[] = 'Password maksimal 72 karakter.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Konfirmasi password tidak cocok.';
        }
        if ($errors) {
            return $this->redirectErrors($errors, 'users/create');
        }

        $now = date('Y-m-d H:i:s');
        $data['company_id']    = Tenant::id();          // never from the form
        $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        $data['status']        = 'active';
        $data['created_at']    = $now;
        $data['updated_at']    = $now;

        try {
            if (!$this->db()->table('users')->insert($data)) {
                throw new \RuntimeException('Insert user gagal.');
            }
        } catch (\Throwable $e) {
            log_message('error', 'Gagal tambah user: ' . $e->getMessage());

            return $this->redirectErrors(['Gagal menyimpan user. Periksa username dan email.'], 'users/create');
        }

        return redirect()->to(site_url('users'))->with('success', 'User baru berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $user = $this->findUser($id);

        if (!$user || !$this->mayManage($user)) {
            return redirect()->to(site_url('users'))->with('error', 'User tidak ditemukan.');
        }

        return view('users/form', [
            'title' => 'Edit User',
            'mode'  => 'edit',
            'user'  => $user,
            'roles' => $this->roles(),
        ]);
    }

    public function update(int $id)
    {
        $user = $this->findUser($id);

        if (!$user || !$this->mayManage($user)) {
            return redirect()->to(site_url('users'))->with('error', 'User tidak ditemukan.');
        }

        $data   = $this->getFormData();
        $errors = $this->validateUserData($data, $id);

        $newRole      = $this->db()->table('roles')->where('id', $data['role_id'])
            ->where('company_id', Tenant::id())->get()->getRowArray();
        $newIsOwner   = $newRole && (int) $newRole['is_owner'] === 1;
        $wasOwner     = (int) $user['is_owner'] === 1;

        if ($id === Permission::userId() && $wasOwner && !$newIsOwner) {
            $errors[] = 'Tidak dapat menurunkan role akun Owner sendiri.';
        }
        if ($wasOwner && $user['status'] === 'active' && !$newIsOwner && $this->activeOwnerCount() <= 1) {
            $errors[] = 'Owner aktif terakhir tidak boleh diubah rolenya.';
        }
        if ($errors) {
            return $this->redirectErrors($errors, 'users/edit/' . $id);
        }

        $data['updated_at'] = date('Y-m-d H:i:s');

        try {
            $this->db()->table('users')
                ->where('id', $id)
                ->where('company_id', Tenant::id())
                ->update($data);
        } catch (\Throwable $e) {
            log_message('error', 'Gagal update user: ' . $e->getMessage());

            return $this->redirectErrors(['Gagal memperbarui user. Periksa username dan email.'], 'users/edit/' . $id);
        }

        return redirect()->to(site_url('users'))->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggleStatus(int $id)
    {
        $user = $this->findUser($id);

        if (!$user || !$this->mayManage($user)) {
            return redirect()->to(site_url('users'))->with('error', 'User tidak ditemukan.');
        }
        if ($id === Permission::userId()) {
            return redirect()->to(site_url('users'))->with('error', 'Tidak bisa menonaktifkan akun sendiri.');
        }

        $newStatus = $user['status'] === 'active' ? 'inactive' : 'active';

        if (
            $newStatus === 'inactive'
            && (int) $user['is_owner'] === 1
            && $this->activeOwnerCount() <= 1
        ) {
            return redirect()->to(site_url('users'))->with('error', 'Owner aktif terakhir tidak boleh dinonaktifkan.');
        }

        $this->db()->table('users')
            ->where('id', $id)
            ->where('company_id', Tenant::id())
            ->update(['status' => $newStatus, 'updated_at' => date('Y-m-d H:i:s')]);

        return redirect()->to(site_url('users'))
            ->with('success', 'Status user berhasil diubah menjadi ' . $newStatus . '.');
    }

    public function resetPassword(int $id)
    {
        $user = $this->findUser($id);

        if (!$user || !$this->mayManage($user)) {
            return redirect()->to(site_url('users'))->with('error', 'User tidak ditemukan.');
        }

        $password = (string) $this->request->getPost('new_password');
        $confirm  = (string) $this->request->getPost('confirm_password');

        if (strlen($password) < 8 || strlen($password) > 72) {
            return redirect()->to(site_url('users/edit/' . $id))->with('error', 'Password harus 8–72 karakter.');
        }
        if ($password !== $confirm) {
            return redirect()->to(site_url('users/edit/' . $id))->with('error', 'Konfirmasi password tidak cocok.');
        }

        $this->db()->table('users')
            ->where('id', $id)
            ->where('company_id', Tenant::id())
            ->update([
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);

        return redirect()->to(site_url('users/edit/' . $id))->with('success', 'Password berhasil diperbarui.');
    }
}
