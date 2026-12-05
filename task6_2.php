<?php
header('Content-Type: text/html; charset=utf-8');

trait Formatter {
    public static $uppercase = false;

    public function format($text) {
        $dateTime = date("d.m.Y H:i:s");
        if (static::$uppercase) {
            $text = mb_strtoupper($text, 'UTF-8');
        }
        return "[{$dateTime}] {$text}";
    }
}

interface Notifiable {
    public function send($message);
    public function getChannel();
}

abstract class Notification implements Notifiable {
    use Formatter;

    protected $recipient;

    public function __construct($recipient) {
        $this->recipient = $recipient;
    }

    // Способ отправки у каждого канала свой, поэтому оставляем метод абстрактным
    abstract public function send($message);

    // Использует метод format() из трейта и getChannel() из конкретного потомка
    public function log($message) {
        $formatted = $this->format($message);
        echo "ЛОГ ({$this->getChannel()} -> {$this->recipient}): {$formatted}<br>";
    }
}

class EmailNotification extends Notification {
    public function send($message) {
        echo "Письмо отправлено на {$this->recipient}: {$message}<br>";
    }

    public function getChannel() {
        return "Email";
    }
}

class SmsNotification extends Notification {
    public function send($message) {
        echo "SMS на номер {$this->recipient}: {$message}<br>";
    }

    public function getChannel() {
        return "SMS";
    }
}

class PushNotification extends Notification {
    public function send($message) {
        echo "Push-уведомление пользователю {$this->recipient}: {$message}<br>";
    }

    public function getChannel() {
        return "Push";
    }
}

function notifyAll(array $channels, $message) {
    foreach ($channels as $channel) {
        if ($channel instanceof Notifiable) {
            $channel->send($message);
            $channel->log($message);
            echo "<br>";
        }
    }
}

$channels = [
    new EmailNotification("student@example.com"),
    new SmsNotification("+7 (999) 123-45-67"),
    new PushNotification("user_472"),
];

$text = "Завтра переносится пара по информатике";

echo "<h3>Обычная рассылка:</h3>";
notifyAll($channels, $text);

echo "<h3>Рассылка с включённым флагом uppercase:</h3>";
Notification::$uppercase = true;
notifyAll($channels, $text);
