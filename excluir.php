
<?php
include "conexao.php";

// Exclusão somente por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$nome = $_POST['nome_objeto'] ?? '';
$data = $_POST['data_perdido'] ?? '';

if ($nome !== '' && $data !== '') {

    $stmt = $conn->prepare(
        "DELETE FROM objetos
         WHERE nome_objeto = ? AND data_perdido = ?"
    );

    $stmt->bind_param("ss", $nome, $data);

    if ($stmt->execute()) {

        // Excluir foto correspondente
        if ($stmt->affected_rows > 0) {
            foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {

                $foto = "uploads/" . md5($nome . $data) . "." . $ext;

                if (file_exists($foto)) {
                    unlink($foto);
                }
            }
        }

    } else {
        die("Erro ao excluir objeto: " . $stmt->error);
    }

    $stmt->close();
}

header("Location: index.php");
exit;
?>
