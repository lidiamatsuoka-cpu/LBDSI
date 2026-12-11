<?php

function conexao(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $config = require __DIR__ . '/config.php';
    $host = (string) ($config['db_host'] ?? '127.0.0.1');
    $banco = (string) ($config['db_name'] ?? 'controle');
    $charset = (string) ($config['db_charset'] ?? 'utf8mb4');
    $usuario = (string) ($config['db_user'] ?? 'root');
    $senha = (string) ($config['db_pass'] ?? '');

    $dsn = 'mysql:host=' . $host . ';dbname=' . $banco . ';charset=' . $charset;
    $opcoes = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $pdo = new PDO($dsn, $usuario, $senha, $opcoes);
    return $pdo;
}
