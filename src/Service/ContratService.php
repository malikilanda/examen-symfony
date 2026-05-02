<?php
namespace App\Service;

use App\Entity\Contrat;
use App\Entity\Employe;
use App\Model\ServiceResult;
use App\Repository\ContratRepository;
use App\Repository\CongeRepository;
use Doctrine\ORM\EntityManagerInterface;

class ContratService implements IContratService
{
    public function __construct(
        private EntityManagerInterface $em,
        private ContratRepository $contratRepository,
        private CongeRepository $congeRepository,
    ) {}

    public function validerContrat(Employe $employe, Contrat $contrat): ServiceResult
    {
        // RG01
        $actif = $this->contratRepository->findContratActif($employe);
        if ($actif) {
            return ServiceResult::failure('RG01 : Un contrat actif existe deja pour cet employe.');
        }

        // RG04 — Conges annuels <= 30 jours
        $totalConges = $this->congeRepository->getTotalCongesAnnuels($employe, (int)date('Y'));
        if ($totalConges > 30) {
            return ServiceResult::failure('RG04 : Le total des conges annuels depasse 30 jours.');
        }

        return ServiceResult::success();
    }

    public function cloturerContrat(Contrat $contrat): ServiceResult
    {
        try {
            $contrat->setActif(false);
            $contrat->setDateFin(new \DateTime());
            $this->em->persist($contrat);
            $this->em->flush();
            return ServiceResult::success($contrat);
        } catch (\Exception $e) {
            return ServiceResult::failure('Erreur lors de la cloture : ' . $e->getMessage());
        }
    }

    public function getContratActif(Employe $employe): ?Contrat
    {
        return $this->contratRepository->findContratActif($employe);
    }
}
