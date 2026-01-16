<?php

require_once __DIR__ . '/../vendor/autoload.php';

$instanceToken = 'YOUR_INSTANCE_TOKEN';

try {
    $client = new Uaizap\Sdk\UaizapClient($instanceToken);
    $response = $client->connectInstance();

    echo "Connect response:\n";
    print_r($response);
} catch (Uaizap\Sdk\UaizapException $e) {
    echo 'Error: ' . $e->getMessage();
}

