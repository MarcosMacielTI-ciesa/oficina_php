<?php
declare(strict_types=1);

$pageTitle = 'Formulário';
$pageDescription = 'Formulário com processamento, validação no servidor e proteção contra XSS.';
require __DIR__ . '/../includes/header.php';

$nome = '';
$email = '';
$idade = '';
$erros = [];
$sucesso = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = postText('nome');
    $email = postText('email');
    $idade = postText('idade');
    $nomeTamanho = utf8Length($nome);

    if ($nome === '' || $nomeTamanho === null || $nomeTamanho < 2 || $nomeTamanho > 80) {
        $erros['nome'] = 'Informe um nome entre 2 e 80 caracteres.';
    } elseif (preg_match('/[\x00-\x1F\x7F]/', $nome) === 1) {
        $erros['nome'] = 'O nome não pode conter caracteres de controle.';
    }
    if (strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $erros['email'] = 'Informe um e-mail válido.';
    }
    if ($idade === '' || preg_match('/^\d+$/', $idade) !== 1 || filter_var($idade, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 120]]) === false) {
        $erros['idade'] = 'Informe uma idade inteira entre 1 e 120.';
    }

    if ($erros === []) {
        $sucesso = [
            'nome' => $nome,
            'idade' => $idade,
        ];
    }
}
?>

<section class="page-heading compact-heading">
    <span class="eyebrow">POST e validação</span>
    <h1>Formulário</h1>
    <p>Os dados são verificados no servidor antes de serem exibidos.</p>
</section>

<div class="form-layout">
    <form class="panel" method="post" action="formulario.php" novalidate>
        <?php if ($sucesso !== null): ?>
            <div class="alert alert-success" role="status">
                Dados recebidos com sucesso, <?= e($sucesso['nome']) ?>! Idade informada: <?= e($sucesso['idade']) ?>.
            </div>
        <?php endif; ?>

        <div class="field">
            <label for="nome">Nome</label>
            <input id="nome" name="nome" type="text" autocomplete="name" maxlength="80" value="<?= e($nome) ?>" required aria-invalid="<?= isset($erros['nome']) ? 'true' : 'false' ?>" aria-describedby="nome-ajuda nome-erro">
            <small id="nome-ajuda" class="field-hint">Informe de 2 a 80 caracteres.</small>
            <small id="nome-erro" class="field-error"<?= isset($erros['nome']) ? '' : ' hidden' ?>><?= isset($erros['nome']) ? e($erros['nome']) : '' ?></small>
        </div>
        <div class="field">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" autocomplete="email" maxlength="254" value="<?= e($email) ?>" required aria-invalid="<?= isset($erros['email']) ? 'true' : 'false' ?>" aria-describedby="email-ajuda email-erro">
            <small id="email-ajuda" class="field-hint">Exemplo: nome@dominio.com.</small>
            <small id="email-erro" class="field-error"<?= isset($erros['email']) ? '' : ' hidden' ?>><?= isset($erros['email']) ? e($erros['email']) : '' ?></small>
        </div>
        <div class="field">
            <label for="idade">Idade</label>
            <input id="idade" name="idade" type="number" min="1" max="120" step="1" value="<?= e($idade) ?>" required aria-invalid="<?= isset($erros['idade']) ? 'true' : 'false' ?>" aria-describedby="idade-ajuda idade-erro">
            <small id="idade-ajuda" class="field-hint">Informe uma idade inteira entre 1 e 120.</small>
            <small id="idade-erro" class="field-error"<?= isset($erros['idade']) ? '' : ' hidden' ?>><?= isset($erros['idade']) ? e($erros['idade']) : '' ?></small>
        </div>
        <button class="button button-primary" type="submit">Enviar dados</button>
    </form>

    <aside class="panel info-panel">
        <span class="eyebrow">Boas práticas</span>
        <h2>O servidor valida</h2>
        <p>Campos vazios, e-mails inválidos e idades fora do intervalo são rejeitados.</p>
        <p>Os valores exibidos são escapados com <code>htmlspecialchars()</code>, evitando a interpretação de HTML enviado pelo usuário.</p>
    </aside>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
