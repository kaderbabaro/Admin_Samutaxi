<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\UserRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints\Date;


#[ApiResource]
#[ORM\Entity(repositoryClass: UserRepository::class)]
#[UniqueEntity(fields: ['Identifiant'], message: 'Ce nom d\'utilisateur exite déja!')]
#[UniqueEntity(fields: ['Telephone'], message: 'Ce numéro de téléphone exite déja!')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $Statut = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $DateCreation = null;

    #[ORM\Column(length: 60, unique:true, nullable:true)]
    private ?string $Mail = null;

    /**
     * @var string The hashed MotdePasse
     */
    #[ORM\Column(length: 255)]
    private ?string $MotdePasse = null;

    #[ORM\Column(length: 50)]
    private ?string $Nom = null;

    #[ORM\Column(length: 50)]
    private ?string $Prenom = null;

    #[ORM\Column(length: 15,nullable:true)]
    private ?string $Genre = null;

    #[ORM\Column(length: 255, unique:true)]
    private ?string $Identifiant = null;

    #[ORM\Column(length: 33, unique: true)]
    private ?string $Telephone = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photoprofil = null;

    #[ORM\Column(length: 10)]
    private ?string $typedecompte = null;
    
    /**
     * @var Collection<int, self>
     */
    //#[ORM\OneToMany(targetEntity: self::class, mappedBy: 'administrateur')]
    //private Collection $users;

    /**
     * @var Collection<int, Tarif>
     */
    #[ORM\OneToMany(targetEntity: Tarif::class, mappedBy: 'user')]
    private Collection $tarif;

    /**
     * @var Collection<int, ComptePaiement>
     */
    #[ORM\OneToMany(targetEntity: ComptePaiement::class, mappedBy: 'user')]
    private Collection $comptePaiements;

    /**
     * @var Collection<int, Notification>
     */
    #[ORM\OneToMany(targetEntity: Notification::class, mappedBy: 'user')]
    private Collection $notifications;

    #[ORM\Column(type: Types::DATE_MUTABLE,nullable:true)]
    private ?\DateTimeInterface $DatedeNaissance = null;

    #[ORM\Column(nullable: true)]
    private ?float $Longitude = null;

    #[ORM\Column(nullable: true)]
    private ?float $Latitude = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?Vehicule $vehicule = null;


    public function __construct()
    {
       // $this->users = new ArrayCollection();
        $this->tarif = new ArrayCollection();
        $this->comptePaiements = new ArrayCollection();
        $this->notifications = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getDateCreation(): ?\DateTimeInterface
    {
        return $this->DateCreation;
    }

    public function setDateCreation(\DateTimeInterface $DateCreation): static
    {
        $this->DateCreation = $DateCreation;

        return $this;
    }

    public function getMail(): ?string
    {
        return $this->Mail;
    }

    public function setMail(?string $Mail): static
    {
        $this->Mail = $Mail;

        return $this;
    }

    public function getMotdePasse(): ?string
    {
        return $this->MotdePasse;
    }

    public function setMotdePasse(string $MotdePasse): static
    {
        $this->MotdePasse = $MotdePasse;

        return $this;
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

    public function getPrenom(): ?string
    {
        return $this->Prenom;
    }

    public function setPrenom(string $Prenom): static
    {
        $this->Prenom = $Prenom;

        return $this;
    }


    public function getGenre(): ?string
    {
        return $this->Genre;
    }

    public function setGenre(?string $Genre): static
    {
        $this->Genre = $Genre;

        return $this;
    }

    public function getIdentifiant(): ?string
    {
        return $this->Identifiant;
    }

    public function setIdentifiant(string $Identifiant): static
    {
        $this->Identifiant = $Identifiant;

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->Telephone;
    }

    public function setTelephone(string $Telephone): static
    {
        $this->Telephone = $Telephone;

        return $this;
    }


    /**
     * @return Collection<int, self>
     */
/*    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUser(self $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
        }

        return $this;
    }
        */

  /*  public function removeUser(self $user): static
    {
        if ($this->users->removeElement($user)) {
            // set the owning side to null (unless already changed)
            if ($user->getAdministrateur() === $this) {
                $user->setAdministrateur(null);
            }
        }

        return $this;
    }
*/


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
            $comptePaiement->setUser($this);
        }

        return $this;
    }

    public function removeComptePaiement(ComptePaiement $comptePaiement): static
    {
        if ($this->comptePaiements->removeElement($comptePaiement)) {
            // set the owning side to null (unless already changed)
            if ($comptePaiement->getUser() === $this) {
                $comptePaiement->setUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Notification>
     */
    public function getNotifications(): Collection
    {
        return $this->notifications;
    }

    public function addNotification(Notification $notification): static
    {
        if (!$this->notifications->contains($notification)) {
            $this->notifications->add($notification);
            $notification->setUser($this);
        }

        return $this;
    }

    public function removeNotification(Notification $notification): static
    {
        if ($this->notifications->removeElement($notification)) {
            // set the owning side to null (unless already changed)
            if ($notification->getUser() === $this) {
                $notification->setUser(null);
            }
        }

        return $this;
    }


    public function getPhotoprofil(): ?string
    {
        return $this->photoprofil;
    }

    public function setPhotoprofil(?string $photoprofil): static
    {
        $this->photoprofil = $photoprofil;

        return $this;
    }

    public function getTypedecompte(): ?string
    {
        return $this->typedecompte;
    }

    public function setTypedecompte(string $typedecompte): static
    {
        $this->typedecompte = $typedecompte;

        return $this;
    }

    public function getDatedeNaissance(): ?\DateTimeInterface
    {
        return $this->DatedeNaissance;
    }

    public function setDatedeNaissance(\DateTimeInterface $DatedeNaissance): static
    {
        $this->DatedeNaissance = $DatedeNaissance;

        return $this;
    }

    public function getRoles(): array
    {
        return ['ROLE_USER'];
    }

    public function getPassword(): ?string
    {
        return $this->MotdePasse;
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->Identifiant;
    }

    public function eraseCredentials()
    {
        // Réinitialiser les informations sensibles
        $this->MotdePasse = null; // Réinitialisation du mot de passe en clair
        // D'autres données sensibles peuvent être réinitialisées ici si nécessaire
    }

    public function getLongitude(): ?float
    {
        return $this->Longitude;
    }

    public function setLongitude(?float $Longitude): static
    {
        $this->Longitude = $Longitude;

        return $this;
    }

    public function getLatitude(): ?float
    {
        return $this->Latitude;
    }

    public function setLatitude(?float $Latitude): static
    {
        $this->Latitude = $Latitude;

        return $this;
    }

    public function getVehicule(): ?Vehicule
    {
        return $this->vehicule;
    }

    public function setVehicule(?Vehicule $vehicule): static
    {
        $this->vehicule = $vehicule;

        return $this;
    }

}
