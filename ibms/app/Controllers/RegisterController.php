<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\CompanyProvisioner;

class RegisterController extends BaseController
{
    public function index()
    {
        return view('auth/register');
    }

    public function store()
    {
        // Validasi formulir registrasi
        $rules = [
            'company_name' => [
                'label' => 'Nama Perusahaan',
                'rules' => 'required|min_length[3]|max_length[150]'
            ],
            'name' => [
                'label' => 'Nama Owner',
                'rules' => 'required|min_length[3]|max_length[100]'
            ],
            'username' => [
                'label' => 'Username',
                'rules' => 'required|min_length[3]|max_length[50]|alpha_dash|is_unique[users.username]'
            ],
            'email' => [
                'label' => 'Email',
                'rules' => 'required|valid_email|max_length[150]|is_unique[users.email]'
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required|min_length[8]|max_length[72]'
            ],
            'password_confirm' => [
                'label' => 'Konfirmasi Password',
                'rules' => 'required|matches[password]'
            ]
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'errors',
                    $this->validator->getErrors()
                );
        }

        try {
            CompanyProvisioner::create([
                'company_name' => (string) $this->request->getPost('company_name'),
                'owner_name'   => (string) $this->request->getPost('name'),
                'username'     => (string) $this->request->getPost('username'),
                'email'        => (string) $this->request->getPost('email'),
                'password'     => (string) $this->request->getPost('password'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Registrasi perusahaan gagal: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Registrasi gagal. Periksa data dan coba lagi.');
        }

        return redirect()->to('/login')
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }
}
