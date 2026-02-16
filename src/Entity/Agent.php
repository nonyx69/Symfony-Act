<?php

namespace App\Entity;

use App\Repository\AgentRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AgentRepository::class)]
class Agent
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $codeName = null;

    #[ORM\Column(length: 255)]
    private ?string $accesCode = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $badgelt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodeName(): ?string
    {
        return $this->codeName;
    }

    public function setCodeName(string $codeName): static
    {
        $this->codeName = $codeName;

        return $this;
    }

    public function getAccesCode(): ?string
    {
        return $this->accesCode;
    }

    public function setAccesCode(string $accesCode): static
    {
        $this->accesCode = $accesCode;

        return $this;
    }

    public function getBadgeID(): ?string
    {
        return $this->badgeID;
    }

    public function setBadgeID(?string $badgeID): static
    {
        $this->badgeID = $badgeID;

        return $this;
    }
}
