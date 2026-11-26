<?php
include "conexao.php";

$nomeAntigo = $_POST['nome_antigo'] ?? $_GET['nome'] ?? '';
$dataAntiga = $_POST['data_antiga'] ?? $_GET['data'] ?? '';

$stmt = $conn->prepare(
    "SELECT * FROM objetos WHERE nome_objeto=? AND data_perdido=?"
);
$stmt->bind_param("ss", $nomeAntigo, $dataAntiga);
$stmt->execute();
$obj = $stmt->get_result()->fetch_assoc();

if (!$obj) {
    die("Objeto não encontrado.");
}

$erro = "";

if (isset($_POST['salvar'])) {
    $nomeNovo = trim($_POST['nome_objeto'] ?? "");
    $dataNova = $_POST['data_perdido'] ?? "";

    if ($nomeNovo && $dataNova) {
        $stmt = $conn->prepare(
            "UPDATE objetos
             SET nome_objeto=?, data_perdido=?
             WHERE nome_objeto=? AND data_perdido=?"
        );
        $stmt->bind_param("ssss", $nomeNovo, $dataNova, $nomeAntigo, $dataAntiga);

        if ($stmt->execute()) {

            // Localiza e renomeia a foto antiga
            $fotoAntiga = null;
            foreach (['jpg', 'png', 'webp'] as $ext) {
                $arquivo = "uploads/" . md5($nomeAntigo . $dataAntiga) . "." . $ext;
                if (file_exists($arquivo)) {
                    $fotoAntiga = $arquivo;
                    break;
                }
            }

            if ($fotoAntiga) {
                $novaFoto = "uploads/" . md5($nomeNovo . $dataNova) . "." . pathinfo($fotoAntiga, PATHINFO_EXTENSION);

                if ($fotoAntiga !== $novaFoto) {
                    rename($fotoAntiga, $novaFoto);
                }
            }

            // Se enviou outra foto, substituir a existente
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                $info = getimagesize($_FILES['foto']['tmp_name']);

                $tipos = [
                    IMAGETYPE_JPEG => 'jpg',
                    IMAGETYPE_PNG => 'png',
                    IMAGETYPE_WEBP => 'webp'
                ];

                if ($info && isset($tipos[$info[2]])) {
                    $ext = $tipos[$info[2]];

                    // Apaga imagem antiga com qualquer extensão
                    foreach (['jpg', 'png', 'webp'] as $oldExt) {
                        $oldFile = "uploads/" . md5($nomeNovo . $dataNova) . "." . $oldExt;
                        if (file_exists($oldFile)) {
                            unlink($oldFile);
                        }
                    }

                    $destino = "uploads/" . md5($nomeNovo . $dataNova) . "." . $ext;
                    move_uploaded_file($_FILES['foto']['tmp_name'], $destino);
                }
            }

            header("Location: index.php");
            exit;
        } else {
            $erro = "Erro ao atualizar.";
        }
    } else {
        $nomeNovo = $obj['nome_objeto'];
        $dataNova = $obj['data_perdido'];
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar objeto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="form-box">
        <h1>Editar objeto</h1>
        <p class="subtitle">Atualize as informações cadastradas.</p>

        <?php if ($erro): ?>
            <div class="error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <input type="hidden" name="nome_antigo"
                value="<?= htmlspecialchars($nomeAntigo) ?>">

            <input type="hidden" name="data_antiga"
                value="<?= htmlspecialchars($dataAntiga) ?>">

            <label>Nome do objeto</label>
            <input type="text" name="nome_objeto"
                value="<?= htmlspecialchars($nomeNovo) ?>" required>

            <label>Data em que foi perdido</label>
            <input type="date" name="data_perdido"
                value="<?= htmlspecialchars($dataNova) ?>" required>

            <label>Alterar foto (opcional)</label>
            <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">

            <button type="submit" name="salvar" class="btn">Salvar alterações</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

</body>
</html>