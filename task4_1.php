<?php
header('Content-Type: text/html; charset=utf-8');

class Book {
    // public — доступны снаружи напрямую; private — скрыты внутри класса (инкапсуляция)
    public $title;
    public $author;
    private $year;
    private $pages;

    // Конструктор срабатывает автоматически при создании объекта (new Book(...))
    public function __construct($title, $author, $year, $pages) {
        $this->title = $title;
        $this->author = $author;
        // Используем сеттер, чтобы не дублировать проверку года
        $this->setYear($year);
        $this->pages = (int)$pages;
    }

    // Геттер — позволяет безопасно прочитать закрытое свойство $year
    public function getYear() {
        return $this->year;
    }

    // Сеттер — записывает год только если он между 1450 и текущим, иначе ставит 0
    public function setYear($y) {
        $currentYear = (int)date('Y');
        $y = (int)$y;
        if ($y < 1450 || $y > $currentYear) {
            $this->year = 0;
        } else {
            $this->year = $y;
        }
    }

    // Возвращает true, если книга толще 500 страниц
    public function isThick() {
        return $this->pages > 500;
    }

    // Собирает итоговую строку описания книги
    public function getInfo() {
        $yearText = ($this->year === 0) ? 'год неизвестен' : "{$this->year} г.";
        return "\"{$this->title}\", {$this->author}, {$yearText}, {$this->pages} стр.";
    }
}

$books = [
    new Book("Война и мир", "Л. Н. Толстой", 1869, 1225),
    new Book("Мастер и Маргарита", "М. А. Булгаков", 1967, 480),
    new Book("Древний манускрипт", "Неизвестный автор", 1200, 620), // год 1200 превратится в 0
];

// Выводим информацию по каждой книге и помечаем объёмные
foreach ($books as $book) {
    $line = $book->getInfo();
    if ($book->isThick()) {
        $line .= " — объёмное издание";
    }
    echo $line . "<br>";
}

// Демонстрация работы сеттера и геттера
$books[2]->setYear(1995);
echo "<br>После обновления года для третьей книги: " . $books[2]->getYear() . " г.<br>";
echo $books[2]->getInfo() . "<br>";