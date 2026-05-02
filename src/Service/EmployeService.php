<?php
namespace App\Service;

use App\Entity\Contrat;
use App\Entity\Employe;
use App\Model\ServiceResult;
use App\Repository\ContratRepository;
use App\Repository\CongeRepository;
use App\Repository\PosteRepository;
use Doctrine\ORM\EntityManagerInterface;

class EmployeService implements IEmployeService
{
    public function __construct(
        private EntityManagerInterface $em,
        private ContratRepository $contratRepository,
        private CongeRepository $congeRepository,
        private PosteRepository $posteRepository,
    ) {}

    /** RG05 — Age minimum 18 ans */
    public function validerAge(Employe $employe): ServiceResult
    {
        $age = (new \DateTime())->diff($employe->getDateNaissance())->y;
        if ($age < 18) {
            return ServiceResult::failure('RG05 : L\'employe doit avoir au moins 18 ans a la date d\'embauche.');
        }
        return ServiceResult::success();
    }

    public function creerEmploye(Employe $employe): ServiceResult
    {
        $ageResult = $this->validerAge($employe);
        if (!$ageResult->isSuccess()) {
            return $ageResult;
        }
        try {
            $this->em->persist($employe);
            $this->em->flush();
            return ServiceResult::success($employe);
        } catch (\Exception $e) {
            return ServiceResult::failure('Erreur lors de la creation : ' . $e->getMessage());
        }
    }

    /** RG03 — Suppression interdite si CDI actif ou conges en attente */
    public function supprimerEmploye(int $id): ServiceResult
    {
        $employe = $this->em->find(Employe::class, $id);
        if (!$employe) {
            return ServiceResult::failure('Employe introuvable.');
        }

        $contratActif = $this->contratRepository->findContratActif($employe);
        if ($contratActif && $contratActif->getTypeContrat() === Contrat::TYPE_CDI) {
            return ServiceResult::failure('RG03 : Impossible de supprimer un employe avec un contrat CDI actif.');
        }

        $congesEnAttente = $this->congeRepository->findCongesEnAttente($employe);
        if (count($congesEnAttente) > 0) {
            return ServiceResult::failure('RG03 : Impossible de supprimer un employe avec des conges en attente.');
        }

        try {
            $this->em->remove($employe);
            $this->em->flush();
            return ServiceResult::success();
        } catch (\Exception $e) {
            return ServiceResult::failure('Erreur lors de la suppression : ' . $e->getMessage());
        }
    }

    /** RG01 + RG02 + RG07 */
    public function ajouterContrat(Employe $employe, Contrat $contrat): ServiceResult
    {
        // RG01 — Un seul contrat actif
        $contratActif = $this->contratRepository->findContratActif($employe);
        if ($contratActif) {
            return ServiceResult::failure('RG01 : L\'employe a deja un contrat actif.');
        }

        // RG02 — Salaire dans la fourchette du poste
        $poste = $employe->getPoste();
        if ($contrat->getSalaireBase() < $poste->getSalaireMin() ||
            $contrat->getSalaireBase() > $poste->getSalaireMax()) {
            return ServiceResult::failure(sprintf(
                'RG02 : Le salaire doit etre compris entre %.2f et %.2f.',
                $poste->getSalaireMin(),
                $poste->getSalaireMax()
            ));
        }

        // RG07 — Budget du département
        $budgetResult = $this->verifierBudgetDepartement($employe, $contrat->getSalaireBase());
        if (!$budgetResult->isSuccess()) {
            return $budgetResult;
        }

        try {
            $contrat->setEmploye($employe);
            $this->em->persist($contrat);
            $this->em->flush();
            return ServiceResult::success($contrat);
        } catch (\Exception $e) {
            return ServiceResult::failure('Erreur : ' . $e->getMessage());
        }
    }

    /** RG07 — Vérifier le budget du département */
    private function verifierBudgetDepartement(Employe $employe, float $nouveauSalaire): ServiceResult
    {
        $departement  = $employe->getPoste()->getDepartement();
        $totalSalaires = $this->contratRepository->getTotalSalairesByDepartement($departement);

        if (($totalSalaires + $nouveauSalaire) > $departement->getBudget()) {
            return ServiceResult::failure('RG07 : Le budget du departement serait depasse.');
        }
        return ServiceResult::success();
    }

    /** 2.3 — TransfertEmploye avec transaction Doctrine */
    public function transfererEmploye(Employe $employe, int $nouveauPosteId): ServiceResult
    {
        $this->em->beginTransaction();
        try {
            $nouveauPoste = $this->posteRepository->find($nouveauPosteId);
            if (!$nouveauPoste) {
                $this->em->rollback();
                return ServiceResult::failure('Poste introuvable.');
            }

            // Cloturer l'ancien contrat
            $ancienContrat = $this->contratRepository->findContratActif($employe);
            if ($ancienContrat) {
                $ancienContrat->setActif(false);
                $ancienContrat->setDateFin(new \DateTime());
                $this->em->persist($ancienContrat);
            }

            // RG07 — Vérifier budget nouveau département
            $employe->setPoste($nouveauPoste);
            $budgetResult = $this->verifierBudgetDepartement($employe, $nouveauPoste->getSalaireMin());
            if (!$budgetResult->isSuccess()) {
                $this->em->rollback();
                return $budgetResult;
            }

            // Créer nouveau contrat
            $nouveauContrat = new Contrat();
            $nouveauContrat->setTypeContrat(Contrat::TYPE_CDI)
                           ->setDateDebut(new \DateTime())
                           ->setSalaireBase($nouveauPoste->getSalaireMin())
                           ->setActif(true)
                           ->setEmploye($employe);

            $this->em->persist($employe);
            $this->em->persist($nouveauContrat);
            $this->em->flush();
            $this->em->commit();

            return ServiceResult::success($employe);
        } catch (\Exception $e) {
            $this->em->rollback();
            return ServiceResult::failure('Erreur lors du transfert : ' . $e->getMessage());
        }
    }
}
