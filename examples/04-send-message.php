<?php

require_once __DIR__ . '/../vendor/autoload.php';

$instanceToken = 'YOUR_INSTANCE_TOKEN';
$number = '5511999999999';
$message = 'Hello, world!';

try {
    $client = new Uaizap\Sdk\UaizapClient($instanceToken);
    $response = $client->sendText($number, $message);

    echo "Send message response:\n";
    print_r($response);
} catch (Uaizap\Sdk\UaizapException $e) {
    echo 'Error: ' . $e->getMessage();
}

