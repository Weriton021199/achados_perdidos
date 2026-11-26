<?php
include "conexao.php";

$mensagem = "";

if (isset($_POST['cadastrar'])) {
    $nome = trim($_POST['nome_objeto'] ?? "");
    $data = $_POST['data_perdido'] ?? "";

    if ($nome !== "" && $data !== "") {
        $stmt = $conn->prepare(
            "INSERT INTO objetos (nome_objeto, data_perdido) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $nome, $data);

        if ($stmt->execute()) {
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                $info = getimagesize($_FILES['foto']['tmp_name']);

                $tipos = [
                    IMAGETYPE_JPEG => 'jpg',
                    IMAGETYPE_PNG => 'png',
                    IMAGETYPE_WEBP => 'webp'
                ];

                if ($info && isset($tipos[$info[2]])) {
                    $ext = $tipos[$info[2]];
                    $arquivo = "uploads/" . md5($nome . $data) . "." . $ext;
                    move_uploaded_file($_FILES['foto']['tmp_name'], $arquivo);
                }
            }

            header("Location: index.php");
            exit;
        } else {
            $mensagem = "Erro ao cadastrar objeto.";
        }
    } else {
        $mensagem = "Preencha todos os campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar objeto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="form-box">
        <h1>Cadastrar objeto</h1>
        <p class="subtitle">Preencha as informações do objeto perdido.</p>

        <?php if ($mensagem): ?>
            <div class="error"><?= htmlspecialchars($mensagem) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <label>Nome do objeto</label>
            <input type="text" name="nome_objeto" placeholder="Ex: Carteira, chave, celular" required>

            <label>Data em que foi perdido</label>
            <input type="date" name="data_perdido" required>

            <label>Foto do objeto (opcional)</label>
            <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">

            <button class="btn" type="submit" name="cadastrar">Cadastrar objeto</button>
            <a href="index.php" class="btn btn-secondary">Voltar</a>

        </form>
    </div>
</div>

</body>
</html>