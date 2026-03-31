<?php

namespace App\Entity;

use App\Repository\PartenaireTiersRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PartenaireTiersRepository::class)]
class PartenaireTiers
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $Nom = null;

    #[ORM\Column(length: 255)]
    private ?string $service = null;

    /**
     * @var Collection<int, ComptePaiement>
     */
    #[ORM\OneToMany(targetEntity: ComptePaiement::class, mappedBy: 'partenaire', orphanRemoval: true)]
    private Collection $comptePaiements;

    public function __construct()
    {
        $this->comptePaiements = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->Nom;
    }

    public function setNom(string $Nom): static
    {
        $this->Nom = $Nom;

        return $this;
    }

    public function getService(): ?string
    {
        return $this->service;
    }

    public function setService(string $service): static
    {
        $this->service = $service;

        return $this;
    }

    /**
     * @return Collection<int, ComptePaiement>
     */
    public function getComptePaiements(): Collection
    {
        return $this->comptePaiements;
    }

    public function addComptePaiement(ComptePaiement $comptePaiement): static
    {
        if (!$this->comptePaiements->contains($comptePaiement)) {
            $this->comptePaiements->add($comptePaiement);
            $comptePaiement->setPartenaire($this);
        }

        return $this;
    }

    public function removeComptePaiement(ComptePaiement $comptePaiement): static
    {
        if ($this->comptePaiements->removeElement($comptePaiement)) {
            // set the owning side to null (unless already changed)
            if ($comptePaiement->getPartenaire() === $this) {
                $comptePaiement->setPartenaire(null);
            }
        }

        return $this;
    }
}
