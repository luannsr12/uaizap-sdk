<?php

namespace Uaizap\Sdk\Model;

class Group
{
    public string $JID;
    public ?string $OwnerJID;
    public ?string $OwnerPN;
    public string $Name;
    public ?string $NameSetAt;
    public ?string $NameSetBy;
    public ?string $NameSetByPN;
    public ?string $Topic;
    public ?string $TopicID;
    public ?string $TopicSetAt;
    public ?string $TopicSetBy;
    public ?string $TopicSetByPN;
    public ?bool $TopicDeleted;
    public bool $IsLocked;
    public bool $IsAnnounce;
    public ?string $AnnounceVersionID;
    public bool $IsEphemeral;
    public int $DisappearingTimer;
    public bool $IsIncognito;
    public bool $IsParent;
    public bool $IsJoinApprovalRequired;
    public ?string $LinkedParentJID;
    public bool $IsDefaultSubGroup;
    public ?string $DefaultMembershipApprovalMode;
    public string $GroupCreated;
    public ?string $CreatorCountryCode;
    public ?string $ParticipantVersionID;
    public array $Participants;
    public string $MemberAddMode;
    public string $AddressingMode;
    public bool $OwnerCanSendMessage;
    public bool $OwnerIsAdmin;
    public ?string $DefaultSubGroupId;
    public ?string $invite_link;
    public ?string $request_participants;

    public function __construct(array $data)
    {
        $this->JID = $data['JID'];
        $this->OwnerJID = $data['OwnerJID'] ?? null;
        $this->OwnerPN = $data['OwnerPN'] ?? null;
        $this->Name = $data['Name'];
        $this->NameSetAt = $data['NameSetAt'] ?? null;
        $this->NameSetBy = $data['NameSetBy'] ?? null;
        $this->NameSetByPN = $data['NameSetByPN'] ?? null;
        $this->Topic = $data['Topic'] ?? null;
        $this->TopicID = $data['TopicID'] ?? null;
        $this->TopicSetAt = $data['TopicSetAt'] ?? null;
        $this->TopicSetBy = $data['TopicSetBy'] ?? null;
        $this->TopicSetByPN = $data['TopicSetByPN'] ?? null;
        $this->TopicDeleted = $data['TopicDeleted'] ?? null;
        $this->IsLocked = $data['IsLocked'];
        $this->IsAnnounce = $data['IsAnnounce'];
        $this->AnnounceVersionID = $data['AnnounceVersionID'] ?? null;
        $this->IsEphemeral = $data['IsEphemeral'];
        $this->DisappearingTimer = $data['DisappearingTimer'];
        $this->IsIncognito = $data['IsIncognito'];
        $this->IsParent = $data['IsParent'];
        $this->IsJoinApprovalRequired = $data['IsJoinApprovalRequired'];
        $this->LinkedParentJID = $data['LinkedParentJID'] ?? null;
        $this->IsDefaultSubGroup = $data['IsDefaultSubGroup'];
        $this->DefaultMembershipApprovalMode = $data['DefaultMembershipApprovalMode'] ?? null;
        $this->GroupCreated = $data['GroupCreated'];
        $this->CreatorCountryCode = $data['CreatorCountryCode'] ?? null;
        $this->ParticipantVersionID = $data['ParticipantVersionID'] ?? null;
        $this->Participants = array_map(fn ($participant) => new GroupParticipant($participant), $data['Participants'] ?? []);
        $this->MemberAddMode = $data['MemberAddMode'];
        $this->AddressingMode = $data['AddressingMode'];
        $this->OwnerCanSendMessage = $data['OwnerCanSendMessage'];
        $this->OwnerIsAdmin = $data['OwnerIsAdmin'];
        $this->DefaultSubGroupId = $data['DefaultSubGroupId'] ?? null;
        $this->invite_link = $data['invite_link'] ?? null;
        $this->request_participants = $data['request_participants'] ?? null;
    }
}
