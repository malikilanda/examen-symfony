<?php
namespace App\DataFixtures;

use App\Entity\Contrat;
use App\Entity\Departement;
use App\Entity\Employe;
use App\Entity\Poste;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // 3 Departements
        $depts = [];
        foreach ([
            ['Informatique',        'INFO', 500000.0],
            ['Ressources Humaines', 'RH',   300000.0],
            ['Finance',             'FIN',  800000.0],
        ] as [$nom, $code, $budget]) {
            $d = (new Departement())->setNom($nom)->setCode($code)->setBudget($budget);
            $manager->persist($d);
            $depts[] = $d;
        }

        // 5 Postes
        $postes = [];
        foreach ([
            ['Developpeur Senior',   3, 600000,  1200000, 0],
            ['Chef de Projet',       4, 900000,  1500000, 0],
            ['RH Manager',           3, 500000,  1000000, 1],
            ['Comptable',            2, 400000,   800000, 2],
            ['Directeur Financier',  5, 1200000, 2000000, 2],
        ] as [$intitule, $niveau, $min, $max, $di]) {
            $p = (new Poste())
                ->setIntitule($intitule)
                ->setNiveauHierarchique($niveau)
                ->setSalaireMin($min)
                ->setSalaireMax($max)
                ->setDepartement($depts[$di]);
            $manager->persist($p);
            $postes[] = $p;
        }

        // 10 Employes
        foreach ([
            ['EMP001', 'Diallo',  'Mamadou',  'mamadou.diallo@sentech.sn',  '1990-05-15', 'M', 0],
            ['EMP002', 'Ndiaye',  'Fatou',    'fatou.ndiaye@sentech.sn',    '1988-03-20', 'F', 1],
            ['EMP003', 'Fall',    'Ibrahima', 'ibrahima.fall@sentech.sn',   '1992-07-10', 'M', 0],
            ['EMP004', 'Sow',     'Aissatou', 'aissatou.sow@sentech.sn',    '1995-11-25', 'F', 2],
            ['EMP005', 'Traore',  'Oumar',    'oumar.traore@sentech.sn',    '1987-01-08', 'M', 3],
            ['EMP006', 'Ba',      'Mariama',  'mariama.ba@sentech.sn',      '1993-09-12', 'F', 1],
            ['EMP007', 'Sarr',    'Moussa',   'moussa.sarr@sentech.sn',     '1991-04-30', 'M', 0],
            ['EMP008', 'Gueye',   'Rokhaya',  'rokhaya.gueye@sentech.sn',   '1996-06-18', 'F', 4],
            ['EMP009', 'Mbaye',   'Cheikh',   'cheikh.mbaye@sentech.sn',    '1989-12-05', 'M', 3],
            ['EMP010', 'Kane',    'Ndeye',    'ndeye.kane@sentech.sn',      '1994-08-22', 'F', 2],
        ] as [$matricule, $nom, $prenom, $email, $dob, $genre, $pi]) {
            $e = (new Employe())
                ->setMatricule($matricule)
                ->setNom($nom)
                ->setPrenom($prenom)
                ->setEmail($email)
                ->setDateNaissance(new \DateTime($dob))
                ->setGenre($genre)
                ->setPoste($postes[$pi]);

            $c = (new Contrat())
                ->setTypeContrat(Contrat::TYPE_CDI)
                ->setDateDebut(new \DateTime('-2 years'))
                ->setSalaireBase($postes[$pi]->getSalaireMin() + 50000)
                ->setPeriodeEssai(false)
                ->setActif(true)
                ->setEmploye($e);

            $manager->persist($e);
            $manager->persist($c);
        }

        $manager->flush();
    }
}
