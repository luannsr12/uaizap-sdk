<?php

namespace Uaizap\Sdk\Model;

class GroupParticipant
{
    public string $JID;
    public ?string $LID;
    public ?string $PhoneNumber;
    public bool $IsAdmin;
    public bool $IsSuperAdmin;
    public ?string $DisplayName;
    public ?int $Error;
    public ?object $AddRequest;

    public function __construct(array $data)
    {
        $this->JID = $data['JID'];
        $this->LID = $data['LID'] ?? null;
        $this->PhoneNumber = $data['PhoneNumber'] ?? null;
        $this->IsAdmin = $data['IsAdmin'];
        $this->IsSuperAdmin = $data['IsSuperAdmin'];
        $this->DisplayName = $data['DisplayName'] ?? null;
        $this->Error = $data['Error'] ?? null;
        $this->AddRequest = isset($data['AddRequest']) ? (object) $data['AddRequest'] : null;
    }
}
