<?php

namespace Uaizap\Sdk\Model;

class QuickReply
{
    public string $id;
    public bool $onWhatsApp;
    public ?string $docName;
    public ?string $file;
    public string $shortCut;
    public string $text;
    public ?string $type;
    public ?string $owner;
    public string $created;
    public string $updated;

    public function __construct(array $data)
    {
        $this->id = $data['id'];
        $this->onWhatsApp = $data['onWhatsApp'];
        $this->docName = $data['docName'] ?? null;
        $this->file = $data['file'] ?? null;
        $this->shortCut = $data['shortCut'];
        $this->text = $data['text'];
        $this->type = $data['type'] ?? null;
        $this->owner = $data['owner'] ?? null;
        $this->created = $data['created'];
        $this->updated = $data['updated'];
    }
}
