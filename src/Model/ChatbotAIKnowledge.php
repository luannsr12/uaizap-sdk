<?php

namespace Uaizap\Sdk\Model;

class ChatbotAIKnowledge
{
    public string $id;
    public bool $active;
    public string $tittle;
    public string $content;
    public ?string $vectorStatus;
    public bool $isVectorized;
    public int $lastVectorizedAt;
    public ?string $owner;
    public int $priority;
    public string $created;
    public string $updated;

    public function __construct(array $data)
    {
        $this->id = $data['id'];
        $this->active = $data['active'];
        $this->tittle = $data['tittle'];
        $this->content = $data['content'];
        $this->vectorStatus = $data['vectorStatus'] ?? null;
        $this->isVectorized = $data['isVectorized'];
        $this->lastVectorizedAt = $data['lastVectorizedAt'];
        $this->owner = $data['owner'] ?? null;
        $this->priority = $data['priority'];
        $this->created = $data['created'];
        $this->updated = $data['updated'];
    }
}
