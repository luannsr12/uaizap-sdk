<?php

namespace Uaizap\Sdk\Model;

class Attendant
{
    public string $id;
    public string $name;
    public ?string $phone;
    public ?string $email;
    public ?string $department;
    public ?string $customField01;
    public ?string $customField02;
    public ?string $owner;
    public string $created;
    public string $updated;

    public function __construct(array $data)
    {
        $this->id = $data['id'];
        $this->name = $data['name'];
        $this->phone = $data['phone'] ?? null;
        $this->email = $data['email'] ?? null;
        $this->department = $data['department'] ?? null;
        $this->customField01 = $data['customField01'] ?? null;
        $this->customField02 = $data['customField02'] ?? null;
        $this->owner = $data['owner'] ?? null;
        $this->created = $data['created'];
        $this->updated = $data['updated'];
    }
}
