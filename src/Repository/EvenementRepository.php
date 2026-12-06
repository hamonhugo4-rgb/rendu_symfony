<?php

namespace App\Repository;

use App\Entity\Categorie;
use App\Entity\Evenement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Evenement>
 */
class EvenementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Evenement::class);
    }

    /**
     * Evénements à venir (date non passée), du plus proche au plus lointain,
     * éventuellement filtrés par catégorie (QueryBuilder).
     *
     * @return Evenement[]
     */
    public function findAVenir(?Categorie $categorie = null): array
    {
        $qb = $this->createQueryBuilder('e')
            ->andWhere('e.dateEvenement >= :maintenant')
            ->setParameter('maintenant', new \DateTime())
            ->orderBy('e.dateEvenement', 'ASC');

        // Filtre facultatif par catégorie
        if ($categorie != null) {
            $qb->andWhere('e.categorie = :categorie')
                ->setParameter('categorie', $categorie);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Requête personnalisée (createQuery / DQL) :
     * événements complets, c'est-à-dire dont la somme des places
     * des réservations non annulées atteint le nombre de places.
     *
     * @return Evenement[]
     */
    public function findComplets(): array
    {
        return $this->getEntityManager()
            ->createQuery(
                'SELECT e FROM App\Entity\Evenement e
                 JOIN e.reservations r
                 WHERE r.etat = true
                 GROUP BY e.id
                 HAVING SUM(r.nbPlaces) >= e.nbPlaces
                 ORDER BY e.dateEvenement ASC'
            )
            ->getResult();
    }
}
