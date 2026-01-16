<?php

namespace Uaizap\Sdk\Tests;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Uaizap\Sdk\UaizapClient;

class UaizapClientTest extends TestCase
{
    public function testInitInstance()
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode(['response' => 'Instance created successfully', 'token' => 'fake-token'])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $uaizapClient = UaizapClient::createWithAdminToken('fake-admin-token');
        $uaizapClient->setClient($client);

        $response = $uaizapClient->initInstance('test-instance');

        $this->assertEquals('Instance created successfully', $response['response']);
        $this->assertEquals('fake-token', $response['token']);
    }
}
