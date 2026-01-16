<?php

namespace Uaizap\Sdk\Model;

class Label
{
    public string $id;
    public string $name;
    public int $color;
    public string $colorHex;
    public ?string $labelid;
    public ?string $owner;
    public string $created;
    public string $updated;

    public function __construct(array $data)
    {
        $this->id = $data['id'];
        $this->name = $data['name'];
        $this->color = $data['color'];
        $this->colorHex = $data['colorHex'];
        $this->labelid = $data['labelid'] ?? null;
        $this->owner = $data['owner'] ?? null;
        $this->created = $data['created'];
        $this->updated = $data['updated'];
    }
}
