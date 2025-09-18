<?php
include 'conexao.php';

// Inserir novo usuário
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nome'], $_POST['email'])) {
    $nome = $conn->real_escape_string($_POST['nome']);
    $email = $conn->real_escape_string($_POST['email']);

    $conn->query("INSERT INTO usuarios (nome, email) VALUES ('$nome', '$email')");
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>CRUD - PHP + MySQL</title>
</head>
<body>
    <h2>Cadastrar Novo Usuário</h2>
    <form method="POST" action="">
        Nome: <input type="text" name="nome" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        <button type="submit">Cadastrar</button>
    </form>

    <hr>

    <h2>Usuários Cadastrados</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Ações</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM usuarios ORDER BY id DESC");
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nome'] ?></td>
            <td><?= $row['email'] ?></td>
            <td>
                <a href="editar.php?id=<?= $row['id'] ?>">Editar</a>
                |
                <form method="POST" action="deletar.php" style="display:inline;" onsubmit="return confirm('Tem certeza que deseja excluir?');">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <button type="submit">Excluir</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
