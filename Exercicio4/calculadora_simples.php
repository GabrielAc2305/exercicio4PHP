<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$n1 = $n2 = $operacao = "";
$resultado = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n1_input = $_POST['n1'] ?? '';
    $n2_input = $_POST['n2'] ?? '';
    $operacao = $_POST['operacao'] ?? '';

    if ($n1_input === '' || !isset($n1_input)) {
        $erros[] = "Digite um valor para N1.";
    } else {
        $n1_valido = filter_var(str_replace(',', '.', trim($n1_input)), FILTER_VALIDATE_FLOAT);
        if ($n1_valido === false) {
            $erros[] = "N1 inválido.";
        } else {
            $n1 = $n1_valido;
        }
    }

    if ($n2_input === '' || !isset($n2_input)) {
        $erros[] = "Digite um valor para N2.";
    } else {
        $n2_valido = filter_var(str_replace(',', '.', trim($n2_input)), FILTER_VALIDATE_FLOAT);
        if ($n2_valido === false) {
            $erros[] = "N2 inválido.";
        } else {
            $n2 = $n2_valido;
        }
    }

    if (empty($operacao)) {
        $erros[] = "Escolha uma operação.";
    }

    if (count($erros) === 0) {
        switch ($operacao) {
            case 'somar':
                $resultado = $n1 + $n2;
                break;
            case 'subtrair':
                $resultado = $n1 - $n2;
                break;
            case 'multiplicar':
                $resultado = $n1 * $n2;
                break;
            case 'dividir':
                if ($n2 == 0) {
                    $erros[] = "Divisão por zero não é permitida.";
                } else {
                    $resultado = $n1 / $n2;
                }
                break;
            default:
                $erros[] = "Operação inválida.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora Simples</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erro { color: red; background-color: #ffe8e8; border: 1px solid red; padding: 10px; margin-bottom: 15px; }
        .resultado { color: #003366; background-color: #e8efff; border: 1px solid #003366; padding: 10px; margin-bottom: 15px; }
        div { margin-bottom: 10px; }
        label { display: inline-block; width: 100px; }
    </style>
</head>
<body>

    <h2>Calculadora de Operações</h2>

    <?php if (count($erros) > 0): ?>
        <div class="erro"><ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= $erro ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <?php if ($resultado !== null && count($erros) === 0): ?>
        <div class="resultado">
            Resultado: <strong><?= $resultado ?></strong>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="n1">N1:</label>
            <input type="text" id="n1" name="n1" value="<?= htmlspecialchars($n1) ?>">
        </div>
        <div>
            <label for="n2">N2:</label>
            <input type="text" id="n2" name="n2" value="<?= htmlspecialchars($n2) ?>">
        </div>
        <div>
            <label for="operacao">Operação:</label>
            <select id="operacao" name="operacao">
                <option value="">-- selecione --</option>
                <option value="somar" <?= $operacao === 'somar' ? 'selected' : '' ?>>Somar</option>
                <option value="subtrair" <?= $operacao === 'subtrair' ? 'selected' : '' ?>>Subtrair</option>
                <option value="multiplicar" <?= $operacao === 'multiplicar' ? 'selected' : '' ?>>Multiplicar</option>
                <option value="dividir" <?= $operacao === 'dividir' ? 'selected' : '' ?>>Dividir</option>
            </select>
        </div>
        <div>
            <input type="submit" value="Calcular">
        </div>
    </form>

</body>
</html>
