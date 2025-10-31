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

    public function getCustomersWithOrderCount(): array
    {
        return $this->createQueryBuilder('c')
            ->select('c.name', 'c.email', 'COUNT(o.id) as order_count')
            ->leftJoin('c.orders', 'o')
            ->groupBy('c.id')
            ->getQuery()
            ->getResult();
    }

    public function getTopCustomersBySpending(int $limit = 3): array
    {
        return $this->createQueryBuilder('c')
            ->select('c.name', 'c.email', 'SUM(oi.quantity * b.price) as total_spent')
            ->leftJoin('c.orders', 'o')
            ->leftJoin('o.orderItems', 'oi')
            ->leftJoin('oi.book', 'b')
            ->groupBy('c.id')
            ->orderBy('total_spent', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function getAverageOrderValue(): float
    {
        $result = $this->createQueryBuilder('c')
            ->select('AVG(oi.quantity * b.price) as avg_order_value')
            ->leftJoin('c.orders', 'o')
            ->leftJoin('o.orderItems', 'oi')
            ->leftJoin('oi.book', 'b')
            ->getQuery()
            ->getSingleScalarResult();

        return (float) $result;
    }
}