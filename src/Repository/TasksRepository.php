<?php

namespace App\Repository;

use App\Entity\Tasks;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Tasks>
 */
class TasksRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Tasks::class);
    }

    public function findTaskByUserId(int $userId): array
    {
        return $this->createQueryBuilder('t')
        ->select(' NEW App\DTO\TasksDTO(
            t.id,
            p.name,
            t.title,
            t.description,
            t.value,
            t.state,
            u.id as userId
            )')
        ->join('t.project', 'p')
        ->join('t.user', 'u')
        ->where('u.id = :userId')
        ->setParameter('userId', $userId)
        ->getQuery()
        ->getResult();
    }
}
