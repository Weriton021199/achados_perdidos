
<?php
include "conexao.php";

$procura = $_GET['procura'] ?? '';

if ($procura != '') {
    $stmt = $conn->prepare(
        "SELECT * FROM objetos
         WHERE nome_objeto LIKE ?
         ORDER BY data_perdido DESC"
    );

    $termo = "%" . $procura . "%";
    $stmt->bind_param("s", $termo);
    $stmt->execute();
    $result = $stmt->get_result();

} else {
    $result = $conn->query(
        "SELECT * FROM objetos ORDER BY data_perdido DESC"
    );
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Achados e Perdidos</title>
 <link rel="icon" href="image.ico" type="image.ico">
<style>
body {
    font-family: Arial;
    background: #f0f2f5;
    padding: 30px;
}
.container {
    max-width: 1000px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
}
h1 { color: #234c7c; }

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th, td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: center;
}
th {
    background: #234c7c;
    color: white;
}
a, button {
    padding: 8px 12px;
    text-decoration: none;
    color: white;
    background: #2878be;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
.excluir {
    background: #c0392b;
}
img {
    width: 70px;
    height: 70px;
    object-fit: cover;
}

/* Pesquisa */
.form-pesquisa {
    margin-top: 20px;
    margin-bottom: 20px;
}
.form-pesquisa input {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    width: 250px;
}
.form-pesquisa button {
    margin-left: 5px;
}
</style>
</head>

<body>
<div class="container">

<h1>Achados e Perdidos</h1>

<a href="cadastrar.php">+ Cadastrar objeto</a>

<!-- CAMPO DE PROCURA -->
<form method="GET" action="index.php" class="form-pesquisa">
    <input type="text"
           name="procura"
           placeholder="Procure pelo nome do objeto..."
           value="<?= htmlspecialchars($procura) ?>">

    <button type="submit">Procurar</button>

    <a href="index.php">Limpar</a>
</form>

<table>
<tr>
    <th>Nome do objeto</th>
    <th>Data perdido</th>
    <th>Foto</th>
    <th>Visualizar</th>
    <th>Editar</th>
    <th>Excluir</th>
</tr>

<?php while ($obj = $result->fetch_assoc()): ?>

<tr>
    <td><?= htmlspecialchars($obj['nome_objeto']) ?></td>

    <td>
        <?= date('d/m/Y', strtotime($obj['data_perdido'])) ?>
    </td>

    <td>
        <?php
        $foto = null;
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $arquivo = "uploads/" . md5(
                $obj['nome_objeto'] . $obj['data_perdido']
            ) . "." . $ext;

            if (file_exists($arquivo)) {
                $foto = $arquivo;
                break;
            }
        }
        ?>

        <?php if ($foto): ?>
            <img src="<?= htmlspecialchars($foto) ?>" alt="Foto">
        <?php else: ?>
            Sem foto
        <?php endif; ?>
    </td>

    <td>
        <a href="visualizar.php?nome=<?= urlencode($obj['nome_objeto']) ?>&data=<?= urlencode($obj['data_perdido']) ?>">
            Visualizar
        </a>
    </td>

    <td>
        <a href="editar.php?nome=<?= urlencode($obj['nome_objeto']) ?>&data=<?= urlencode($obj['data_perdido']) ?>">
            Editar
        </a>
    </td>

<td>
    <form method="POST" action="excluir.php"
          onsubmit="return confirm('Deseja realmente excluir este objeto?')">

        <input type="hidden" name="nome_objeto"
               value="<?= htmlspecialchars($obj['nome_objeto'], ENT_QUOTES, 'UTF-8') ?>">

        <input type="hidden" name="data_perdido"
               value="<?= htmlspecialchars($obj['data_perdido'], ENT_QUOTES, 'UTF-8') ?>">

        <button type="submit" class="excluir">
            Excluir
        </button>

    </form>
</td>
</tr>

<?php endwhile; ?>

</table>
</div>
</body>
</html>
