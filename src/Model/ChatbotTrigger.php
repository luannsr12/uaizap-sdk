<?php

namespace Uaizap\Sdk\Model;

class ChatbotTrigger
{
    public ?string $id;
    public bool $active;
    public string $type;
    public ?string $agent_id;
    public ?string $flow_id;
    public ?string $quickReply_id;
    public bool $ignoreGroups;
    public ?string $lead_field;
    public ?string $lead_operator;
    public ?string $lead_value;
    public int $priority;
    public ?string $wordsToStart;
    public int $responseDelay_seconds;
    public ?string $owner;
    public ?string $created;
    public ?string $updated;

    public function __construct(array $data)
    {
        $this->id = $data['id'] ?? null;
        $this->active = $data['active'];
        $this->type = $data['type'];
        $this->agent_id = $data['agent_id'] ?? null;
        $this->flow_id = $data['flow_id'] ?? null;
        $this->quickReply_id = $data['quickReply_id'] ?? null;
        $this->ignoreGroups = $data['ignoreGroups'];
        $this->lead_field = $data['lead_field'] ?? null;
        $this->lead_operator = $data['lead_operator'] ?? null;
        $this->lead_value = $data['lead_value'] ?? null;
        $this->priority = $data['priority'];
        $this->wordsToStart = $data['wordsToStart'] ?? null;
        $this->responseDelay_seconds = $data['responseDelay_seconds'];
        $this->owner = $data['owner'] ?? null;
        $this->created = $data['created'] ?? null;
        $this->updated = $data['updated'] ?? null;
    }
}
