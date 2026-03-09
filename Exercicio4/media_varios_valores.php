<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$notas = array_fill(0, 5, "");
$media = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $notas_postadas = $_POST['notas'] ?? [];

    $notas_validas = [];
    foreach ($notas_postadas as $index => $valor) {
        $valor_trim = trim($valor);
        if ($valor_trim === '') {
            $erros[] = "A nota " . ($index + 1) . " é obrigatória.";
            $notas[$index] = '';
            continue;
        }

        $nota_filtrada = filter_var(str_replace(',', '.', $valor_trim), FILTER_VALIDATE_FLOAT, ["options" => ["min_range" => 0, "max_range" => 10]]);
        if ($nota_filtrada === false) {
            $erros[] = "Nota " . ($index + 1) . " inválida. Use um número entre 0 e 10.";
            $notas[$index] = htmlspecialchars($valor_trim);
        } else {
            $notas_validas[] = $nota_filtrada;
            $notas[$index] = $nota_filtrada;
        }
    }

    if (count($erros) === 0 && count($notas_validas) === 5) {
        $media = array_sum($notas_validas) / count($notas_validas);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Média de Vários Valores</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erro { color: red; background-color: #ffe8e8; border: 1px solid red; padding: 10px; margin-bottom: 15px; }
        .resultado { color: #003366; background-color: #e8efff; border: 1px solid #003366; padding: 10px; margin-bottom: 15px; }
        div { margin-bottom: 10px; }
        label { display: inline-block; width: 100px; }
    </style>
</head>
<body>

    <h2>Média de 5 Valores</h2>

    <?php if (count($erros) > 0): ?>
        <div class="erro"><ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= $erro ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <?php if ($media !== null): ?>
        <div class="resultado">A média das notas é: <strong><?= number_format($media, 2, ',', '.') ?></strong></div>
    <?php endif; ?>

    <form method="post" action="">
        <?php for ($i = 0; $i < 5; $i++): ?>
            <div>
                <label for="nota<?= $i + 1 ?>">Nota <?= $i + 1 ?>:</label>
                <input type="text" id="nota<?= $i + 1 ?>" name="notas[]" value="<?= htmlspecialchars($notas[$i]) ?>">
            </div>
        <?php endfor; ?>
        <div>
            <input type="submit" value="Calcular Média">
        </div>
    </form>

</body>
</html>
