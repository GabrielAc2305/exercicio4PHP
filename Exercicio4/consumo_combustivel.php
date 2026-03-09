<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$distancia = "";
$litros = "";
$consumo = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $distancia_input = $_POST['distancia'] ?? '';
    $litros_input = $_POST['litros'] ?? '';

    if ($distancia_input === '' || !isset($distancia_input)) {
        $erros[] = "A distância percorrida é obrigatória.";
    } else {
        $distancia_valida = filter_var(str_replace(',', '.', trim($distancia_input)), FILTER_VALIDATE_FLOAT);
        if ($distancia_valida === false || $distancia_valida <= 0) {
            $erros[] = "Digite uma distância válida (maior que 0).";
        } else {
            $distancia = $distancia_valida;
        }
    }

    if ($litros_input === '' || !isset($litros_input)) {
        $erros[] = "A quantidade de combustível é obrigatória.";
    } else {
        $litros_valido = filter_var(str_replace(',', '.', trim($litros_input)), FILTER_VALIDATE_FLOAT);
        if ($litros_valido === false || $litros_valido <= 0) {
            $erros[] = "Digite um valor de litros válido (maior que 0).";
        } else {
            $litros = $litros_valido;
        }
    }

    if (count($erros) === 0) {
        $consumo = $distancia / $litros;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consumo de Combustível</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erro { color: red; background-color: #ffe8e8; border: 1px solid red; padding: 10px; margin-bottom: 15px; }
        .resultado { color: #003366; background-color: #e8efff; border: 1px solid #003366; padding: 10px; margin-bottom: 15px; }
        div { margin-bottom: 10px; }
        label { display: inline-block; width: 250px; }
    </style>
</head>
<body>

    <h2>Calculadora de Consumo de Combustível</h2>

    <?php if (count($erros) > 0): ?>
        <div class="erro"><ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= $erro ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <?php if ($consumo !== null): ?>
        <div class="resultado">
            Consumo médio: <strong><?= number_format($consumo, 2, ',', '.') ?> Km/L</strong>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="distancia">Distância percorrida (Km):</label>
            <input type="text" id="distancia" name="distancia" value="<?= htmlspecialchars($distancia) ?>">
        </div>
        <div>
            <label for="litros">Combustível gasto (litros):</label>
            <input type="text" id="litros" name="litros" value="<?= htmlspecialchars($litros) ?>">
        </div>
        <div>
            <input type="submit" value="Calcular Consumo">
        </div>
    </form>

</body>
</html>
