<?php

namespace App\Filters;

use App\Libraries\Permission;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Route filter:  perm:<module>,<action>   e.g. 'perm:sales,create'
 * Must run after 'auth'. Enforced on the server for every route, so typing
 * the URL by hand cannot bypass a menu that is hidden in the UI.
 */
class PermissionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!Permission::booted()) {
            return redirect()->to(site_url('login'));
        }

        $module = $arguments[0] ?? '';
        $action = $arguments[1] ?? 'view';

        if (!Permission::can($module, $action)) {
            // POST/AJAX callers get a plain 403; browsers are sent back.
            if ($request->getMethod() !== 'GET' || $request->isAJAX()) {
                return service('response')
                    ->setStatusCode(403)
                    ->setBody('403 - Anda tidak memiliki izin untuk tindakan ini.');
            }

            return redirect()->to(site_url('dashboard'))
                ->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
