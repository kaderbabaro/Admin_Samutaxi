<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\CourseRepository;
use Doctrine\ORM\Mapping as ORM;


#[ApiResource]
#[ORM\Entity(repositoryClass: CourseRepository::class)]
class Course
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $Durée = null;

    #[ORM\Column(length: 255)]
    private ?string $PrixCourse = null;

    #[ORM\Column(length: 255)]
    private ?string $Distance = null;

    #[ORM\Column(length: 255)]
    private ?string $LieuPriseCourse = null;

    #[ORM\Column(length: 255)]
    private ?string $DestinationCourse = null;

    #[ORM\Column(length: 255)]
    private ?string $Statut = null;

    #[ORM\ManyToOne(inversedBy: 'course')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Chauffeur $chauffeur = null;

    /*#[ORM\ManyToOne(inversedBy: 'courses')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Client $client = null;*/

    #[ORM\Column(length: 50)]
    private ?string $TypeTarif = null;

    #[ORM\Column(length: 50)]
    private ?string $MethodePayement = null;

    #[ORM\Column(length: 50)]
    private ?string $Client = null;

    #[ORM\Column(length: 255)]
    private ?string $HeuredeCommande = null;

    public function getId(): ?int
    {
        return $this->id;
    }

   public function getDurée(): ?string
    {
        return $this->Durée;
    }

    public function setDurée(?string $Durée): static
    {
        $this->Durée = $Durée;

        return $this;
    }

    public function getPrixCourse(): ?string
    {
        return $this->PrixCourse;
    }

    public function setPrixCourse(string $PrixCourse): static
    {
        $this->PrixCourse = $PrixCourse;

        return $this;
    }

    public function getDistance(): ?string
    {
        return $this->Distance;
    }

    public function setDistance(string $Distance): static
    {
        $this->Distance = $Distance;

        return $this;
    }

    public function getLieuPriseCourse(): ?string
    {
        return $this->LieuPriseCourse;
    }

    public function setLieuPriseCourse(string $LieuPriseCourse): static
    {
        $this->LieuPriseCourse = $LieuPriseCourse;

        return $this;
    }

    public function getDestinationCourse(): ?string
    {
        return $this->DestinationCourse;
    }

    public function setDestinationCourse(string $DestinationCourse): static
    {
        $this->DestinationCourse = $DestinationCourse;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->Statut;
    }

    public function setStatut(string $Statut): static
    {
        $this->Statut = $Statut;

        return $this;
    }

    public function getChauffeur(): ?Chauffeur
    {
        return $this->chauffeur;
    }

    public function setChauffeur(?Chauffeur $chauffeur): static
    {
        $this->chauffeur = $chauffeur;

        return $this;
    }

    public function getClientt(): ?string
    {
        return $this->Client;
    }

    public function setClient(String $Client): static
    {
        $this->Client = $Client;

        return $this;
    }

    public function getTypeTarif(): ?string
    {
        return $this->TypeTarif;
    }

    public function setTypeTarif(string $TypeTarif): static
    {
        $this->TypeTarif = $TypeTarif;

        return $this;
    }

    public function getMethodePayement(): ?string
    {
        return $this->MethodePayement;
    }

    public function setMethodePayement(string $MethodePayement): static
    {
        $this->MethodePayement = $MethodePayement;

        return $this;
    }

    public function getHeuredeCommande(): ?string
    {
        return $this->HeuredeCommande;
    }

    public function setHeuredeCommande(string $HeuredeCommande): static
    {
        $this->HeuredeCommande = $HeuredeCommande;

        return $this;
    }
}
