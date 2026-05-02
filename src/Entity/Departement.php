<?php
namespace App\Entity;

use App\Repository\DepartementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: DepartementRepository::class)]
#[ORM\Table(name: 'departement')]
#[UniqueEntity(fields: ['code'], message: 'Ce code de département existe déjà.')]
class Departement
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 50)]
    #[Assert\NotBlank, Assert\Length(min: 3, max: 50)]
    private string $nom;

    #[ORM\Column(type: 'string', length: 6, unique: true)]
    #[Assert\NotBlank, Assert\Length(min: 3, max: 6)]
    private string $code;

    #[ORM\Column(type: 'float')]
    #[Assert\NotNull, Assert\PositiveOrZero]
    private float $budget;

    #[ORM\OneToMany(mappedBy: 'departement', targetEntity: Poste::class)]
    private Collection $postes;

    public function __construct() { $this->postes = new ArrayCollection(); }

    public function getId(): ?int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function setNom(string $v): self { $this->nom = $v; return $this; }
    public function getCode(): string { return $this->code; }
    public function setCode(string $v): self { $this->code = $v; return $this; }
    public function getBudget(): float { return $this->budget; }
    public function setBudget(float $v): self { $this->budget = $v; return $this; }
    public function getPostes(): Collection { return $this->postes; }
    public function addPoste(Poste $p): self {
        if (!$this->postes->contains($p)) { $this->postes->add($p); $p->setDepartement($this); }
        return $this;
    }
}
