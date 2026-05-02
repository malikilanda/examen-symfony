<?php
namespace App\Repository;

use App\Entity\Conge;
use App\Entity\Employe;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CongeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Conge::class);
    }

    public function findCongesEnAttente(Employe $employe): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.employe = :employe')
            ->andWhere('c.statut = :statut')
            ->setParameter('employe', $employe)
            ->setParameter('statut', Conge::STATUT_EN_ATTENTE)
            ->getQuery()
            ->getResult();
    }

    public function getTotalCongesAnnuels(Employe $employe, int $annee): int
    {
        $debut = new \DateTime("$annee-01-01");
        $fin   = new \DateTime("$annee-12-31");

        $result = $this->createQueryBuilder('c')
            ->select('SUM(DATE_DIFF(c.dateFin, c.dateDebut)) as total')
            ->andWhere('c.employe = :employe')
            ->andWhere('c.typeConge = :type')
            ->andWhere('c.statut = :statut')
            ->andWhere('c.dateDebut >= :debut')
            ->andWhere('c.dateFin <= :fin')
            ->setParameter('employe', $employe)
            ->setParameter('type', Conge::TYPE_ANNUEL)
            ->setParameter('statut', Conge::STATUT_APPROUVE)
            ->setParameter('debut', $debut)
            ->setParameter('fin', $fin)
            ->getQuery()
            ->getSingleScalarResult();

        return (int)($result ?? 0);
    }
}
