<?php
namespace App\Entity;

use App\Repository\ContratRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ContratRepository::class)]
#[ORM\Table(name: 'contrat')]
class Contrat
{
    public const TYPE_CDI   = 'CDI';
    public const TYPE_CDD   = 'CDD';
    public const TYPE_STAGE = 'Stage';

    #[ORM\Id, ORM\GeneratedValue, ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 20)]
    #[Assert\Choice(choices: [self::TYPE_CDI, self::TYPE_CDD, self::TYPE_STAGE])]
    private string $typeContrat;

    #[ORM\Column(type: 'datetime')]
    #[Assert\NotNull]
    private \DateTimeInterface $dateDebut;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\Column(type: 'float')]
    #[Assert\Positive]
    private float $salaireBase;

    #[ORM\Column(type: 'boolean')]
    private bool $periodeEssai = false;

    #[ORM\Column(type: 'boolean')]
    private bool $actif = true;

    #[ORM\ManyToOne(targetEntity: Employe::class, inversedBy: 'contrats')]
    #[ORM\JoinColumn(nullable: false)]
    private Employe $employe;

    public function getId(): ?int { return $this->id; }
    public function getTypeContrat(): string { return $this->typeContrat; }
    public function setTypeContrat(string $v): self { $this->typeContrat = $v; return $this; }
    public function getDateDebut(): \DateTimeInterface { return $this->dateDebut; }
    public function setDateDebut(\DateTimeInterface $v): self { $this->dateDebut = $v; return $this; }
    public function getDateFin(): ?\DateTimeInterface { return $this->dateFin; }
    public function setDateFin(?\DateTimeInterface $v): self { $this->dateFin = $v; return $this; }
    public function getSalaireBase(): float { return $this->salaireBase; }
    public function setSalaireBase(float $v): self { $this->salaireBase = $v; return $this; }
    public function isPeriodeEssai(): bool { return $this->periodeEssai; }
    public function setPeriodeEssai(bool $v): self { $this->periodeEssai = $v; return $this; }
    public function isActif(): bool { return $this->actif; }
    public function setActif(bool $v): self { $this->actif = $v; return $this; }
    public function getEmploye(): Employe { return $this->employe; }
    public function setEmploye(Employe $v): self { $this->employe = $v; return $this; }
}
