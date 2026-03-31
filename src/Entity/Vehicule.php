<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\VehiculeRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ApiResource]

#[UniqueEntity(fields: ['Matricule'], message: 'Ce matricule exite déja!')]
#[UniqueEntity(fields: ['NumeroChassis'], message: 'Ce numéro de chassis exite déja!')]
#[UniqueEntity(fields: ['NumeroPortiere'], message: 'Ce numéro de portiére exite déja!')]
#[ORM\Entity(repositoryClass: VehiculeRepository::class)]

class Vehicule
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, unique:true)]
    private ?string $Matricule = null;

    #[ORM\Column(length: 255)]
    private ?string $ModeleMarque = null;

    #[ORM\Column]
    private ?int $Capacité = null;

    #[ORM\Column(length: 50)]
    private ?string $Couleur = null;

    #[ORM\Column(length: 255)]
    private ?string $NumeroChassis = null;

    #[ORM\Column(length: 50)]
    private ?string $Etat = null;


    #[ORM\Column(length: 255, unique: true)]
    private ?string $NumeroPortiere = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Chauffeur $chauffeur = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?User $user = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMatricule(): ?string
    {
        return $this->Matricule;
    }

    public function setMatricule(string $Matricule): static
    {
        $this->Matricule = $Matricule;

        return $this;
    }

    public function getModeleMarque(): ?string
    {
        return $this->ModeleMarque;
    }

    public function setModeleMarque(string $ModeleMarque): static
    {
        $this->ModeleMarque = $ModeleMarque;

        return $this;
    }

    public function getCapacité(): ?int
    {
        return $this->Capacité;
    }

    public function setCapacité(int $Capacité): static
    {
        $this->Capacité = $Capacité;

        return $this;
    }

    public function getCouleur(): ?string
    {
        return $this->Couleur;
    }

    public function setCouleur(string $Couleur): static
    {
        $this->Couleur = $Couleur;

        return $this;
    }

    public function getNumeroChassis(): ?string
    {
        return $this->NumeroChassis;
    }

    public function setNumeroChassis(string $NumeroChassis): static
    {
        $this->NumeroChassis = $NumeroChassis;

        return $this;
    }

    public function getEtat(): ?string
    {
        return $this->Etat;
    }

    public function setEtat(string $Etat): static
    {
        $this->Etat = $Etat;

        return $this;
    }

    public function getNumeroPortiere(): ?string
    {
        return $this->NumeroPortiere;
    }

    public function setNumeroPortiere(string $NumeroPortiere): static
    {
        $this->NumeroPortiere = $NumeroPortiere;

        return $this;
    }

    public function getChauffeur(): ?Chauffeur
    {
        return $this->chauffeur;
    }

    public function setChauffeur(Chauffeur $chauffeur): static
    {
        $this->chauffeur = $chauffeur;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $vehicule): static
    {
        $this->user = $vehicule;

        return $this;
    }

}
