<?php

namespace Uaizap\Sdk\Model;

class Webhook
{
    public string $id;
    public bool $enabled;
    public string $url;
    public array $events;
    public bool $addUrlTypesMessages;
    public bool $addUrlEvents;
    public array $excludeMessages;

    public function __construct(array $data)
    {
        $this->id = $data['id'];
        $this->enabled = $data['enabled'];
        $this->url = $data['url'];
        $this->events = $data['events'];
        $this->addUrlTypesMessages = $data['addUrlTypesMessages'];
        $this->addUrlEvents = $data['addUrlEvents'];
        $this->excludeMessages = $data['excludeMessages'];
    }
}
