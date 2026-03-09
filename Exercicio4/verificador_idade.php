<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$ano_nascimento = "";
$idade = null;
$mensagem = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ano_input = $_POST['ano_nascimento'] ?? '';

    if ($ano_input === '' || !isset($ano_input)) {
        $erros[] = "O ano de nascimento é obrigatório.";
    } else {
        $ano_validado = filter_var(trim($ano_input), FILTER_VALIDATE_INT);
        $ano_atual = (int) date('Y');

        if ($ano_validado === false || $ano_validado < 1900 || $ano_validado > $ano_atual) {
            $erros[] = "Digite um ano válido entre 1900 e $ano_atual.";
        } else {
            $ano_nascimento = $ano_validado;
            $idade = $ano_atual - $ano_nascimento;

            if ($idade < 16) {
                $mensagem = "Não pode votar";
            } elseif (($idade >= 16 && $idade < 18) || $idade >= 70) {
                $mensagem = "Voto Facultativo";
            } else {
                $mensagem = "Voto Obrigatório";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Verificador de Idade (Votação)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erro { color: red; background-color: #ffe8e8; border: 1px solid red; padding: 10px; margin-bottom: 15px; }
        .resultado { color: #002366; background-color: #e8f0ff; border: 1px solid #002366; padding: 10px; margin-bottom: 15px; }
        div { margin-bottom: 10px; }
        label { display: inline-block; width: 160px; }
    </style>
</head>
<body>

    <h2>Verificador de Idade - Votação</h2>

    <?php if (count($erros) > 0): ?>
        <div class="erro"><ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= $erro ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <?php if ($idade !== null): ?>
        <div class="resultado">
            Idade: <strong><?= $idade ?> anos</strong><br>
            Situação: <strong><?= $mensagem ?></strong>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="ano_nascimento">Ano de nascimento:</label>
            <input type="text" id="ano_nascimento" name="ano_nascimento" value="<?= htmlspecialchars($ano_nascimento ?? '') ?>">
        </div>
        <div>
            <input type="submit" value="Verificar Idade">
        </div>
    </form>

</body>
</html>
