<?php

namespace Uaizap\Sdk\Model;

class ChatbotAIFunction
{
    public ?string $id;
    public string $name;
    public string $description;
    public bool $active;
    public string $method;
    public string $endpoint;
    public ?string $headers;
    public ?string $body;
    public ?string $parameters;
    public ?string $undocumentedParameters;
    public bool $header_error;
    public bool $body_error;
    public ?string $owner;
    public ?string $created;
    public ?string $updated;

    public function __construct(array $data)
    {
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'];
        $this->description = $data['description'];
        $this->active = $data['active'];
        $this->method = $data['method'];
        $this->endpoint = $data['endpoint'];
        $this->headers = $data['headers'] ?? null;
        $this->body = $data['body'] ?? null;
        $this->parameters = $data['parameters'] ?? null;
        $this->undocumentedParameters = $data['undocumentedParameters'] ?? null;
        $this->header_error = $data['header_error'];
        $this->body_error = $data['body_error'];
        $this->owner = $data['owner'] ?? null;
        $this->created = $data['created'] ?? null;
        $this->updated = $data['updated'] ?? null;
    }
}
