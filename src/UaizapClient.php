<?php

namespace Uaizap\Sdk;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class UaizapClient
{
    private const BASE_URI = 'https://{subdomain}.uazapi.com';

    private Client $client;
    private ?string $token;
    private string $subdomain;

    public function __construct(?string $token, string $subdomain = 'free')
    {
        $this->token = $token;
        $this->subdomain = $subdomain;
        $this->client = new Client([
            'base_uri' => $this->getBaseUri(),
            'headers' => [
                'token' => $this->token,
            ],
        ]);
    }

    public static function createWithAdminToken(string $adminToken, string $subdomain = 'free'): self
    {
        $client = new self(null, $subdomain);
        $client->client = new Client([
            'base_uri' => $client->getBaseUri(),
            'headers' => [
                'admintoken' => $adminToken,
            ],
        ]);

        return $client;
    }

    public function setToken(string $token): void
    {
        $this->token = $token;
        $this->client = new Client([
            'base_uri' => $this->getBaseUri(),
            'headers' => [
                'token' => $this->token,
            ],
        ]);
    }

    /**
     * @throws UaizapException
     */
    public function initInstance(
        string $name,
        ?string $systemName = null,
        ?string $adminField01 = null,
        ?string $adminField02 = null,
        ?string $fingerprintProfile = null,
        ?string $browser = null
    ): array {
        $options = [
            'json' => array_filter([
                'name' => $name,
                'systemName' => $systemName,
                'adminField01' => $adminField01,
                'adminField02' => $adminField02,
                'fingerprintProfile' => $fingerprintProfile,
                'browser' => $browser,
            ]),
        ];

        return $this->request('POST', 'instance/init', $options);
    }

    /**
     * @return Model\Instance[]
     * @throws UaizapException
     */
    public function listAllInstances(): array
    {
        $response = $this->request('GET', 'instance/all');

        return array_map(fn ($instance) => new Model\Instance($instance), $response);
    }

    /**
     * @throws UaizapException
     */
    public function connectInstance(?string $phone = null): array
    {
        $options = [
            'json' => array_filter([
                'phone' => $phone,
            ]),
        ];

        return $this->request('POST', 'instance/connect', $options);
    }

    /**
     * @throws UaizapException
     */
    public function delete(string $id): array
    {
        return $this->request('DELETE', "instance/{$id}");
    }

    /**
     * @throws UaizapException
     */
    public function logout(): array
    {
        return $this->request('POST', 'instance/logout');
    }

    /**
     * @throws UaizapException
     */
    public function status(): Model\Instance
    {
        $response = $this->request('GET', 'instance/status');

        return new Model\Instance($response);
    }

    /**
     * @throws UaizapException
     */
    public function update(string $id, array $data): array
    {
        $options = [
            'json' => $data,
        ];

        return $this->request('PUT', "instance/{$id}", $options);
    }

    /**
     * @throws UaizapException
     */
    public function sendText(string $number, string $message, array $options = []): array
    {
        $payload = array_merge($options, [
            'number' => $number,
            'message' => $message,
        ]);

        return $this->request('POST', 'message/sendText', ['json' => $payload]);
    }

    /**
     * @throws UaizapException
     */
    public function sendImage(string $number, string $path, array $options = []): array
    {
        $payload = [
            [
                'name' => 'number',
                'contents' => $number,
            ],
            [
                'name' => 'path',
                'contents' => fopen($path, 'r'),
            ],
        ];

        foreach ($options as $key => $value) {
            $payload[] = [
                'name' => $key,
                'contents' => $value,
            ];
        }

        return $this->request('POST', 'message/sendImage', ['multipart' => $payload]);
    }

    /**
     * @throws UaizapException
     */
    public function sendVideo(string $number, string $path, array $options = []): array
    {
        $payload = [
            [
                'name' => 'number',
                'contents' => $number,
            ],
            [
                'name' => 'path',
                'contents' => fopen($path, 'r'),
            ],
        ];

        foreach ($options as $key => $value) {
            $payload[] = [
                'name' => $key,
                'contents' => $value,
            ];
        }

        return $this->request('POST', 'message/sendVideo', ['multipart' => $payload]);
    }

    /**
     * @throws UaizapException
     */
    public function sendAudio(string $number, string $path, array $options = []): array
    {
        $payload = [
            [
                'name' => 'number',
                'contents' => $number,
            ],
            [
                'name' => 'path',
                'contents' => fopen($path, 'r'),
            ],
        ];

        foreach ($options as $key => $value) {
            $payload[] = [
                'name' => $key,
                'contents' => $value,
            ];
        }

        return $this->request('POST', 'message/sendAudio', ['multipart' => $payload]);
    }

    /**
     * @throws UaizapException
     */
    public function sendDocument(string $number, string $path, array $options = []): array
    {
        $payload = [
            [
                'name' => 'number',
                'contents' => $number,
            ],
            [
                'name' => 'path',
                'contents' => fopen($path, 'r'),
            ],
        ];

        foreach ($options as $key => $value) {
            $payload[] = [
                'name' => $key,
                'contents' => $value,
            ];
        }

        return $this->request('POST', 'message/sendDocument', ['multipart' => $payload]);
    }

    public function setClient(Client $client): void
    {
        $this->client = $client;
    }

    private function getBaseUri(): string
    {
        return str_replace('{subdomain}', $this->subdomain, self::BASE_URI);
    }

    /**
     * @throws UaizapException
     */
    private function request(string $method, string $uri, array $options = []): array
    {
        try {
            $response = $this->client->request($method, $uri, $options);
            return json_decode($response->getBody()->getContents(), true);
        } catch (GuzzleException $e) {
            throw new UaizapException($e->getMessage(), $e->getCode(), $e);
        }
    }
}
