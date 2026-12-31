<?php
declare(strict_types=1);

$pageTitle = 'Sobre';
$pageDescription = 'Conheça o contexto educativo e as tecnologias usadas no projeto Oficina PHP.';
require __DIR__ . '/../includes/header.php';
?>

<section class="page-heading">
    <span class="eyebrow">Sobre o projeto</span>
    <h1>Uma oficina prática de PHP</h1>
    <p>Este projeto foi desenvolvido durante uma oficina de PHP como exercício de aprendizagem.</p>
</section>

<section class="about-grid">
    <article class="panel">
        <h2>Objetivo educacional</h2>
        <p>Demonstrar conhecimentos fundamentais de PHP em uma aplicação pequena, organizada e fácil de executar.</p>
        <p>Os exemplos valorizam clareza e permitem observar como o PHP processa dados no servidor e gera o HTML apresentado ao usuário.</p>
    </article>
    <article class="panel">
        <h2>Tecnologias utilizadas</h2>
        <ul class="tech-list">
            <li><strong>PHP</strong> — lógica e processamento no servidor</li>
            <li><strong>HTML5</strong> — estrutura semântica das páginas</li>
            <li><strong>CSS3</strong> — identidade visual responsiva</li>
            <li><strong>JavaScript</strong> — não é necessário nesta versão</li>
        </ul>
    </article>
</section>

<section class="learning-strip">
    <div>
        <span class="eyebrow">Simples por propósito</span>
        <h2>Sem frameworks pesados ou banco de dados.</h2>
    </div>
    <p>A proposta é manter o foco nos conceitos fundamentais e tornar o projeto rápido de executar com XAMPP.</p>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
