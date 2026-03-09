<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$numeros = array_fill(0, 5, "");
$maior = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numeros_postados = $_POST['numeros'] ?? [];

    $valores = [];
    foreach ($numeros_postados as $index => $valor) {
        $valor_trim = trim($valor);
        if ($valor_trim === '') {
            $erros[] = "O número " . ($index + 1) . " é obrigatório.";
            $numeros[$index] = '';
            continue;
        }

        $numero_filtrado = filter_var(str_replace(',', '.', $valor_trim), FILTER_VALIDATE_FLOAT);
        if ($numero_filtrado === false) {
            $erros[] = "O número " . ($index + 1) . " é inválido.";
            $numeros[$index] = htmlspecialchars($valor_trim);
        } else {
            $valores[] = $numero_filtrado;
            $numeros[$index] = $numero_filtrado;
        }
    }

    if (count($erros) === 0 && count($valores) === 5) {
        $maior = $valores[0];
        foreach ($valores as $valor) {
            if ($valor > $maior) {
                $maior = $valor;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Maior Valor</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erro { color: red; background-color: #ffe8e8; border: 1px solid red; padding: 10px; margin-bottom: 15px; }
        .resultado { color: #003366; background-color: #e8efff; border: 1px solid #003366; padding: 10px; margin-bottom: 15px; }
        div { margin-bottom: 10px; }
        label { display: inline-block; width: 120px; }
    </style>
</head>
<body>

    <h2>Encontrar o Maior Valor</h2>

    <?php if (count($erros) > 0): ?>
        <div class="erro"><ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= $erro ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <?php if ($maior !== null): ?>
        <div class="resultado">O maior número digitado foi: <strong><?= $maior ?></strong></div>
    <?php endif; ?>

    <form method="post" action="">
        <?php for ($i = 0; $i < 5; $i++): ?>
            <div>
                <label for="numero<?= $i + 1 ?>">Número <?= $i + 1 ?>:</label>
                <input type="text" id="numero<?= $i + 1 ?>" name="numeros[]" value="<?= htmlspecialchars($numeros[$i]) ?>">
            </div>
        <?php endfor; ?>
        <div>
            <input type="submit" value="Encontrar Maior">
        </div>
    </form>

</body>
</html>
