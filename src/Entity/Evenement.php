<?php

namespace App\Entity;

use App\Repository\EvenementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\HasLifecycleCallbacks;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Un événement (concert, spectacle...) pour lequel on peut réserver des places.
 */
#[HasLifecycleCallbacks]
#[ORM\Entity(repositoryClass: EvenementRepository::class)]
class Evenement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'champ.obligatoire')]
    #[Assert\Length(max: 255, maxMessage: 'champ.trop_long')]
    private ?string $titre = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'champ.obligatoire')]
    private ?string $description = null;

    // Date et heure de l'événement
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    #[Assert\NotNull(message: 'champ.obligatoire')]
    private ?\DateTime $dateEvenement = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'champ.obligatoire')]
    #[Assert\Length(max: 255, maxMessage: 'champ.trop_long')]
    private ?string $lieu = null;

    // Nombre total de places de l'événement
    #[ORM\Column]
    #[Assert\NotNull(message: 'champ.obligatoire')]
    #[Assert\Positive(message: 'champ.positif')]
    private ?int $nbPlaces = null;

    // Prix d'une place (decimal => stocké sous forme de chaîne en PHP)
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    #[Assert\NotNull(message: 'champ.obligatoire')]
    #[Assert\PositiveOrZero(message: 'champ.positif_ou_zero')]
    private ?string $prix = null;

    // Nom du fichier de l'affiche (le fichier est stocké dans public/uploads)
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $affiche = null;

    #[ORM\ManyToOne(inversedBy: 'evenements')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'champ.obligatoire')]
    private ?Categorie $categorie = null;

    // Date de création : renseignée automatiquement (voir setDateCreationAuto), absente des formulaires
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $dateCreation = null;

    /**
     * Réservations de l'événement.
     * orphanRemoval : les réservations sont supprimées avec l'événement.
     * @var Collection<int, Reservation>
     */
    #[ORM\OneToMany(targetEntity: Reservation::class, mappedBy: 'evenement', orphanRemoval: true)]
    private Collection $reservations;

    public function __construct()
    {
        $this->reservations = new ArrayCollection();
    }

    /**
     * Evénement Doctrine : avant la première sauvegarde, on renseigne la date de création.
     */
    #[ORM\PrePersist]
    public function setDateCreationAuto(): void
    {
        $this->dateCreation = new \DateTime();
    }

    /**
     * Evénement Doctrine : après la suppression de l'événement,
     * on supprime son affiche du serveur.
     */
    #[ORM\PostRemove]
    public function deleteAffiche(): void
    {
        if ($this->affiche != null && file_exists(__DIR__.'/../../public/uploads/'.$this->affiche)) {
            unlink(__DIR__.'/../../public/uploads/'.$this->affiche);
        }
    }

    /**
     * Nombre de places restantes :
     * places de l'événement - places des réservations non annulées.
     */
    public function getPlacesRestantes(): int
    {
        $placesReservees = 0;
        foreach ($this->reservations as $reservation) {
            if ($reservation->isEtat()) {
                $placesReservees += $reservation->getNbPlaces();
            }
        }

        return max(0, $this->nbPlaces - $placesReservees);
    }

    /**
     * Indique si la date de l'événement est passée.
     */
    public function isPasse(): bool
    {
        return $this->dateEvenement < new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(?string $titre): static
    {
        $this->titre = $titre;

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

    public function getDateEvenement(): ?\DateTime
    {
        return $this->dateEvenement;
    }

    public function setDateEvenement(?\DateTime $dateEvenement): static
    {
        $this->dateEvenement = $dateEvenement;

        return $this;
    }

    public function getLieu(): ?string
    {
        return $this->lieu;
    }

    public function setLieu(?string $lieu): static
    {
        $this->lieu = $lieu;

        return $this;
    }

    public function getNbPlaces(): ?int
    {
        return $this->nbPlaces;
    }

    public function setNbPlaces(?int $nbPlaces): static
    {
        $this->nbPlaces = $nbPlaces;

        return $this;
    }

    public function getPrix(): ?string
    {
        return $this->prix;
    }

    public function setPrix(?string $prix): static
    {
        $this->prix = $prix;

        return $this;
    }

    public function getAffiche(): ?string
    {
        return $this->affiche;
    }

    public function setAffiche(?string $affiche): static
    {
        $this->affiche = $affiche;

        return $this;
    }

    public function getCategorie(): ?Categorie
    {
        return $this->categorie;
    }

    public function setCategorie(?Categorie $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    public function getDateCreation(): ?\DateTime
    {
        return $this->dateCreation;
    }

    public function setDateCreation(\DateTime $dateCreation): static
    {
        $this->dateCreation = $dateCreation;

        return $this;
    }

    /**
     * @return Collection<int, Reservation>
     */
    public function getReservations(): Collection
    {
        return $this->reservations;
    }

    public function addReservation(Reservation $reservation): static
    {
        if (!$this->reservations->contains($reservation)) {
            $this->reservations->add($reservation);
            $reservation->setEvenement($this);
        }

        return $this;
    }

    public function removeReservation(Reservation $reservation): static
    {
        if ($this->reservations->removeElement($reservation)) {
            // set the owning side to null (unless already changed)
            if ($reservation->getEvenement() === $this) {
                $reservation->setEvenement(null);
            }
        }

        return $this;
    }
}
