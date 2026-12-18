<?php

namespace App\Controllers;


class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to(site_url('dashboard'));
        }

        return view('auth/login');
        
    }

    public function attempt()
    {
        // ====================================
        // 1. VALIDASI INPUT LOGIN
        // ====================================
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'Username dan password wajib diisi.'
                );
        }

        $username = trim(
            (string) $this->request->getPost('username')
        );

        $password = (string)
            $this->request->getPost('password');

        // ====================================
        // 2. AMBIL DATA USER DAN ROLE
        // ====================================
        $db = \Config\Database::connect();

        $user = $db->table('users')
            ->select('users.*, roles.role_name, roles.is_owner, roles.company_id AS role_company_id')
            ->join('roles', 'roles.id = users.role_id')
            ->groupStart()
                ->where('users.username', $username)
                ->orWhere('users.email', $username)
            ->groupEnd()
            ->get()
            ->getRowArray();

        // same message for "unknown user" and "wrong password"
        if (
            !$user ||
            !password_verify($password, $user['password_hash'])
        ) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Username atau password salah.');
        }

        if ($user['status'] !== 'active') {
            return redirect()
                ->to(site_url('login'))
                ->with('error', 'Akun dinonaktifkan. Hubungi Owner perusahaan Anda.');
        }

        // the account must belong to a company and hold a role of that company
        if (
            empty($user['company_id'])
            || (int) $user['role_company_id'] !== (int) $user['company_id']
        ) {
            return redirect()
                ->to(site_url('login'))
                ->with('error', 'Akun belum terhubung dengan perusahaan. Hubungi Owner.');
        }

        $company = $db->table('companies')
            ->where('id', (int) $user['company_id'])
            ->get()->getRowArray();

        if (!$company) {
            return redirect()
                ->to(site_url('login'))
                ->with('error', 'Perusahaan tidak ditemukan.');
        }

        // rehash transparently when the cost/algorithm changed
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            $db->table('users')->where('id', $user['id'])->update([
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
        }

        session()->regenerate(true);
        session()->set([
            'user_id'      => (int) $user['id'],
            'company_id'   => (int) $user['company_id'],
            'company_name' => $company['name'],
            'role_id'      => (int) $user['role_id'],
            'role_name'    => $user['role_name'],
            'full_name'    => $user['full_name'],
            'username'     => $user['username'],
            'isLoggedIn'   => true,
        ]);

        $db->table('users')->where('id', $user['id'])->update([
            'last_login' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('dashboard'));
    }

    public function logout()
    {
        session()->destroy();

        return redirect()
            ->to(site_url('login'))
            ->with(
                'success',
                'Berhasil logout.'
            );
    }
}
