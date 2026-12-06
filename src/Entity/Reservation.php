<?php

namespace App\Entity;

use App\Repository\ReservationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\HasLifecycleCallbacks;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Réservation de places par un utilisateur pour un événement.
 */
#[HasLifecycleCallbacks]
#[ORM\Entity(repositoryClass: ReservationRepository::class)]
class Reservation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Utilisateur qui a réservé (attribué automatiquement dans le controller)
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Utilisateur $utilisateur = null;

    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Evenement $evenement = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'champ.obligatoire')]
    #[Assert\Positive(message: 'champ.positif')]
    private ?int $nbPlaces = null;

    // Date de réservation : renseignée automatiquement
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $dateReservation = null;

    // true par défaut, false si la réservation est annulée
    #[ORM\Column]
    private bool $etat = true;

    /**
     * Evénement Doctrine : la date de réservation est renseignée à la création.
     */
    #[ORM\PrePersist]
    public function setDateReservationAuto(): void
    {
        $this->dateReservation = new \DateTime();
    }

    /**
     * Montant de la réservation = nombre de places x prix de l'événement.
     */
    public function getMontant(): float
    {
        return $this->nbPlaces * (float) $this->evenement->getPrix();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(?Utilisateur $utilisateur): static
    {
        $this->utilisateur = $utilisateur;

        return $this;
    }

    public function getEvenement(): ?Evenement
    {
        return $this->evenement;
    }

    public function setEvenement(?Evenement $evenement): static
    {
        $this->evenement = $evenement;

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

    public function getDateReservation(): ?\DateTime
    {
        return $this->dateReservation;
    }

    public function setDateReservation(\DateTime $dateReservation): static
    {
        $this->dateReservation = $dateReservation;

        return $this;
    }

    public function isEtat(): bool
    {
        return $this->etat;
    }

    public function setEtat(bool $etat): static
    {
        $this->etat = $etat;

        return $this;
    }
}
