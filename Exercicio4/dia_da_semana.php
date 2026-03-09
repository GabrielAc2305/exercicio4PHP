<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$dia = "";
$descricao = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dia_input = $_POST['dia'] ?? '';

    if ($dia_input === '' || !isset($dia_input)) {
        $erros[] = "Escolha um número entre 1 e 7.";
    } else {
        $dia_valido = filter_var($dia_input, FILTER_VALIDATE_INT);
        if ($dia_valido === false) {
            $erros[] = "Digite um número inteiro válido (1 a 7).";
        } else {
            $dia = $dia_valido;
            switch ($dia) {
                case 1:
                    $descricao = "1 - Domingo";
                    break;
                case 2:
                    $descricao = "2 - Segunda-feira";
                    break;
                case 3:
                    $descricao = "3 - Terça-feira";
                    break;
                case 4:
                    $descricao = "4 - Quarta-feira";
                    break;
                case 5:
                    $descricao = "5 - Quinta-feira";
                    break;
                case 6:
                    $descricao = "6 - Sexta-feira";
                    break;
                case 7:
                    $descricao = "7 - Sábado";
                    break;
                default:
                    $descricao = "Número inválido. Use 1 a 7.";
                    break;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dia da Semana</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erro { color: red; background-color: #ffe8e8; border: 1px solid red; padding: 10px; margin-bottom: 15px; }
        .resultado { color: #003366; background-color: #e8efff; border: 1px solid #003366; padding: 10px; margin-bottom: 15px; }
        div { margin-bottom: 10px; }
        label { display: inline-block; width: 130px; }
    </style>
</head>
<body>

    <h2>Dia da Semana</h2>

    <?php if (count($erros) > 0): ?>
        <div class="erro"><ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= $erro ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <?php if ($descricao !== ""): ?>
        <div class="resultado"><?= $descricao ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <label for="dia">Número do dia:</label>
            <select id="dia" name="dia">
                <option value="">-- selecione --</option>
                <?php for ($i = 1; $i <= 7; $i++): ?>
                    <option value="<?= $i ?>" <?= ($dia == $i ? 'selected' : '') ?>><?= $i ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div>
            <input type="submit" value="Verificar">
        </div>
    </form>

</body>
</html>
