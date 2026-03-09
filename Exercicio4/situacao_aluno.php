<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$n1 = $n2 = "";
$media = null;
$situacao = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n1_input = $_POST['n1'] ?? '';
    $n2_input = $_POST['n2'] ?? '';

    if ($n1_input === '' || !isset($n1_input)) {
        $erros[] = "A primeira nota (N1) é obrigatória.";
    } else {
        $n1_valida = filter_var(str_replace(',', '.', trim($n1_input)), FILTER_VALIDATE_FLOAT, ["options" => ["min_range" => 0, "max_range" => 10]]);
        if ($n1_valida === false) {
            $erros[] = "N1 inválida. Digite um número entre 0 e 10.";
        } else {
            $n1 = $n1_valida;
        }
    }

    if ($n2_input === '' || !isset($n2_input)) {
        $erros[] = "A segunda nota (N2) é obrigatória.";
    } else {
        $n2_valida = filter_var(str_replace(',', '.', trim($n2_input)), FILTER_VALIDATE_FLOAT, ["options" => ["min_range" => 0, "max_range" => 10]]);
        if ($n2_valida === false) {
            $erros[] = "N2 inválida. Digite um número entre 0 e 10.";
        } else {
            $n2 = $n2_valida;
        }
    }

    if (count($erros) === 0) {
        $media = ($n1 + $n2) / 2;
        if ($media >= 7) {
            $situacao = "Aprovado";
        } elseif ($media >= 4) {
            $situacao = "Em Recuperação";
        } else {
            $situacao = "Reprovado";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Situação do Aluno</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erro { color: red; background-color: #ffe8e8; border: 1px solid red; padding: 10px; margin-bottom: 15px; }
        .resultado { color: #003300; background-color: #e8ffe8; border: 1px solid #003300; padding: 10px; margin-bottom: 15px; }
        div { margin-bottom: 10px; }
        label { display: inline-block; width: 90px; }
    </style>
</head>
<body>

    <h2>Verificador de Situação do Aluno</h2>

    <?php if (count($erros) > 0): ?>
        <div class="erro"><ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= $erro ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <?php if ($media !== null): ?>
        <div class="resultado">
            Média: <strong><?= number_format($media, 2, ',', '.') ?></strong><br>
            Situação: <strong><?= $situacao ?></strong>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="n1">Nota 1:</label>
            <input type="text" id="n1" name="n1" value="<?= htmlspecialchars($n1) ?>">
        </div>
        <div>
            <label for="n2">Nota 2:</label>
            <input type="text" id="n2" name="n2" value="<?= htmlspecialchars($n2) ?>">
        </div>
        <div>
            <input type="submit" value="Verificar">
        </div>
    </form>

</body>
</html>
