<?php
declare(strict_types=1);

$pageTitle = 'Fundamentos do PHP';
$pageDescription = 'Exemplos básicos de variáveis, tipos, operadores, condições, repetições, arrays e funções.';
require __DIR__ . '/../includes/header.php';

$nome = 'Oficina PHP';
$numero = 10;
$preco = 19.90;
$ativo = true;
$operadores = [
    'Soma' => $numero + 5,
    'Subtração' => $numero - 3,
    'Multiplicação' => $numero * 2,
    'Divisão' => $numero / 2,
];
$frutas = ['Maçã', 'Banana', 'Laranja'];
$mensagemCondicional = $numero >= 10 ? 'O número é maior ou igual a 10.' : 'O número é menor que 10.';
$diaDaSemana = 3;
switch ($diaDaSemana) {
    case 1:
        $diaNome = 'Segunda-feira';
        break;
    case 2:
        $diaNome = 'Terça-feira';
        break;
    case 3:
        $diaNome = 'Quarta-feira';
        break;
    default:
        $diaNome = 'Outro dia';
}

function formatarPreco(float $valor): string
{
    return 'R$ ' . number_format($valor, 2, ',', '.');
}
?>

<section class="page-heading">
    <span class="eyebrow">Guia prático</span>
    <h1>Fundamentos do PHP</h1>
    <p>Os principais conceitos básicos aparecem com código e resultado lado a lado.</p>
</section>

<section class="lesson-grid">
    <article class="lesson-card">
        <h2>Variáveis e tipos</h2>
        <p>Variáveis começam com <code>$</code>. PHP possui tipos como string, inteiro, float e boolean.</p>
        <pre><code>$nome = "Oficina PHP";
$numero = 10;
$preco = 19.90;
$ativo = true;</code></pre>
        <div class="result"><strong>Resultado:</strong> <?= e($nome) ?> · <?= $numero ?> · <?= number_format($preco, 2, ',', '.') ?> · <?= $ativo ? 'ativo' : 'inativo' ?></div>
    </article>

    <article class="lesson-card">
        <h2>Operadores</h2>
        <p>Operadores realizam cálculos e comparações entre valores.</p>
        <pre><code>$numero + 5
$numero - 3
$numero * 2
$numero / 2</code></pre>
        <div class="result">
            <?php foreach ($operadores as $operacao => $resultado): ?>
                <div><strong><?= e($operacao) ?>:</strong> <?= $resultado ?></div>
            <?php endforeach; ?>
        </div>
    </article>

    <article class="lesson-card">
        <h2>Condicionais</h2>
        <p><code>if</code>, <code>else</code> e <code>switch</code> permitem tomar decisões.</p>
        <pre><code>if ($numero >= 10) {
    echo "maior ou igual";
} else {
    echo "menor";
}</code></pre>
        <div class="result"><strong>if / else:</strong> <?= e($mensagemCondicional) ?></div>
        <div class="result"><strong>switch:</strong> <?= e($diaNome) ?></div>
    </article>

    <article class="lesson-card">
        <h2>Repetições</h2>
        <p><code>for</code>, <code>while</code> e <code>foreach</code> repetem ações de maneiras diferentes.</p>
        <pre><code>for ($i = 1; $i <= 3; $i++) {
    echo $i;
}
foreach ($frutas as $fruta) {
    echo $fruta;
}</code></pre>
        <div class="result">
            <strong>for:</strong>
            <?php for ($i = 1; $i <= 3; $i++): ?>
                <?= $i ?><?= $i < 3 ? ', ' : '' ?>
            <?php endfor; ?>
            <br><strong>while:</strong>
            <?php $contador = 1; while ($contador <= 3): ?>
                <?= $contador ?><?= $contador < 3 ? ', ' : '' ?>
                <?php $contador++; ?>
            <?php endwhile; ?>
            <br><strong>foreach:</strong> <?= e(implode(', ', $frutas)) ?>
        </div>
    </article>

    <article class="lesson-card">
        <h2>Arrays e funções</h2>
        <p>Arrays armazenam listas. Funções agrupam instruções reutilizáveis.</p>
        <pre><code>$frutas = ["Maçã", "Banana"];

function formatarPreco($valor) {
    return "R$ " . number_format($valor, 2);
}</code></pre>
        <div class="result">
            <strong>Array:</strong> <?= e(implode(' · ', $frutas)) ?><br>
            <strong>Função:</strong> <?= e(formatarPreco($preco)) ?>
        </div>
    </article>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
