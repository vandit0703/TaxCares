<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Services;

class MigrateController extends Controller
{
    public function index()
    {
        // Secret token check — change this to a strong random value
        // and set MIGRATE_SECRET in your .env file
        $secret = env('MIGRATE_SECRET', '');
        $token  = $this->request->getGet('token');

        if ($secret === '' || $token !== $secret) {
            return $this->response->setStatusCode(403)->setBody('Forbidden');
        }

        try {
            $migrate = Services::migrations();
            $migrate->latest();

            return $this->response->setBody('Migrations ran successfully.');
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)
                ->setBody('Migration failed: ' . $e->getMessage());
        }
    }
}
