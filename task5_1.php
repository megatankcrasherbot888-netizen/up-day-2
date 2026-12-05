<?php
header('Content-Type: text/html; charset=utf-8');

class Fraction {
    const DEFAULT_DENOMINATOR = 1;

    private $numerator;
    private $denominator;

    public function __construct($numerator, $denominator = self::DEFAULT_DENOMINATOR) {
        $this->numerator = $numerator;
        if ($denominator == 0) {
            echo "Предупреждение: знаменатель не может быть равен 0. Установлено значение по умолчанию (" . self::DEFAULT_DENOMINATOR . ").<br>";
            $this->denominator = self::DEFAULT_DENOMINATOR;
        } else {
            $this->denominator = $denominator;
        }
    }

    // Вызывается сам, когда объект выводят как строку
    public function __toString() {
        return "{$this->numerator}/{$this->denominator}";
    }

    // Перевод в десятичное число
    public function toDecimal() {
        return round($this->numerator / $this->denominator, 2);
    }

    // Перехватывает чтение private-свойств и несуществующих полей
    public function __get($name) {
        if ($name === 'decimal') {
            return $this->toDecimal();
        }
        if ($name === 'numerator') {
            return $this->numerator;
        }
        if ($name === 'denominator') {
            return $this->denominator;
        }
        return "нет такого свойства";
    }
}

$f1 = new Fraction(3, 4);
$f2 = new Fraction(10, 0);

echo "Дробь 1: $f1, десятичное значение: {$f1->decimal}<br>";
echo "Дробь 2: $f2, десятичное значение: {$f2->decimal}<br>";
echo "Числитель дроби 1: {$f1->numerator}, знаменатель: {$f1->denominator}<br>";
echo "Обращение к несуществующему свойству: {$f1->unknown}<br>";
