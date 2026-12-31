<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$isSubpage = basename(dirname($scriptPath)) === 'pages';
$pagePrefix = $isSubpage ? '' : 'pages/';
$assetPrefix = $isSubpage ? '../assets/' : 'assets/';
$currentPage = basename($scriptPath);

$pageTitle = $pageTitle ?? 'Oficina PHP';
$pageDescription = $pageDescription ?? 'Projeto educativo sobre os fundamentos do PHP.';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <title><?= e($pageTitle) ?> | Oficina PHP</title>
    <link rel="stylesheet" href="<?= $assetPrefix ?>css/style.css">
</head>
<body>
<a class="skip-link" href="#conteudo-principal">Pular para o conteúdo</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= $isSubpage ? '../index.php' : 'index.php' ?>" aria-label="Oficina PHP - página inicial">
            <span class="brand-mark" aria-hidden="true">PHP</span>
            <span>Oficina <strong>PHP</strong></span>
        </a>
        <nav aria-label="Navegação principal">
            <a href="<?= $isSubpage ? '../index.php' : 'index.php' ?>"<?= $currentPage === 'index.php' ? ' aria-current="page"' : '' ?>>Início</a>
            <a href="<?= $pagePrefix ?>fundamentos.php"<?= $currentPage === 'fundamentos.php' ? ' aria-current="page"' : '' ?>>Fundamentos</a>
            <a href="<?= $pagePrefix ?>calculadora.php"<?= $currentPage === 'calculadora.php' ? ' aria-current="page"' : '' ?>>Calculadora</a>
            <a href="<?= $pagePrefix ?>formulario.php"<?= $currentPage === 'formulario.php' ? ' aria-current="page"' : '' ?>>Formulário</a>
            <a href="<?= $pagePrefix ?>sobre.php"<?= $currentPage === 'sobre.php' ? ' aria-current="page"' : '' ?>>Sobre</a>
        </nav>
    </div>
</header>
<main class="container" id="conteudo-principal" tabindex="-1">
