<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Psr\Http\Message\ResponseInterface;
use React\EventLoop\Loop;
use React\Http\Browser;
use React\Promise;

$loop = Loop::get();
$browser = new Browser();

echo "Запускаем несколько параллельных запросов...\n";

$promises = [
    'users' => $browser->get('https://jsonplaceholder.typicode.com/users'),
    'posts' => $browser->get('https://jsonplaceholder.typicode.com/posts'),
    'todos' => $browser->get('https://jsonplaceholder.typicode.com/todos'),
];

Promise\all($promises)->then(
    function (array $responses) {
        foreach ($responses as $name => $response) {
            /** @var ResponseInterface $response */
            echo "\n=== {$name} ===\n";
            echo substr((string) $response->getBody(), 0, 200) . "\n";
        }
    },
    function (Throwable $e) {
        echo "Ошибка: " . $e->getMessage() . PHP_EOL;
    }
);

$loop->run();