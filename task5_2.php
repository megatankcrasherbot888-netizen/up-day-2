<?php
header('Content-Type: text/html; charset=utf-8');

class GameCharacter {
    // Константы баланса: максимум здоровья и разброс урона
    const MAX_HP = 100;
    const MIN_DAMAGE = 5;
    const MAX_DAMAGE = 25;

    private $name;
    private $hp;
    private $level;
    private $log = []; // массив строк для журнала событий

    // При создании героя ставим полное HP, 1 уровень и делаем первую запись в журнал
    public function __construct($name) {
        $this->name = $name;
        $this->hp = self::MAX_HP;
        $this->level = 1;
        $this->log[] = "Создан персонаж {$this->name} (HP: {$this->hp}/" . self::MAX_HP . ", уровень: {$this->level})";
    }

    // max(0, ...) не даёт здоровью опуститься ниже нуля
    public function takeDamage($dmg) {
        $this->hp = max(0, $this->hp - $dmg);
        $this->log[] = "Получен урон {$dmg}. Текущее HP: {$this->hp}/" . self::MAX_HP;
    }

    // min(MAX_HP, ...) не даёт вылечиться выше максимума
    public function heal($amount) {
        $this->hp = min(self::MAX_HP, $this->hp + $amount);
        $this->log[] = "Лечение на {$amount} HP. Текущее HP: {$this->hp}/" . self::MAX_HP;
    }

    public function levelUp() {
        $this->level++;
        $this->log[] = "Повышение уровня! Новый уровень: {$this->level}";
    }

    // Вызывается автоматически при echo $hero
    public function __toString() {
        return "Герой {$this->name}: HP {$this->hp}/" . self::MAX_HP . ", уровень {$this->level}";
    }

    // Перехватывает вызов несуществующего метода (например, attackWithSword):
    // отрезает приставку "attackWith" и использует остаток как название оружия
    public function __call($name, $args) {
        if (str_starts_with($name, "attackWith") && strlen($name) > 10) {
            $weapon = substr($name, 10);
            $target = $args[0] ?? "Неизвестный противник";
            $damage = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
            $this->log[] = "Атака оружием {$weapon}: урон {$damage} (противник: {$target})";
            return;
        }
        echo "Такой способности нет ({$name})<br>";
    }

    // Выводим весь накопленный журнал нумерованным HTML-списком
    public function printLog() {
        echo "<h3>Журнал событий</h3><ol>";
        foreach ($this->log as $entry) {
            echo "<li>" . htmlspecialchars($entry) . "</li>";
        }
        echo "</ol>";
    }
}

$hero = new GameCharacter("Артур");

// Виртуальные методы обрабатываются внутри __call()
$hero->attackWithSword("Гоблин");
$hero->attackWithBow("Орк");
$hero->attackWithAxe("Тролль");
$hero->castFireball("Дракон"); // нет префикса attackWith -> выведет, что способности нет

$hero->takeDamage(35);
$hero->heal(15);
$hero->levelUp();

echo "<p><b>$hero</b></p>";
$hero->printLog();