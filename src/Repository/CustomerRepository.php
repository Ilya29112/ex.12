<?php

namespace App\Repository;

use App\Entity\Customer;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CustomerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Customer::class);
    }

    public function findAllWithOrderCount()
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = '
            SELECT 
                c.id,
                c.name,
                c.email,
                COUNT(o.id) as order_count
            FROM customer c
            LEFT JOIN `order` o ON c.id = o.customer_id
            GROUP BY c.id
            ORDER BY order_count DESC
        ';

        return $conn->executeQuery($sql)->fetchAllAssociative();
    }

    public function findTopCustomersByTotalSpent($limit = 3)
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = '
            SELECT 
                c.id,
                c.name,
                c.email,
                COUNT(o.id) as order_count,
                SUM(oi.quantity * oi.price_at_purchase) as total_spent
            FROM customer c
            LEFT JOIN `order` o ON c.id = o.customer_id
            LEFT JOIN order_item oi ON o.id = oi.order_id
            GROUP BY c.id
            ORDER BY total_spent DESC
            LIMIT :limit
        ';

        $stmt = $conn->prepare($sql);
        $stmt->bindValue('limit', $limit, \PDO::PARAM_INT);

        return $stmt->executeQuery()->fetchAllAssociative();
    }
}
