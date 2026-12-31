<?php
declare(strict_types=1);

$pageTitle = 'Calculadora';
$pageDescription = 'Calculadora básica com processamento e validação no servidor.';
require __DIR__ . '/../includes/header.php';

$operacao = '';
$numero1 = '';
$numero2 = '';
$resultado = null;
$erros = [];
$operacaoLabel = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $operacao = postText('operacao');
    $numero1 = postText('numero1');
    $numero2 = postText('numero2');
    $valor1 = decimalToFloat($numero1);
    $valor2 = decimalToFloat($numero2);

    if ($valor1 === null) {
        $erros['numero1'] = 'Informe um primeiro número válido.';
    }
    if ($valor2 === null) {
        $erros['numero2'] = 'Informe um segundo número válido.';
    }
    if (!in_array($operacao, ['soma', 'subtracao', 'multiplicacao', 'divisao'], true)) {
        $erros['operacao'] = 'Selecione uma operação válida.';
    }

    if ($erros === []) {
        if ($operacao === 'divisao' && $valor2 == 0.0) {
            $erros['numero2'] = 'Não é possível dividir por zero.';
        } else {
            switch ($operacao) {
                case 'soma':
                    $resultado = $valor1 + $valor2;
                    $operacaoLabel = 'Soma';
                    break;
                case 'subtracao':
                    $resultado = $valor1 - $valor2;
                    $operacaoLabel = 'Subtração';
                    break;
                case 'multiplicacao':
                    $resultado = $valor1 * $valor2;
                    $operacaoLabel = 'Multiplicação';
                    break;
                case 'divisao':
                    $resultado = $valor1 / $valor2;
                    $operacaoLabel = 'Divisão';
                    break;
            }

            if ($resultado !== null && !is_finite($resultado)) {
                $resultado = null;
                $erros['resultado'] = 'O resultado ficou fora do intervalo numérico suportado.';
            }
        }
    }
}
?>

<section class="page-heading compact-heading">
    <span class="eyebrow">Processamento PHP</span>
    <h1>Calculadora</h1>
    <p>Escolha uma operação e veja o cálculo realizado no servidor.</p>
</section>

<div class="form-layout">
    <form class="panel" method="post" action="calculadora.php" novalidate>
        <div class="field">
            <label for="numero1">Primeiro número</label>
            <input id="numero1" name="numero1" type="text" inputmode="decimal" value="<?= e($numero1) ?>" required aria-invalid="<?= isset($erros['numero1']) ? 'true' : 'false' ?>" aria-describedby="numero1-ajuda numero1-erro">
            <small id="numero1-ajuda" class="field-hint">Use ponto ou vírgula para decimais, por exemplo: 10.5 ou 10,5.</small>
            <small id="numero1-erro" class="field-error"<?= isset($erros['numero1']) ? '' : ' hidden' ?>><?= isset($erros['numero1']) ? e($erros['numero1']) : '' ?></small>
        </div>
        <div class="field">
            <label for="operacao">Operação</label>
            <select id="operacao" name="operacao" required aria-invalid="<?= isset($erros['operacao']) ? 'true' : 'false' ?>" aria-describedby="operacao-ajuda operacao-erro">
                <option value="">Selecione...</option>
                <option value="soma"<?= $operacao === 'soma' ? ' selected' : '' ?>>Soma (+)</option>
                <option value="subtracao"<?= $operacao === 'subtracao' ? ' selected' : '' ?>>Subtração (−)</option>
                <option value="multiplicacao"<?= $operacao === 'multiplicacao' ? ' selected' : '' ?>>Multiplicação (×)</option>
                <option value="divisao"<?= $operacao === 'divisao' ? ' selected' : '' ?>>Divisão (÷)</option>
            </select>
            <small id="operacao-ajuda" class="field-hint">Escolha uma das quatro operações disponíveis.</small>
            <small id="operacao-erro" class="field-error"<?= isset($erros['operacao']) ? '' : ' hidden' ?>><?= isset($erros['operacao']) ? e($erros['operacao']) : '' ?></small>
        </div>
        <div class="field">
            <label for="numero2">Segundo número</label>
            <input id="numero2" name="numero2" type="text" inputmode="decimal" value="<?= e($numero2) ?>" required aria-invalid="<?= isset($erros['numero2']) ? 'true' : 'false' ?>" aria-describedby="numero2-ajuda numero2-erro">
            <small id="numero2-ajuda" class="field-hint">Use ponto ou vírgula para decimais.</small>
            <small id="numero2-erro" class="field-error"<?= isset($erros['numero2']) ? '' : ' hidden' ?>><?= isset($erros['numero2']) ? e($erros['numero2']) : '' ?></small>
        </div>
        <button class="button button-primary" type="submit">Calcular</button>
    </form>

    <aside class="panel result-panel" aria-live="polite">
        <span class="eyebrow">Resultado</span>
        <?php if (isset($erros['resultado'])): ?>
            <div class="alert alert-error"><?= e($erros['resultado']) ?></div>
        <?php elseif ($resultado !== null): ?>
            <div class="answer"><?= number_format($resultado, 2, ',', '.') ?></div>
            <p><?= e($operacaoLabel) ?> realizada e validada pelo PHP.</p>
        <?php else: ?>
            <p>Preencha os campos para visualizar o resultado aqui.</p>
        <?php endif; ?>
    </aside>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
