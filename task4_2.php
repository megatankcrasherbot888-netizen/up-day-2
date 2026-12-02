<?php
header('Content-Type: text/html; charset=utf-8');

// Класс товара из теории: хранит название и цену
class Product {
    public $title;
    public $price;

    public function __construct($title, $price) {
        $this->title = $title;
        $this->price = $price;
    }

    public function printInfo() {
        echo "{$this->title} — {$this->price} руб.<br>";
    }

    public function priceWithDiscount($percent) {
        return $this->price - $this->price * $percent / 100;
    }
}

class Cart {
    // Закрытый массив товаров внутри корзины
    private $items = [];
    // Статическое свойство — общее для всего класса, считает сколько всего корзин создано
    public static $totalCarts = 0;

    public function __construct() {
        // self:: обращается к статическому свойству самого класса Cart
        self::$totalCarts++;
    }

    // Типизация (Product $p) гарантирует, что в корзину нельзя положить ничего кроме объекта Product
    public function addProduct(Product $p) {
        $this->items[] = $p;
    }

    // Суммируем цены всех товаров в корзине
    public function getTotal() {
        $sum = 0;
        foreach ($this->items as $item) {
            $sum += $item->price;
        }
        return $sum;
    }

    public function getCount() {
        return count($this->items);
    }

    // Печать чека с автоматической скидкой 5%, если сумма выше 10000 руб.
    public function printReceipt() {
        echo "<h3>Чек</h3>";
        foreach ($this->items as $item) {
            $item->printInfo();
        }
        $count = $this->getCount();
        $total = $this->getTotal();

        echo "<hr>";
        echo "Количество товаров: {$count}<br>";
        echo "Сумма: {$total} руб.<br>";

        if ($total > 10000) {
            $discount = round($total * 0.05, 2);
            $finalTotal = round($total - $discount, 2);
            echo "Скидка 5%: -{$discount} руб.<br>";
            echo "<b>Итого к оплате: {$finalTotal} руб.</b><br>";
        } else {
            echo "<b>Итого к оплате: {$total} руб.</b><br>";
        }
    }
}

$cart = new Cart();
$cart->addProduct(new Product("Механическая клавиатура", 6500));
$cart->addProduct(new Product("Игровая мышь", 3200));
$cart->addProduct(new Product("Коврик для мыши", 900));
$cart->addProduct(new Product("USB-хаб", 1400));

$cart->printReceipt();

// Создаём ещё одну корзину, чтобы показать работу общего счётчика Cart::$totalCarts
$secondCart = new Cart();
echo "<br>Всего создано корзин: " . Cart::$totalCarts . "<br>";