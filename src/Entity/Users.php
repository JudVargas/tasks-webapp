<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Enum\UserState;
use App\Repository\UsersRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UsersRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Users
{
    use TimestampableTrait;
    
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $email = null;

    #[ORM\Column(type: 'string', enumType: UserState::class)]
    private ?UserState $state = null;


    #[ORM\OneToMany(mappedBy: 'user', targetEntity: ProjectUser::class)]
    private $projectUsers;

    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Tasks::class)]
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

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getState(): ?UserState
    {
        return $this->state;
    }

    public function setState(?UserState $state): static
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
