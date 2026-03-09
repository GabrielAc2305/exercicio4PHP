<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$reais = $cotacao = "";
$valor_dolar = null;
erros: $erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Leitura e validação
    $reais_input = $_POST['reais'] ?? '';
    $cotacao_input = $_POST['cotacao'] ?? '';

    if ($reais_input === '' || !isset($reais_input)) {
        $erros[] = "O valor em Reais é obrigatório.";
    } else {
        $reais_filtrado = filter_var(str_replace(',', '.', trim($reais_input)), FILTER_VALIDATE_FLOAT);
        if ($reais_filtrado === false || $reais_filtrado < 0) {
            $erros[] = "Digite um valor em Reais válido.";
        } else {
            $reais = $reais_filtrado;
        }
    }

    if ($cotacao_input === '' || !isset($cotacao_input)) {
        $erros[] = "A cotação do Dólar é obrigatória.";
    } else {
        $cotacao_filtrada = filter_var(str_replace(',', '.', trim($cotacao_input)), FILTER_VALIDATE_FLOAT);
        if ($cotacao_filtrada === false || $cotacao_filtrada <= 0) {
            $erros[] = "Digite uma cotação válida (maior que zero).";
        } else {
            $cotacao = $cotacao_filtrada;
        }
    }

    // Cálculo
    if (count($erros) === 0) {
        $valor_dolar = $reais / $cotacao;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Conversor de Moedas (R$ -> US$)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erro { color: red; background-color: #ffe8e8; border: 1px solid red; padding: 10px; margin-bottom: 15px; }
        .resultado { color: #004a99; background-color: #e8f0ff; border: 1px solid #004a99; padding: 10px; margin-bottom: 15px; }
        div { margin-bottom: 10px; }
        label { display: inline-block; width: 180px; }
        input[type="text"] { width: 120px; }
    </style>
</head>
<body>

    <h2>Conversor de Moedas</h2>
    <p>Converta R$ para US$ usando a cotação do dia.</p>

    <?php if (count($erros) > 0): ?>
        <div class="erro"><ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= $erro ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <?php if ($valor_dolar !== null): ?>
        <div class="resultado">
            <?= "R$ " . number_format($reais, 2, ',', '.') ?> equivalem a
            <strong><?= "US$ " . number_format($valor_dolar, 2, ',', '.') ?></strong> (cotação: <?= number_format($cotacao, 4, ',', '.') ?>).
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="reais">Valor em Reais (R$):</label>
            <input type="text" id="reais" name="reais" value="<?= htmlspecialchars($reais) ?>">
        </div>
        <div>
            <label for="cotacao">Cotação do Dólar (R$):</label>
            <input type="text" id="cotacao" name="cotacao" value="<?= htmlspecialchars($cotacao) ?>">
        </div>
        <div>
            <input type="submit" value="Converter">
        </div>
    </form>

</body>
</html>
