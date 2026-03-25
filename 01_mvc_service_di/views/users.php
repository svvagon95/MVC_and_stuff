<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Пользователи</title>
</head>
<body>
<h1>Список пользователей</h1>

<ul>
    <?php foreach ($users as $user): ?>
        <li>
            <?= htmlspecialchars($user->name) ?> —
            <?= htmlspecialchars($user->email) ?>
        </li>
    <?php endforeach; ?>
</ul>
</body>
</html>