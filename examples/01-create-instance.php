<?php

require_once __DIR__ . '/../vendor/autoload.php';

$adminToken = 'YOUR_ADMIN_TOKEN';
$instanceName = 'my-new-instance';

try {
    $adminClient = Uaizap\Sdk\UaizapClient::createWithAdminToken($adminToken);
    $instance = $adminClient->initInstance($instanceName);

    echo "Instance created successfully:\n";
    print_r($instance);
} catch (Uaizap\Sdk\UaizapException $e) {
    echo 'Error: ' . $e->getMessage();
}

