<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Enum\TaskState;
use App\Repository\TasksRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TasksRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Tasks
{
    use TimestampableTrait;

    
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $value = null;

    #[ORM\Column(type: 'string', enumType: TaskState::class)]
    private ?TaskState $state = null;

    #[ORM\ManyToOne(targetEntity: Projects::class, inversedBy: 'tasks')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Projects $project = null;

    #[ORM\ManyToOne(targetEntity: Users::class, inversedBy: 'tasks')]
    #[ORM\JoinColumn(nullable: false)]



    private ?Users $user = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(string $value): static
    {
        $this->value = $value;

        return $this;
    }

    public function getProject(): ?Projects
    {
        return $this->project;
    }

    public function setProject(?Projects $project): static
    {
        $this->project = $project;

        return $this;
    }

    public function getUser(): ?Users
    {
        return $this->user;
    }

    public function setUser(?Users $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getState(): ?TaskState
    {
        return $this->state;
    }

    public function setState(TaskState $state): static
    {
        $this->state = $state;

        return $this;
    }
}
