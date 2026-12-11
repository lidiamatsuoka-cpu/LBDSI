<?php

function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

function redirecionar(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function definir_flash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'] = [
        'tipo' => $tipo,
        'mensagem' => $mensagem,
    ];
}

function obter_flash(): ?array
{
    if (empty($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    $tipo = isset($flash['tipo']) ? (string) $flash['tipo'] : 'info';
    $mensagem = isset($flash['mensagem']) ? (string) $flash['mensagem'] : '';
    if ($mensagem === '') {
        return null;
    }

    return [
        'tipo' => $tipo,
        'mensagem' => $mensagem,
    ];
}

function metodo_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function valor_post(string $campo): string
{
    $valor = $_POST[$campo] ?? '';
    if (!is_string($valor)) {
        return '';
    }
    return trim($valor);
}
