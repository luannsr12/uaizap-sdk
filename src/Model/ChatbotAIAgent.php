<?php

namespace Uaizap\Sdk\Model;

class ChatbotAIAgent
{
    public ?string $id;
    public string $name;
    public string $provider;
    public string $model;
    public string $apikey;
    public ?string $basePrompt;
    public ?int $maxTokens;
    public ?int $temperature;
    public ?int $diversityLevel;
    public ?int $frequencyPenalty;
    public ?int $presencePenalty;
    public ?bool $signMessages;
    public ?bool $readMessages;
    public ?int $maxMessageLength;
    public ?int $typingDelay_seconds;
    public ?int $contextTimeWindow_hours;
    public ?int $contextMaxMessages;
    public ?int $contextMinMessages;
    public ?string $owner;
    public ?string $created;
    public ?string $updated;

    public function __construct(array $data)
    {
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'];
        $this->provider = $data['provider'];
        $this->model = $data['model'];
        $this->apikey = $data['apikey'];
        $this->basePrompt = $data['basePrompt'] ?? null;
        $this->maxTokens = $data['maxTokens'] ?? null;
        $this->temperature = $data['temperature'] ?? null;
        $this->diversityLevel = $data['diversityLevel'] ?? null;
        $this->frequencyPenalty = $data['frequencyPenalty'] ?? null;
        $this->presencePenalty = $data['presencePenalty'] ?? null;
        $this->signMessages = $data['signMessages'] ?? null;
        $this->readMessages = $data['readMessages'] ?? null;
        $this->maxMessageLength = $data['maxMessageLength'] ?? null;
        $this->typingDelay_seconds = $data['typingDelay_seconds'] ?? null;
        $this->contextTimeWindow_hours = $data['contextTimeWindow_hours'] ?? null;
        $this->contextMaxMessages = $data['contextMaxMessages'] ?? null;
        $this->contextMinMessages = $data['contextMinMessages'] ?? null;
        $this->owner = $data['owner'] ?? null;
        $this->created = $data['created'] ?? null;
        $this->updated = $data['updated'] ?? null;
    }
}
