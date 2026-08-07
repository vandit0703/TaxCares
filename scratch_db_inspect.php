<?php
// Initialize CodeIgniter framework
define('FCPATH', __DIR__ . '/public/');
require __DIR__ . '/app/Config/Paths.php';
$paths = new Config\Paths();
require $paths->systemDirectory . '/bootstrap.php';

$db = \Config\Database::connect();
$query = $db->query("SELECT * FROM gst_parties WHERE party_gstin = '24FNHPM5444R1Z9' OR id = 10");
$results = $query->getResultArray();

echo "DB RESULTS:\n";
print_r($results);
