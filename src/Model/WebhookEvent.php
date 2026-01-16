<?php

namespace Uaizap\Sdk\Model;

class WebhookEvent
{
    public string $event;
    public string $instance;
    public object $data;

    public function __construct(array $data)
    {
        $this->event = $data['event'];
        $this->instance = $data['instance'];
        $this->data = (object) $data['data'];
    }
}
