<?php

namespace App\Controller;

use App\Repository\CustomerRepository;
use App\Repository\CarRepository;
use App\Repository\OrderRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_dashboard')]
    public function index(
        CustomerRepository $customerRepository,
        CarRepository $carRepository,
        OrderRepository $orderRepository
    ): Response {
        return $this->render('dashboard/index.html.twig', [
            'customers' => $customerRepository->findAllWithOrderCount(),

            'top_customers' => $customerRepository->findTopCustomersByTotalSpent(3),

            'average_order_amount' => $orderRepository->getAverageOrderAmount(),

            'most_expensive_car' => $carRepository->findMostExpensiveCar(),

            'recent_orders' => $orderRepository->findOrdersWithAmounts(10),
        ]);
    }
}
