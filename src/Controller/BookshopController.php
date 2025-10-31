<?php

namespace App\Controller;

use App\Entity\Book;
use App\Entity\Customer;
use App\Entity\Order;
use App\Entity\OrderItem;
use App\Repository\BookRepository;
use App\Repository\CustomerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class BookshopController extends AbstractController
{
    #[Route('/', name: 'app_bookshop')]
    public function index(
        CustomerRepository $customerRepository,
        BookRepository $bookRepository
    ): Response {
        // 1. Список людей и сколько раз каждый покупал
        $customersWithOrderCount = $customerRepository->getCustomersWithOrderCount();
        
        // 2. Три самых жирных клиента
        $topCustomers = $customerRepository->getTopCustomersBySpending(3);
        
        // 3. Средняя сумма покупки
        $averageOrderValue = $customerRepository->getAverageOrderValue();
        
        // 4. Самая дорогая книга
        $mostExpensiveBook = $bookRepository->findMostExpensiveBook();

        return $this->render('bookshop/index.html.twig', [
            'customers_with_order_count' => $customersWithOrderCount,
            'top_customers' => $topCustomers,
            'average_order_value' => $averageOrderValue,
            'most_expensive_book' => $mostExpensiveBook,
        ]);
    }

}