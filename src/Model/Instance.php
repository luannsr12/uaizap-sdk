<?php

namespace Uaizap\Sdk\Model;

class Instance
{
    public string $id;
    public string $token;
    public string $status;
    public ?string $paircode;
    public ?string $qrcode;
    public string $name;
    public ?string $profileName;
    public ?string $profilePicUrl;
    public ?bool $isBusiness;
    public ?string $plataform;
    public ?string $systemName;
    public ?string $owner;
    public ?string $current_presence;
    public ?string $lastDisconnect;
    public ?string $lastDisconnectReason;
    public ?string $adminField01;
    public ?string $adminField02;
    public ?string $openai_apikey;
    public ?bool $chatbot_enabled;
    public ?bool $chatbot_ignoreGroups;
    public ?string $chatbot_stopConversation;
    public ?int $chatbot_stopMinutes;
    public ?int $chatbot_stopWhenYouSendMsg;
    public ?object $fieldsMap;
    public ?string $currentTime;
    public string $created;
    public string $updated;

    public function __construct(array $data)
    {
        $this->id = $data['id'];
        $this->token = $data['token'];
        $this->status = $data['status'];
        $this->paircode = $data['paircode'] ?? null;
        $this->qrcode = $data['qrcode'] ?? null;
        $this->name = $data['name'];
        $this->profileName = $data['profileName'] ?? null;
        $this->profilePicUrl = $data['profilePicUrl'] ?? null;
        $this->isBusiness = $data['isBusiness'] ?? null;
        $this->plataform = $data['plataform'] ?? null;
        $this->systemName = $data['systemName'] ?? null;
        $this->owner = $data['owner'] ?? null;
        $this->current_presence = $data['current_presence'] ?? null;
        $this->lastDisconnect = $data['lastDisconnect'] ?? null;
        $this->lastDisconnectReason = $data['lastDisconnectReason'] ?? null;
        $this->adminField01 = $data['adminField01'] ?? null;
        $this->adminField02 = $data['adminField02'] ?? null;
        $this->openai_apikey = $data['openai_apikey'] ?? null;
        $this->chatbot_enabled = $data['chatbot_enabled'] ?? null;
        $this->chatbot_ignoreGroups = $data['chatbot_ignoreGroups'] ?? null;
        $this->chatbot_stopConversation = $data['chatbot_stopConversation'] ?? null;
        $this->chatbot_stopMinutes = $data['chatbot_stopMinutes'] ?? null;
        $this->chatbot_stopWhenYouSendMsg = $data['chatbot_stopWhenYouSendMsg'] ?? null;
        $this->fieldsMap = isset($data['fieldsMap']) ? (object) $data['fieldsMap'] : null;
        $this->currentTime = $data['currentTime'] ?? null;
        $this->created = $data['created'];
        $this->updated = $data['updated'];
    }
}
