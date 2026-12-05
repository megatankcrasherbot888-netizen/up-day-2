<?php
header('Content-Type: text/html; charset=utf-8');

class Book {
    public $title;
    public $author;
    private $year;
    private $pages;

    public function __construct($title, $author, $year, $pages) {
        $this->title = $title;
        $this->author = $author;
        // Используем сеттер, чтобы не дублировать проверку года
        $this->setYear($year);
        $this->pages = (int)$pages;
    }

    public function getYear() {
        return $this->year;
    }

    public function setYear($y) {
        $currentYear = (int)date('Y');
        $y = (int)$y;
        if ($y < 1450 || $y > $currentYear) {
            $this->year = 0;
        } else {
            $this->year = $y;
        }
    }

    public function isThick() {
        return $this->pages > 500;
    }

    public function getInfo() {
        $yearText = ($this->year === 0) ? 'год неизвестен' : "{$this->year} г.";
        return "\"{$this->title}\", {$this->author}, {$yearText}, {$this->pages} стр.";
    }
}

$books = [
    new Book("Война и мир", "Л. Н. Толстой", 1869, 1225),
    new Book("Мастер и Маргарита", "М. А. Булгаков", 1967, 480),
    new Book("Древний манускрипт", "Неизвестный автор", 1200, 620),
];

foreach ($books as $book) {
    $line = $book->getInfo();
    if ($book->isThick()) {
        $line .= " — объёмное издание";
    }
    echo $line . "<br>";
}

$books[2]->setYear(1995);
echo "<br>После обновления года для третьей книги: " . $books[2]->getYear() . " г.<br>";
echo $books[2]->getInfo() . "<br>";
