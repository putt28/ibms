<?php

namespace App\Controllers;

use App\Libraries\Permission;
use App\Libraries\Tenant;

/**
 * Custom roles + permission matrix, scoped to the Owner's company.
 *
 *  - The Owner role is system-defined: it cannot be edited or deleted.
 *  - A role in use by users cannot be deleted.
 *  - Anyone other than the Owner who may edit roles can only grant
 *    permissions that he holds himself (no privilege escalation) and can
 *    not touch his own role.
 */
class Roles extends BaseController
{
    private function db()
    {
        return \Config\Database::connect();
    }

    private function findRole(int $id): ?array
    {
        return $this->db()->table('roles')
            ->where('id', $id)
            ->where('company_id', Tenant::id())
            ->get()->getRowArray() ?: null;
    }

    private function permissionsOf(int $roleId): array
    {
        $out = [];
        $rows = $this->db()->table('role_permissions')
            ->where('role_id', $roleId)->get()->getResultArray();
        foreach ($rows as $r) {
            foreach (Permission::ACTIONS as $a) {
                $out[$r['module']][$a] = (bool) $r['can_' . $a];
            }
        }

        return $out;
    }

    /** Parse the posted matrix into a clean module => [actions] array. */
    private function postedMatrix(): array
    {
        $posted = $this->request->getPost('perm');
        $posted = is_array($posted) ? $posted : [];
        $clean  = [];

        foreach (Permission::MODULES as $module => $def) {
            $row = [];
            foreach (Permission::ACTIONS as $action) {
                $row[$action] = in_array($action, $def['actions'], true)
                    && isset($posted[$module][$action])
                    && (string) $posted[$module][$action] === '1';
            }
            // create/edit/delete/export make no sense without view
            if (!$row['view']) {
                $row = array_fill_keys(Permission::ACTIONS, false);
            }
            $clean[$module] = $row;
        }

        return $clean;
    }

    private function saveMatrix(int $roleId, array $matrix): void
    {
        $db = $this->db();
        $db->table('role_permissions')->where('role_id', $roleId)->delete();

        foreach ($matrix as $module => $row) {
            if (!array_filter($row)) {
                continue; // nothing granted: no row
            }
            $record = ['role_id' => $roleId, 'module' => $module];
            foreach (Permission::ACTIONS as $a) {
                $record['can_' . $a] = $row[$a] ? 1 : 0;
            }
            $db->table('role_permissions')->insert($record);
        }
    }

    /** Non-owners may only grant what they hold. */
    private function escalates(array $matrix): bool
    {
        if (Permission::isOwner()) {
            return false;
        }
        foreach ($matrix as $module => $row) {
            foreach ($row as $action => $granted) {
                if ($granted && !Permission::can($module, $action)) {
                    return true;
                }
            }
        }

        return false;
    }

    private function validateName(string $name, ?int $excludeId = null): ?string
    {
        if (mb_strlen($name) < 2 || mb_strlen($name) > 50) {
            return 'Nama role harus 2–50 karakter.';
        }
        if (strtolower($name) === 'owner') {
            return 'Nama "Owner" dicadangkan untuk pemilik perusahaan.';
        }
        $builder = $this->db()->table('roles')
            ->where('company_id', Tenant::id())
            ->where('role_name', $name);
        if ($excludeId !== null) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0
            ? 'Nama role sudah digunakan di perusahaan ini.'
            : null;
    }

    public function index()
    {
        $roles = $this->db()->query(
            'SELECT r.id, r.role_name, r.description, r.is_owner,
                    (SELECT COUNT(*) FROM users u WHERE u.role_id = r.id AND u.company_id = r.company_id) AS user_count,
                    (SELECT COUNT(*) FROM role_permissions p WHERE p.role_id = r.id AND p.can_view = 1) AS module_count
               FROM roles r
              WHERE r.company_id = ?
              ORDER BY r.is_owner DESC, r.role_name ASC',
            [Tenant::id()]
        )->getResultArray();

        return view('roles/index', [
            'title'       => 'Role & Permission',
            'roles'       => $roles,
            'totalModules' => count(Permission::MODULES),
            'myRoleId'    => (int) (Permission::identity()['role_id'] ?? 0),
        ]);
    }

    public function create()
    {
        return view('roles/form', [
            'title'  => 'Tambah Role',
            'mode'   => 'create',
            'role'   => null,
            'matrix' => [],
            'mine'   => Permission::matrix(),
        ]);
    }

