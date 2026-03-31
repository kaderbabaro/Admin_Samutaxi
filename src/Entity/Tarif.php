<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\TarifRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ApiResource]
#[ORM\Entity(repositoryClass: TarifRepository::class)]
#[UniqueEntity(fields: ['TypeTarif'], message: 'Ce Type de tarif existe déjà!')]
class Tarif
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, unique: true)]
    private ?string $TypeTarif = null;

    #[ORM\Column]
    private ?int $Distance = null;

    #[ORM\Column]
    private ?int $PrixPlage = null;


    #[ORM\Column(length: 255, nullable: true,unique: true)]
    private ?string $description = null; 


    public function getId(): ?int
    {
        return $this->id;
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

    public function getDistance(): ?int
    {
        return $this->Distance;
    }

    public function setDistance(int $Distance): static
    {
        $this->Distance = $Distance;

        return $this;
    }

    public function getPrixPlage(): ?int
    {
        return $this->PrixPlage;
    }

    public function setPrixPlage(int $PrixPlage): static
    {
        $this->PrixPlage = $PrixPlage;

        return $this;
    }


    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }
 
}
