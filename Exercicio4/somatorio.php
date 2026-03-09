<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$n = "";
$resultado = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n_input = $_POST['n'] ?? '';

    if ($n_input === '' || !isset($n_input)) {
        $erros[] = "O campo número é obrigatório.";
    } else {
        $n_valido = filter_var(trim($n_input), FILTER_VALIDATE_INT);
        if ($n_valido === false || $n_valido <= 0) {
            $erros[] = "Digite um número inteiro positivo.";
        } else {
            $n = $n_valido;
            $resultado = 0;
            for ($i = 1; $i <= $n; $i++) {
                $resultado += $i;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Somatório de 1 a N</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erro { color: red; background-color: #ffe8e8; border: 1px solid red; padding: 10px; margin-bottom: 15px; }
        .resultado { color: #003366; background-color: #e8efff; border: 1px solid #003366; padding: 10px; margin-bottom: 15px; }
        div { margin-bottom: 10px; }
        label { display: inline-block; width: 150px; }
    </style>
</head>
<body>

    <h2>Somatório de 1 a N</h2>

    <?php if (count($erros) > 0): ?>
        <div class="erro"><ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= $erro ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <?php if ($resultado !== null): ?>
        <div class="resultado">A soma dos números de 1 a <?= $n ?> é <strong><?= $resultado ?></strong></div>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="n">Número (N):</label>
            <input type="text" id="n" name="n" value="<?= htmlspecialchars($n) ?>">
        </div>
        <div>
            <input type="submit" value="Calcular Somatório">
        </div>
    </form>

</body>
</html>
