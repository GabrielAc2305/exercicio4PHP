<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$mes = "";
$descricao = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mes_input = $_POST['mes'] ?? '';

    if ($mes_input === '' || !isset($mes_input)) {
        $erros[] = "Escolha um número de mês (1 a 12).";
    } else {
        $mes_valido = filter_var($mes_input, FILTER_VALIDATE_INT);
        if ($mes_valido === false) {
            $erros[] = "Digite um número inteiro válido.";
        } else {
            $mes = $mes_valido;
            switch ($mes) {
                case 1:
                    $descricao = "1 - Janeiro";
                    break;
                case 2:
                    $descricao = "2 - Fevereiro";
                    break;
                case 3:
                    $descricao = "3 - Março";
                    break;
                case 4:
                    $descricao = "4 - Abril";
                    break;
                case 5:
                    $descricao = "5 - Maio";
                    break;
                case 6:
                    $descricao = "6 - Junho";
                    break;
                case 7:
                    $descricao = "7 - Julho";
                    break;
                case 8:
                    $descricao = "8 - Agosto";
                    break;
                case 9:
                    $descricao = "9 - Setembro";
                    break;
                case 10:
                    $descricao = "10 - Outubro";
                    break;
                case 11:
                    $descricao = "11 - Novembro";
                    break;
                case 12:
                    $descricao = "12 - Dezembro";
                    break;
                default:
                    $descricao = "Número de mês inválido.";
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
    <title>Mês por Extenso</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erro { color: red; background-color: #ffe8e8; border: 1px solid red; padding: 10px; margin-bottom: 15px; }
        .resultado { color: #003366; background-color: #e8efff; border: 1px solid #003366; padding: 10px; margin-bottom: 15px; }
        div { margin-bottom: 10px; }
        label { display: inline-block; width: 120px; }
    </style>
</head>
<body>

    <h2>Mês por Extenso</h2>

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
            <label for="mes">Número do mês:</label>
            <select id="mes" name="mes">
                <option value="">-- selecione --</option>
                <?php for ($i = 1; $i <= 12; $i++): ?>
                    <option value="<?= $i ?>" <?= ($mes == $i ? 'selected' : '') ?>><?= $i ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div>
            <input type="submit" value="Verificar">
        </div>
    </form>

</body>
</html>
