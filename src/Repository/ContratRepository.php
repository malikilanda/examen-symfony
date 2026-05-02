<?php
namespace App\Repository;

use App\Entity\Contrat;
use App\Entity\Departement;
use App\Entity\Employe;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ContratRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Contrat::class);
    }

    public function findContratActif(Employe $employe): ?Contrat
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.employe = :employe')
            ->andWhere('c.actif = true')
            ->setParameter('employe', $employe)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function getTotalSalairesByDepartement(Departement $departement): float
    {
        $result = $this->createQueryBuilder('c')
            ->select('SUM(c.salaireBase) as total')
            ->join('c.employe', 'e')
            ->join('e.poste', 'p')
            ->andWhere('p.departement = :dept')
            ->andWhere('c.actif = true')
            ->setParameter('dept', $departement)
            ->getQuery()
            ->getSingleScalarResult();

        return (float)($result ?? 0);
    }
}
