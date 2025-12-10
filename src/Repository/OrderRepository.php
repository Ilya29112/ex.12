<?php

namespace App\Repository;

use App\Entity\Order;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class OrderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Order::class);
    }

    // 4. Средняя сумма заказа
    public function getAverageOrderAmount()
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = '
            SELECT AVG(total_amount) as avg_amount
            FROM (
                SELECT 
                    o.id,
                    SUM(oi.quantity * oi.price_at_purchase) as total_amount
                FROM `order` o
                LEFT JOIN order_item oi ON o.id = oi.order_id
                GROUP BY o.id
            ) as order_totals
        ';

        $result = $conn->executeQuery($sql)->fetchAssociative();

        return $result['avg_amount'] ? round($result['avg_amount'], 2) : 0;
    }

    public function findOrdersWithAmounts($limit = 10)
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = '
            SELECT 
                o.id,
                o.created_at,
                c.name as customer_name,
                SUM(oi.quantity * oi.price_at_purchase) as total_amount
            FROM `order` o
            LEFT JOIN customer c ON o.customer_id = c.id
            LEFT JOIN order_item oi ON o.id = oi.order_id
            GROUP BY o.id
            ORDER BY o.created_at DESC
            LIMIT :limit
        ';

        $stmt = $conn->prepare($sql);
        $stmt->bindValue('limit', $limit, \PDO::PARAM_INT);

        return $stmt->executeQuery()->fetchAllAssociative();
    }
}
