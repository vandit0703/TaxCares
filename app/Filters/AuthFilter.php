<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('auth');

        if (!is_logged_in()) {
            // Store the intended URL so we can redirect after login
            $currentUrl = current_url();
            $baseUrl    = rtrim(site_url(), '/');

            // Only store redirect_url for non-auth pages
            $path = trim(service('uri')->getPath(), '/');
            if (!str_starts_with($path, 'login') && !str_starts_with($path, 'register') && !str_starts_with($path, 'auth/')) {
                session()->set('redirect_url', $currentUrl);
            }

            return redirect()->to(site_url('login'))->with('message', 'Please sign in to continue.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No post-processing needed
    }
}
