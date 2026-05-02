<?php
namespace App\Entity;

use App\Repository\CongeRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CongeRepository::class)]
#[ORM\Table(name: 'conge')]
class Conge
{
    public const TYPE_ANNUEL       = 'Annuel';
    public const TYPE_MALADIE      = 'Maladie';
    public const TYPE_MATERNITE    = 'Maternite';
    public const STATUT_EN_ATTENTE = 'en_attente';
    public const STATUT_APPROUVE   = 'approuve';
    public const STATUT_REFUSE     = 'refuse';

    #[ORM\Id, ORM\GeneratedValue, ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 30)]
    #[Assert\Choice(choices: [self::TYPE_ANNUEL, self::TYPE_MALADIE, self::TYPE_MATERNITE])]
    private string $typeConge;

    #[ORM\Column(type: 'datetime')]
    #[Assert\NotNull]
    private \DateTimeInterface $dateDebut;

    #[ORM\Column(type: 'datetime')]
    #[Assert\NotNull]
    private \DateTimeInterface $dateFin;

    #[ORM\Column(type: 'string', length: 20)]
    #[Assert\Choice(choices: [self::STATUT_EN_ATTENTE, self::STATUT_APPROUVE, self::STATUT_REFUSE])]
    private string $statut = self::STATUT_EN_ATTENTE;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $motif = null;

    #[ORM\ManyToOne(targetEntity: Employe::class, inversedBy: 'conges')]
    #[ORM\JoinColumn(nullable: false)]
    private Employe $employe;

    public function getDureeJours(): int { return $this->dateDebut->diff($this->dateFin)->days; }

    public function getId(): ?int { return $this->id; }
    public function getTypeConge(): string { return $this->typeConge; }
    public function setTypeConge(string $v): self { $this->typeConge = $v; return $this; }
    public function getDateDebut(): \DateTimeInterface { return $this->dateDebut; }
    public function setDateDebut(\DateTimeInterface $v): self { $this->dateDebut = $v; return $this; }
    public function getDateFin(): \DateTimeInterface { return $this->dateFin; }
    public function setDateFin(\DateTimeInterface $v): self { $this->dateFin = $v; return $this; }
    public function getStatut(): string { return $this->statut; }
    public function setStatut(string $v): self { $this->statut = $v; return $this; }
    public function getMotif(): ?string { return $this->motif; }
    public function setMotif(?string $v): self { $this->motif = $v; return $this; }
    public function getEmploye(): Employe { return $this->employe; }
    public function setEmploye(Employe $v): self { $this->employe = $v; return $this; }
}
