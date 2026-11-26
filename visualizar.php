<?php
include "conexao.php";

$nome = $_GET['nome'] ?? '';
$data = $_GET['data'] ?? '';

$stmt = $conn->prepare(
    "SELECT * FROM objetos WHERE nome_objeto=? AND data_perdido=?"
);
$stmt->bind_param("ss", $nome, $data);
$stmt->execute();
$obj = $stmt->get_result()->fetch_assoc();

if (!$obj) {
    die("Objeto não encontrado.");
}

$foto = false;
foreach (['jpg', 'png', 'webp'] as $ext) {
    $caminho = "uploads/" . md5($nome . $data) . "." . $ext;
    if (file_exists($caminho)) {
        $foto = $caminho;
        break;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Visualizar objeto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Detalhes do objeto</h1>
    <p class="subtitle">Visualização completa do registro.</p>

    <div class="detalhes">
        <p><strong>Nome do objeto:</strong>
            <?= htmlspecialchars($obj['nome_objeto']) ?>
        </p>

        <p><strong>Data em que foi perdido:</strong>
            <?= date('d/m/Y', strtotime($obj['data_perdido'])) ?>
        </p>

        <p><strong>Foto do objeto:</strong></p>

        <?php if ($foto): ?>
            <img class="foto-grande" src="<?= htmlspecialchars($foto) ?>" alt="Foto do objeto">
        <?php else: ?>
            <p>Este objeto não possui foto anexada.</p>
        <?php endif; ?>
    </div>

    <a href="index.php" class="btn btn-secondary">Voltar</a>

    <a class="btn"
       href="editar.php?nome=<?= urlencode($nome) ?>&data=<?= urlencode($data) ?>">
        Editar
    </a>

</div>

</body>
</html>