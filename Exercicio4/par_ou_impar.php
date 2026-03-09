<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$numero = "";
$resultado = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero_input = $_POST['numero'] ?? '';

    if ($numero_input === '' || !isset($numero_input)) {
        $erros[] = "O campo número é obrigatório.";
    } else {
        $numero_valido = filter_var(trim($numero_input), FILTER_VALIDATE_INT);
        if ($numero_valido === false) {
            $erros[] = "Digite um número inteiro válido.";
        } else {
            $numero = $numero_valido;
            $resultado = ($numero % 2 === 0)
                ? "O número $numero é PAR."
                : "O número $numero é ÍMPAR.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Par ou Ímpar</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erro { color: red; background-color: #ffe8e8; border: 1px solid red; padding: 10px; margin-bottom: 15px; }
        .resultado { color: #003366; background-color: #e8efff; border: 1px solid #003366; padding: 10px; margin-bottom: 15px; }
        div { margin-bottom: 10px; }
        label { display: inline-block; width: 140px; }
    </style>
</head>
<body>

    <h2>Verificador Par ou Ímpar</h2>

    <?php if (count($erros) > 0): ?>
        <div class="erro"><ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= $erro ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <?php if (!empty($resultado)): ?>
        <div class="resultado"><?= $resultado ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="numero">Digite um número:</label>
            <input type="text" id="numero" name="numero" value="<?= htmlspecialchars($numero) ?>">
        </div>
        <div>
            <input type="submit" value="Verificar">
        </div>
    </form>

</body>
</html>
