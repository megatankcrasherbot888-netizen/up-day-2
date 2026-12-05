<?php
header('Content-Type: text/html; charset=utf-8');

interface Pet {
    public function play();
}

abstract class Animal {
    public $name;

    public function __construct($name) {
        $this->name = $name;
    }

    // Каждый потомок обязан написать свою реализацию голоса
    abstract public function makeSound();

    public function introduce() {
        echo "Меня зовут {$this->name}, и я говорю: " . $this->makeSound() . "<br>";
    }
}

class Dog extends Animal implements Pet {
    public function makeSound() {
        return "Гав!";
    }

    public function play() {
        echo "{$this->name} радостно бегает за мячиком.<br>";
    }
}

class Cat extends Animal implements Pet {
    public function makeSound() {
        return "Мяу!";
    }

    public function play() {
        echo "{$this->name} гоняется за лазерной указкой.<br>";
    }
}

class Cow extends Animal {
    public function makeSound() {
        return "Му-у!";
    }
}

$animals = [
    new Dog("Шарик"),
    new Cat("Мурка"),
    new Cow("Бурёнка"),
];

echo "<h3>Знакомство со всеми животными:</h3>";
foreach ($animals as $animal) {
    $animal->introduce();
}

// instanceof проверяет, реализует ли конкретный объект интерфейс Pet
echo "<h3>Игры с домашними животными:</h3>";
foreach ($animals as $animal) {
    if ($animal instanceof Pet) {
        $animal->play();
    }
}
