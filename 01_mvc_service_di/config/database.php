<?php

function getPDO(): PDO
{
    return new PDO(
        'mysql:host=localhost;dbname=test;charset=utf8mb4',
        'root',
        'KingjameS95!',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
}