<?php
include 'conexao.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $usuario = $conn->query("SELECT * FROM usuarios WHERE id = $id")->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $conn->real_escape_string($_POST['nome']);
    $email = $conn->real_escape_string($_POST['email']);
    $id = intval($_POST['id']);

    $conn->query("UPDATE usuarios SET nome = '$nome', email = '$email' WHERE id = $id");
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
</head>
<body>
    <h2>Editar Usuário</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
        Nome: <input type="text" name="nome" value="<?= $usuario['nome'] ?>" required><br><br>
        Email: <input type="email" name="email" value="<?= $usuario['email'] ?>" required><br><br>
        <button type="submit">Salvar Alterações</button>
    </form>
</body>
</html>
