<?php

require_once __DIR__ . '/../vendor/autoload.php';

$adminToken = 'YOUR_ADMIN_TOKEN';
$instanceId = 'INSTANCE_ID';

try {
    $adminClient = Uaizap\Sdk\UaizapClient::createWithAdminToken($adminToken);
    $response = $adminClient->delete($instanceId);

    echo "Delete instance response:\n";
    print_r($response);
} catch (Uaizap\Sdk\UaizapException $e) {
    echo 'Error: ' . $e->getMessage();
}

