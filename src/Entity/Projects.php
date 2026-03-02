<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Enum\ProjectState;
use App\Repository\ProjectsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProjectsRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Projects
{
    use TimestampableTrait;

    
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    #[ORM\Column(type: 'string', enumType: ProjectState::class)]
    private ?ProjectState $state = null;

    #[ORM\OneToMany(mappedBy:'project', targetEntity: ProjectUser::class)]
    private $projectUsers;

    #[ORM\OneToMany(mappedBy: 'project', targetEntity: Tasks::class)]
    private $tasks;



    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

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

    public function getState(): ?ProjectState
    {
        return $this->state;
    }

    public function setState(?ProjectState $state): static
    {
        $this->state = $state;

        return $this;
    }

    public function getProjectUsers()
    {
        return $this->projectUsers;
    }

    public function getTasks()
    {
        return $this->tasks;
    }
}
