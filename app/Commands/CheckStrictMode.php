<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class CheckStrictMode extends BaseCommand
{
    protected $group       = 'App';
    protected $name        = 'db:check-strict';
    protected $description = 'Verify that STRICT_TRANS_TABLES is active for the current DB connection.';
    protected $usage       = 'db:check-strict';
    protected $arguments   = [];
    protected $options     = [];

    public function run(array $params)
    {
        $db   = \Config\Database::connect();
        $row  = $db->query('SELECT @@SESSION.sql_mode AS mode')->getRowArray();
        $mode = $row['mode'] ?? '';

        CLI::write('sql_mode: ' . $mode, 'white');

        $hasStrict = str_contains($mode, 'STRICT_TRANS_TABLES')
                  || str_contains($mode, 'STRICT_ALL_TABLES');

        if ($hasStrict) {
            CLI::write('Strict mode: ACTIVE (STRICT_ALL_TABLES covers STRICT_TRANS_TABLES)', 'green');
        } else {
            CLI::write('Strict mode: NOT ACTIVE — check strictOn in Database.php / .env', 'red');
        }
    }
}
