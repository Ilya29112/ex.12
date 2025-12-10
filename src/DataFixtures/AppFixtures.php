<?php

namespace App\DataFixtures;

use App\Entity\Customer;
use App\Entity\Car;
use App\Entity\Order;
use App\Entity\OrderItem;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $customers = [];
        $customerData = [
            ['Иван Петров', 'ivan@mail.ru'],
            ['Мария Сидорова', 'maria@mail.ru'],
            ['Алексей Иванов', 'alex@mail.ru'],
            ['Екатерина Смирнова', 'katya@mail.ru'],
            ['Дмитрий Кузнецов', 'dima@mail.ru'],
        ];

        foreach ($customerData as $data) {
            $customer = new Customer();
            $customer->setName($data[0]);
            $customer->setEmail($data[1]);
            $manager->persist($customer);
            $customers[] = $customer;
        }

        $cars = [];
        $carData = [
            ['Tesla Model S', 8500000],
            ['BMW X5', 6500000],
            ['Mercedes S-Class', 12000000],
            ['Audi A6', 4500000],
            ['Toyota Camry', 2500000],
            ['Lada Vesta', 1200000],
            ['Porsche 911', 15000000],
        ];

        foreach ($carData as $data) {
            $car = new Car();
            $car->setName($data[0]);
            $car->setPrice($data[1]);
            $manager->persist($car);
            $cars[] = $car;
        }

        for ($i = 1; $i <= 8; $i++) {
            $this->createOrder($manager, $customers[0], $cars, rand(1, 3), "-{$i} days");
        }

        for ($i = 1; $i <= 3; $i++) {
            $this->createOrder($manager, $customers[1], $cars, rand(1, 2), "-{$i} weeks");
        }

        $this->createOrder($manager, $customers[2], $cars, 1, "-1 month");

        for ($i = 1; $i <= 6; $i++) {
            $this->createOrder($manager, $customers[3], $cars, rand(1, 4), "-{$i} days");
        }


        $manager->flush();
    }

    private function createOrder(ObjectManager $manager, $customer, $cars, $numCars, $dateModifier): void
    {
        $order = new Order();
        $order->setCustomer($customer);
        $order->setCreatedAt(new \DateTimeImmutable($dateModifier));

        $selectedCars = array_rand($cars, min($numCars, count($cars)));
        if (!is_array($selectedCars)) {
            $selectedCars = [$selectedCars];
        }

        foreach ($selectedCars as $carIndex) {
            $orderItem = new OrderItem();
            $orderItem->setCar($cars[$carIndex]);
            $orderItem->setQuantity(rand(1, 2));
            $order->addOrderItem($orderItem);
        }

        $manager->persist($order);
    }
}
