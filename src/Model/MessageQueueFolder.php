<?php

namespace Uaizap\Sdk\Model;

class MessageQueueFolder
{
    public string $id;
    public ?string $info;
    public string $status;
    public ?int $scheduled_for;
    public ?int $delayMax;
    public ?int $delayMin;
    public ?int $log_delivered;
    public ?int $log_failed;
    public ?int $log_played;
    public ?int $log_read;
    public ?int $log_sucess;
    public ?int $log_total;
    public ?string $owner;
    public string $created;
    public string $updated;

    public function __construct(array $data)
    {
        $this->id = $data['id'];
        $this->info = $data['info'] ?? null;
        $this->status = $data['status'];
        $this->scheduled_for = $data['scheduled_for'] ?? null;
        $this->delayMax = $data['delayMax'] ?? null;
        $this->delayMin = $data['delayMin'] ?? null;
        $this->log_delivered = $data['log_delivered'] ?? null;
        $this->log_failed = $data['log_failed'] ?? null;
        $this->log_played = $data['log_played'] ?? null;
        $this->log_read = $data['log_read'] ?? null;
        $this->log_sucess = $data['log_sucess'] ?? null;
        $this->log_total = $data['log_total'] ?? null;
        $this->owner = $data['owner'] ?? null;
        $this->created = $data['created'];
        $this->updated = $data['updated'];
    }
}
