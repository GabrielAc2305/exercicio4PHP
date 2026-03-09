<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$base = $altura = "";
$area = $perimetro = null;
erros: $erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $base_input = $_POST['base'] ?? '';
    $altura_input = $_POST['altura'] ?? '';

    if ($base_input === '' || !isset($base_input)) {
        $erros[] = "A base do retângulo é obrigatória.";
    } else {
        $base_valida = filter_var(str_replace(',', '.', trim($base_input)), FILTER_VALIDATE_FLOAT);
        if ($base_valida === false || $base_valida <= 0) {
            $erros[] = "Digite uma base válida (maior que 0).";
        } else {
            $base = $base_valida;
        }
    }

    if ($altura_input === '' || !isset($altura_input)) {
        $erros[] = "A altura do retângulo é obrigatória.";
    } else {
        $altura_valida = filter_var(str_replace(',', '.', trim($altura_input)), FILTER_VALIDATE_FLOAT);
        if ($altura_valida === false || $altura_valida <= 0) {
            $erros[] = "Digite uma altura válida (maior que 0).";
        } else {
            $altura = $altura_valida;
        }
    }

    if (count($erros) === 0) {
        $area = $base * $altura;
        $perimetro = 2 * ($base + $altura);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Área e Perímetro do Retângulo</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erro { color: red; background-color: #ffe8e8; border: 1px solid red; padding: 10px; margin-bottom: 15px; }
        .resultado { color: #003300; background-color: #e8ffe8; border: 1px solid #003300; padding: 10px; margin-bottom: 15px; }
        div { margin-bottom: 10px; }
        label { display: inline-block; width: 150px; }
    </style>
</head>
<body>

    <h2>Calculadora de Área e Perímetro</h2>

    <?php if (count($erros) > 0): ?>
        <div class="erro"><ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= $erro ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <?php if ($area !== null && $perimetro !== null): ?>
        <div class="resultado">
            Área: <strong><?= number_format($area, 2, ',', '.') ?> m²</strong><br>
            Perímetro: <strong><?= number_format($perimetro, 2, ',', '.') ?> m</strong>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="base">Base (m):</label>
            <input type="text" id="base" name="base" value="<?= htmlspecialchars($base) ?>">
        </div>
        <div>
            <label for="altura">Altura (m):</label>
            <input type="text" id="altura" name="altura" value="<?= htmlspecialchars($altura) ?>">
        </div>
        <div>
            <input type="submit" value="Calcular">
        </div>
    </form>

</body>
</html>
