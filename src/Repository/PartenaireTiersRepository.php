<?php

namespace App\Repository;

use App\Entity\PartenaireTiers;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PartenaireTiers>
 *
 * @method PartenaireTiers|null find($id, $lockMode = null, $lockVersion = null)
 * @method PartenaireTiers|null findOneBy(array $criteria, array $orderBy = null)
 * @method PartenaireTiers[]    findAll()
 * @method PartenaireTiers[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PartenaireTiersRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PartenaireTiers::class);
    }

    //    /**
    //     * @return PartenaireTiers[] Returns an array of PartenaireTiers objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?PartenaireTiers
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
