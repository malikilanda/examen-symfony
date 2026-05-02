<?php
namespace App\Service;

use App\Entity\Contrat;
use App\Entity\Employe;
use App\Model\ServiceResult;

interface IContratService
{
    public function validerContrat(Employe $employe, Contrat $contrat): ServiceResult;
    public function cloturerContrat(Contrat $contrat): ServiceResult;
    public function getContratActif(Employe $employe): ?Contrat;
}
