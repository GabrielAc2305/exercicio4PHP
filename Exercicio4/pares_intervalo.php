<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$inicio = $fim = "";
$pares = [];
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inicio_input = $_POST['inicio'] ?? '';
    $fim_input = $_POST['fim'] ?? '';

    if ($inicio_input === '' || !isset($inicio_input)) {
        $erros[] = "O número inicial é obrigatório.";
    } else {
        $inicio_valido = filter_var(trim($inicio_input), FILTER_VALIDATE_INT);
        if ($inicio_valido === false) {
            $erros[] = "Digite um número inteiro válido para o início.";
        } else {
            $inicio = $inicio_valido;
        }
    }

    if ($fim_input === '' || !isset($fim_input)) {
        $erros[] = "O número final é obrigatório.";
    } else {
        $fim_valido = filter_var(trim($fim_input), FILTER_VALIDATE_INT);
        if ($fim_valido === false) {
            $erros[] = "Digite um número inteiro válido para o fim.";
        } else {
            $fim = $fim_valido;
        }
    }

    if (count($erros) === 0) {
        if ($inicio > $fim) {
            $erros[] = "O número inicial deve ser menor ou igual ao número final.";
        } else {
            for ($i = $inicio; $i <= $fim; $i++) {
                if ($i % 2 === 0) {
                    $pares[] = $i;
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pares entre Intervalo</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erro { color: red; background-color: #ffe8e8; border: 1px solid red; padding: 10px; margin-bottom: 15px; }
        .resultado { color: #003366; background-color: #e8efff; border: 1px solid #003366; padding: 10px; margin-bottom: 15px; }
        div { margin-bottom: 10px; }
        label { display: inline-block; width: 130px; }
    </style>
</head>
<body>

    <h2>Pares entre Intervalo</h2>

    <?php if (count($erros) > 0): ?>
        <div class="erro"><ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= $erro ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <?php if (!empty($pares)): ?>
        <div class="resultado">
            Pares entre <?= $inicio ?> e <?= $fim ?>: <strong><?= implode(', ', $pares) ?></strong>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="inicio">Número inicial:</label>
            <input type="text" id="inicio" name="inicio" value="<?= htmlspecialchars($inicio) ?>">
        </div>
        <div>
            <label for="fim">Número final:</label>
            <input type="text" id="fim" name="fim" value="<?= htmlspecialchars($fim) ?>">
        </div>
        <div>
            <input type="submit" value="Listar Pares">
        </div>
    </form>

</body>
</html>
