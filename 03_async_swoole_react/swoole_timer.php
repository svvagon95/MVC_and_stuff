<?php

declare(strict_types=1);

if (!extension_loaded('openswoole')) {
    exit("Расширение openswoole не установлено.\n");
}

echo "Таймер запущен. Сообщение будет выводиться каждые 5 секунд.\n";

OpenSwoole\Timer::tick(5000, function () {
    echo "Прошло 5 секунд: " . date('Y-m-d H:i:s') . PHP_EOL;
});

OpenSwoole\Event::wait();