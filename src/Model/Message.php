<?php

namespace Uaizap\Sdk\Model;

class Message
{
    public string $id;
    public string $messageid;
    public string $chatid;
    public string $sender;
    public ?string $senderName;
    public ?bool $isGroup;
    public ?bool $fromMe;
    public string $messageType;
    public string $source;
    public int $messageTimestamp;
    public string $status;
    public ?string $text;
    public ?string $quoted;
    public ?string $edited;
    public ?string $reaction;
    public ?string $vote;
    public ?string $convertOptions;
    public ?string $buttonOrListid;
    public ?string $owner;
    public ?string $error;
    public $content;
    public ?bool $wasSentByApi;
    public ?string $sendFunction;
    public $sendPayload;
    public ?string $fileURL;
    public ?string $send_folder_id;
    public ?string $track_source;
    public ?string $track_id;
    public ?object $ai_metadata;
    public ?string $sender_pn;
    public ?string $sender_lid;

    public function __construct(array $data)
    {
        $this->id = $data['id'];
        $this->messageid = $data['messageid'];
        $this->chatid = $data['chatid'];
        $this->sender = $data['sender'];
        $this->senderName = $data['senderName'] ?? null;
        $this->isGroup = $data['isGroup'] ?? null;
        $this->fromMe = $data['fromMe'] ?? null;
        $this->messageType = $data['messageType'];
        $this->source = $data['source'];
        $this->messageTimestamp = $data['messageTimestamp'];
        $this->status = $data['status'];
        $this->text = $data['text'] ?? null;
        $this->quoted = $data['quoted'] ?? null;
        $this->edited = $data['edited'] ?? null;
        $this->reaction = $data['reaction'] ?? null;
        $this->vote = $data['vote'] ?? null;
        $this->convertOptions = $data['convertOptions'] ?? null;
        $this->buttonOrListid = $data['buttonOrListid'] ?? null;
        $this->owner = $data['owner'] ?? null;
        $this->error = $data['error'] ?? null;
        $this->content = $data['content'] ?? null;
        $this->wasSentByApi = $data['wasSentByApi'] ?? null;
        $this->sendFunction = $data['sendFunction'] ?? null;
        $this->sendPayload = $data['sendPayload'] ?? null;
        $this->fileURL = $data['fileURL'] ?? null;
        $this->send_folder_id = $data['send_folder_id'] ?? null;
        $this->track_source = $data['track_source'] ?? null;
        $this->track_id = $data['track_id'] ?? null;
        $this->ai_metadata = isset($data['ai_metadata']) ? (object) $data['ai_metadata'] : null;
        $this->sender_pn = $data['sender_pn'] ?? null;
        $this->sender_lid = $data['sender_lid'] ?? null;
    }
}
