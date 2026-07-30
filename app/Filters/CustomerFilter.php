<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class CustomerFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Check if user is logged in
        if (!$session->get('is_logged_in')) {
            return redirect()->to('/login')
                ->with('error', 'Please log in to access this page.');
        }

        // Check if user has customer role
        if ($session->get('user_role') !== 'customer') {
            return redirect()->to('/')
                ->with('error', 'You do not have permission to access this page.');
        }

        return true;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nothing to do here
    }
}