    public function store()
    {
        $name   = trim((string) $this->request->getPost('role_name'));
        $desc   = trim((string) $this->request->getPost('description'));
        $matrix = $this->postedMatrix();

        $errors = [];
        if ($e = $this->validateName($name)) {
            $errors[] = $e;
        }
        if (mb_strlen($desc) > 255) {
            $errors[] = 'Deskripsi maksimal 255 karakter.';
        }
        if ($this->escalates($matrix)) {
            $errors[] = 'Anda tidak dapat memberikan izin yang tidak Anda miliki.';
        }
        if ($errors) {
            return redirect()->to(site_url('roles/create'))->withInput()->with('errors', $errors);
        }

        $db  = $this->db();
        $now = date('Y-m-d H:i:s');
        $db->transStart();
        $db->table('roles')->insert([
            'company_id'  => Tenant::id(),
            'role_name'   => $name,
            'description' => $desc === '' ? null : $desc,
            'is_owner'    => 0,
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);
        $roleId = (int) $db->insertID();
        $this->saveMatrix($roleId, $matrix);
        $db->transComplete();

        if (!$db->transStatus()) {
            return redirect()->to(site_url('roles/create'))->withInput()
                ->with('errors', ['Gagal menyimpan role.']);
        }

        return redirect()->to(site_url('roles'))->with('success', 'Role berhasil dibuat.');
    }

    public function edit(int $id)
    {
        $role = $this->findRole($id);

        if (!$role) {
            return redirect()->to(site_url('roles'))->with('error', 'Role tidak ditemukan.');
        }
        if ((int) $role['is_owner'] === 1) {
            return redirect()->to(site_url('roles'))->with('error', 'Role Owner bersifat tetap dan tidak dapat diubah.');
        }
        if ($id === (int) (Permission::identity()['role_id'] ?? 0)) {
            return redirect()->to(site_url('roles'))->with('error', 'Anda tidak dapat mengubah role Anda sendiri.');
        }

        return view('roles/form', [
            'title'  => 'Edit Role',
            'mode'   => 'edit',
            'role'   => $role,
            'matrix' => $this->permissionsOf($id),
            'mine'   => Permission::matrix(),
        ]);
    }

    public function update(int $id)
    {
        $role = $this->findRole($id);

        if (!$role || (int) $role['is_owner'] === 1) {
            return redirect()->to(site_url('roles'))->with('error', 'Role tidak ditemukan atau tidak dapat diubah.');
        }
        if ($id === (int) (Permission::identity()['role_id'] ?? 0)) {
            return redirect()->to(site_url('roles'))->with('error', 'Anda tidak dapat mengubah role Anda sendiri.');
        }

        $name   = trim((string) $this->request->getPost('role_name'));
        $desc   = trim((string) $this->request->getPost('description'));
        $matrix = $this->postedMatrix();

        $errors = [];
        if ($e = $this->validateName($name, $id)) {
            $errors[] = $e;
        }
        if (mb_strlen($desc) > 255) {
            $errors[] = 'Deskripsi maksimal 255 karakter.';
        }
        if ($this->escalates($matrix)) {
            $errors[] = 'Anda tidak dapat memberikan izin yang tidak Anda miliki.';
        }
        if ($errors) {
            return redirect()->to(site_url('roles/edit/' . $id))->withInput()->with('errors', $errors);
        }

        $db = $this->db();
        $db->transStart();
        $db->table('roles')->where('id', $id)->where('company_id', Tenant::id())->update([
            'role_name'   => $name,
            'description' => $desc === '' ? null : $desc,
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);
        $this->saveMatrix($id, $matrix);
        $db->transComplete();

        if (!$db->transStatus()) {
            return redirect()->to(site_url('roles/edit/' . $id))->withInput()
                ->with('errors', ['Gagal menyimpan role.']);
        }

        return redirect()->to(site_url('roles'))->with('success', 'Role dan izin berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $role = $this->findRole($id);

        if (!$role) {
            return redirect()->to(site_url('roles'))->with('error', 'Role tidak ditemukan.');
        }
        if ((int) $role['is_owner'] === 1) {
            return redirect()->to(site_url('roles'))->with('error', 'Role Owner tidak dapat dihapus.');
        }
        if ($id === (int) (Permission::identity()['role_id'] ?? 0)) {
            return redirect()->to(site_url('roles'))->with('error', 'Anda tidak dapat menghapus role Anda sendiri.');
        }

        $inUse = $this->db()->table('users')
            ->where('role_id', $id)->where('company_id', Tenant::id())
            ->countAllResults();

        if ($inUse > 0) {
            return redirect()->to(site_url('roles'))
                ->with('error', "Role masih dipakai oleh {$inUse} user. Pindahkan user ke role lain terlebih dahulu.");
        }

        $this->db()->table('roles')->where('id', $id)->where('company_id', Tenant::id())->delete();

        return redirect()->to(site_url('roles'))->with('success', 'Role berhasil dihapus.');
    }
}
