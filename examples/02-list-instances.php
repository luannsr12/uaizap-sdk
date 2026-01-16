<?php

require_once __DIR__ . '/../vendor/autoload.php';

$adminToken = 'YOUR_ADMIN_TOKEN';

try {
    $adminClient = Uaizap\Sdk\UaizapClient::createWithAdminToken($adminToken);
    $instances = $adminClient->listAllInstances();

    echo "Instances:\n";
    print_r($instances);
} catch (Uaizap\Sdk\UaizapException $e) {
    echo 'Error: ' . $e->getMessage();
}

