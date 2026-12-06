<?php

namespace App\Repository;

use App\Entity\Evenement;
use App\Entity\Reservation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Reservation>
 */
class ReservationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reservation::class);
    }

    /**
     * Requête personnalisée (createQuery / DQL) :
     * réservations d'un événement avec leur utilisateur, les plus récentes d'abord.
     *
     * @return Reservation[]
     */
    public function findByEvenementAvecUtilisateur(Evenement $evenement): array
    {
        return $this->getEntityManager()
            ->createQuery(
                'SELECT r, u FROM App\Entity\Reservation r
                 JOIN r.utilisateur u
                 WHERE r.evenement = :evenement
                 ORDER BY r.dateReservation DESC'
            )
            ->setParameter('evenement', $evenement)
            ->getResult();
    }
}
