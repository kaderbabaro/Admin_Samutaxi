<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\PaiementRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ApiResource]
#[ORM\Entity(repositoryClass: PaiementRepository::class)]
class Paiement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $DatePaiement = null;

    #[ORM\Column(length: 100)]
    private ?string $PrixPaiement = null;

    #[ORM\Column(length: 255)]
    private ?string $Distance = null;

    #[ORM\Column(length: 255)]
    private ?string $TypePaiement = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Course $course = null;

    #[ORM\ManyToOne(inversedBy: 'paiements')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ComptePaiement $comptepaiement = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDatePaiement(): ?\DateTimeInterface
    {
        return $this->DatePaiement;
    }

    public function setDatePaiement(\DateTimeInterface $DatePaiement): static
    {
        $this->DatePaiement = $DatePaiement;

        return $this;
    }

    public function getPrixPaiement(): ?string
    {
        return $this->PrixPaiement;
    }

    public function setPrixPaiement(string $PrixPaiement): static
    {
        $this->PrixPaiement = $PrixPaiement;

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

    public function getTypePaiement(): ?string
    {
        return $this->TypePaiement;
    }

    public function setTypePaiement(string $TypePaiement): static
    {
        $this->TypePaiement = $TypePaiement;

        return $this;
    }

    public function getCourse(): ?Course
    {
        return $this->course;
    }

    public function setCourse(Course $course): static
    {
        $this->course = $course;

        return $this;
    }

    public function getComptepaiement(): ?ComptePaiement
    {
        return $this->comptepaiement;
    }

    public function setComptepaiement(?ComptePaiement $comptepaiement): static
    {
        $this->comptepaiement = $comptepaiement;

        return $this;
    }
}
