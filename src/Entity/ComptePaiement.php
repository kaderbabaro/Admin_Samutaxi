<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\ComptePaiementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
#[ApiResource]
#[ORM\Entity(repositoryClass: ComptePaiementRepository::class)]
class ComptePaiement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $Solde = null;

    #[ORM\Column(length: 30)]
    private ?string $Type = null;

    #[ORM\Column(length: 15)]
    private ?string $Statut = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $NumeroCompte = null;

    #[ORM\ManyToOne(inversedBy: 'comptePaiements')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    /**
     * @var Collection<int, Paiement>
     */
    #[ORM\OneToMany(targetEntity: Paiement::class, mappedBy: 'comptepaiement')]
    private Collection $paiements;

    #[ORM\ManyToOne(inversedBy: 'comptePaiements')]
    #[ORM\JoinColumn(nullable: false)]
    private ?PartenaireTiers $partenaire = null;

    public function __construct()
    {
        $this->paiements = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSolde(): ?string
    {
        return $this->Solde;
    }

    public function setSolde(string $Solde): static
    {
        $this->Solde = $Solde;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->Type;
    }

    public function setType(string $Type): static
    {
        $this->Type = $Type;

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

    public function getNumeroCompte(): ?string
    {
        return $this->NumeroCompte;
    }

    public function setNumeroCompte(string $NumeroCompte): static
    {
        $this->NumeroCompte = $NumeroCompte;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    /**
     * @return Collection<int, Paiement>
     */
    public function getPaiements(): Collection
    {
        return $this->paiements;
    }

    public function addPaiement(Paiement $paiement): static
    {
        if (!$this->paiements->contains($paiement)) {
            $this->paiements->add($paiement);
            $paiement->setComptepaiement($this);
        }

        return $this;
    }

    public function removePaiement(Paiement $paiement): static
    {
        if ($this->paiements->removeElement($paiement)) {
            // set the owning side to null (unless already changed)
            if ($paiement->getComptepaiement() === $this) {
                $paiement->setComptepaiement(null);
            }
        }

        return $this;
    }

    public function getPartenaire(): ?PartenaireTiers
    {
        return $this->partenaire;
    }

    public function setPartenaire(?PartenaireTiers $partenaire): static
    {
        $this->partenaire = $partenaire;

        return $this;
    }
}
