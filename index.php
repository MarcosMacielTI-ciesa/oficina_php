<?php
declare(strict_types=1);

$pageTitle = 'Oficina PHP';
$pageDescription = 'Um pequeno site educativo para aprender os fundamentos do PHP.';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div>
        <span class="eyebrow">Aprendizado prático com PHP</span>
        <h1>Aprenda os fundamentos do PHP, um conceito por vez.</h1>
        <p>
            Explore exemplos claros, pratique uma calculadora e envie dados por um formulário
            totalmente processado no servidor.
        </p>
        <div class="hero-actions">
            <a class="button button-primary" href="<?= $pagePrefix ?>fundamentos.php">Começar agora</a>
            <a class="button button-secondary" href="<?= $pagePrefix ?>sobre.php">Conhecer o projeto</a>
        </div>
    </div>
    <div class="hero-code" aria-label="Exemplo de código PHP">
        <div class="code-toolbar">
            <span></span><span></span><span></span>
            <strong>exemplo.php</strong>
        </div>
        <pre><code>&lt;?php
$linguagem = "PHP";
$mensagem = "Olá, mundo!";

echo $mensagem;
?&gt;</code></pre>
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <span class="eyebrow">Conteúdo disponível</span>
        <h2>Do primeiro código à interação</h2>
        <p>Uma trilha direta, organizada e adequada para iniciantes.</p>
    </div>

    <div class="card-grid">
        <article class="feature-card">
            <span class="feature-icon" aria-hidden="true">&lt;/&gt;</span>
            <h3>Fundamentos</h3>
            <p>Variáveis, tipos, operadores, condições, repetições, arrays e funções.</p>
            <a href="<?= $pagePrefix ?>fundamentos.php">Ver exemplos <span aria-hidden="true">→</span></a>
        </article>
        <article class="feature-card">
            <span class="feature-icon" aria-hidden="true">÷</span>
            <h3>Calculadora</h3>
            <p>Envie números e realize operações básicas com validação no servidor.</p>
            <a href="<?= $pagePrefix ?>calculadora.php">Fazer um cálculo <span aria-hidden="true">→</span></a>
        </article>
        <article class="feature-card">
            <span class="feature-icon" aria-hidden="true">✉</span>
            <h3>Formulário</h3>
            <p>Entenda POST, validação de dados e proteção básica contra XSS.</p>
            <a href="<?= $pagePrefix ?>formulario.php">Testar formulário <span aria-hidden="true">→</span></a>
        </article>
    </div>
</section>

<section class="learning-strip">
    <div>
        <span class="eyebrow">Por que este projeto?</span>
        <h2>Conceitos fundamentais em uma experiência simples.</h2>
    </div>
    <p>
        Todo exemplo foi pensado para ser legível e fácil de adaptar. As páginas usam PHP,
        HTML5 e CSS3 sem bancos de dados ou dependências externas.
    </p>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
