<?php
namespace App\Entity;

use App\Repository\EmployeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EmployeRepository::class)]
#[ORM\Table(name: 'employe')]
#[UniqueEntity(fields: ['email'], message: 'Cet email est déjà utilisé.')]
#[UniqueEntity(fields: ['matricule'], message: 'Ce matricule existe déjà.')]
class Employe
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 20, unique: true)]
    #[Assert\NotBlank]
    private string $matricule;

    #[ORM\Column(type: 'string', length: 100)]
    #[Assert\NotBlank]
    private string $nom;

    #[ORM\Column(type: 'string', length: 100)]
    #[Assert\NotBlank]
    private string $prenom;

    #[ORM\Column(type: 'string', length: 180, unique: true)]
    #[Assert\NotBlank, Assert\Email]
    private string $email;

    #[ORM\Column(type: 'date')]
    #[Assert\NotNull]
    private \DateTimeInterface $dateNaissance;

    #[ORM\Column(type: 'string', length: 10)]
    #[Assert\Choice(choices: ['M', 'F'])]
    private string $genre;

    #[ORM\ManyToOne(targetEntity: Poste::class, inversedBy: 'employes')]
    #[ORM\JoinColumn(nullable: false)]
    private Poste $poste;

    #[ORM\OneToMany(mappedBy: 'employe', targetEntity: Contrat::class, cascade: ['persist', 'remove'])]
    private Collection $contrats;

    #[ORM\OneToMany(mappedBy: 'employe', targetEntity: Evaluation::class, cascade: ['persist', 'remove'])]
    private Collection $evaluations;

    #[ORM\OneToMany(mappedBy: 'employe', targetEntity: Conge::class, cascade: ['persist', 'remove'])]
    private Collection $conges;

    public function __construct() {
        $this->contrats    = new ArrayCollection();
        $this->evaluations = new ArrayCollection();
        $this->conges      = new ArrayCollection();
    }

    public function getAge(): int { return (new \DateTime())->diff($this->dateNaissance)->y; }

    public function getId(): ?int { return $this->id; }
    public function getMatricule(): string { return $this->matricule; }
    public function setMatricule(string $v): self { $this->matricule = $v; return $this; }
    public function getNom(): string { return $this->nom; }
    public function setNom(string $v): self { $this->nom = $v; return $this; }
    public function getPrenom(): string { return $this->prenom; }
    public function setPrenom(string $v): self { $this->prenom = $v; return $this; }
    public function getEmail(): string { return $this->email; }
    public function setEmail(string $v): self { $this->email = $v; return $this; }
    public function getDateNaissance(): \DateTimeInterface { return $this->dateNaissance; }
    public function setDateNaissance(\DateTimeInterface $v): self { $this->dateNaissance = $v; return $this; }
    public function getGenre(): string { return $this->genre; }
    public function setGenre(string $v): self { $this->genre = $v; return $this; }
    public function getPoste(): Poste { return $this->poste; }
    public function setPoste(Poste $v): self { $this->poste = $v; return $this; }
    public function getContrats(): Collection { return $this->contrats; }
    public function getEvaluations(): Collection { return $this->evaluations; }
    public function getConges(): Collection { return $this->conges; }
}
