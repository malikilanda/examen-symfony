<?php
namespace App\Entity;

use App\Repository\PosteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PosteRepository::class)]
#[ORM\Table(name: 'poste')]
class Poste
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 100)]
    #[Assert\NotBlank]
    private string $intitule;

    #[ORM\Column(type: 'integer')]
    #[Assert\Range(min: 1, max: 5)]
    private int $niveauHierarchique;

    #[ORM\Column(type: 'float')]
    #[Assert\Positive]
    private float $salaireMin;

    #[ORM\Column(type: 'float')]
    #[Assert\Positive]
    private float $salaireMax;

    #[ORM\ManyToOne(targetEntity: Departement::class, inversedBy: 'postes')]
    #[ORM\JoinColumn(nullable: false)]
    private Departement $departement;

    #[ORM\OneToMany(mappedBy: 'poste', targetEntity: Employe::class)]
    private Collection $employes;

    public function __construct() { $this->employes = new ArrayCollection(); }

    public function getId(): ?int { return $this->id; }
    public function getIntitule(): string { return $this->intitule; }
    public function setIntitule(string $v): self { $this->intitule = $v; return $this; }
    public function getNiveauHierarchique(): int { return $this->niveauHierarchique; }
    public function setNiveauHierarchique(int $v): self { $this->niveauHierarchique = $v; return $this; }
    public function getSalaireMin(): float { return $this->salaireMin; }
    public function setSalaireMin(float $v): self { $this->salaireMin = $v; return $this; }
    public function getSalaireMax(): float { return $this->salaireMax; }
    public function setSalaireMax(float $v): self { $this->salaireMax = $v; return $this; }
    public function getDepartement(): Departement { return $this->departement; }
    public function setDepartement(Departement $v): self { $this->departement = $v; return $this; }
    public function getEmployes(): Collection { return $this->employes; }
}
