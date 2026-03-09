<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---
$itens_selecionados = [];
$erros = [];

$itens = [
    'Arroz',
    'Feijão',
    'Leite',
    'Ovos',
    'Macarrão',
    'Açúcar'
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $itens_selecionados = $_POST['itens'] ?? [];

    if (empty($itens_selecionados)) {
        $erros[] = "Selecione pelo menos um item.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Compras</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erro { color: red; background-color: #ffe8e8; border: 1px solid red; padding: 10px; margin-bottom: 15px; }
        .resultado { color: #003366; background-color: #e8efff; border: 1px solid #003366; padding: 10px; margin-bottom: 15px; }
        div { margin-bottom: 10px; }
        label { display: block; }
    </style>
</head>
<body>

    <h2>Lista de Compras</h2>

    <?php if (count($erros) > 0): ?>
        <div class="erro"><ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= $erro ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <?php if (!empty($itens_selecionados) && count($erros) === 0): ?>
        <div class="resultado">
            <p>Itens selecionados:</p>
            <ul>
                <?php foreach ($itens_selecionados as $item): ?>
                    <li><?= htmlspecialchars($item) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <?php foreach ($itens as $item): ?>
            <div>
                <label>
                    <input type="checkbox" name="itens[]" value="<?= htmlspecialchars($item) ?>" <?= in_array($item, $itens_selecionados) ? 'checked' : '' ?>>
                    <?= htmlspecialchars($item) ?>
                </label>
            </div>
        <?php endforeach; ?>
        <div>
            <input type="submit" value="Enviar">
        </div>
    </form>

</body>
</html>
