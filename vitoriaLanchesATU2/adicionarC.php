<?php
include("conexao.php");

if (isset($_POST['add'])) {
    $nome= $_POST['nome'];
    $telefone = $_POST['telefone'];
    $endereco= $_POST['endereco'];
    $numero= $_POST['numero'];
    $senha = $_POST['senha'];
    $tipo = $_POST['tipo'];

    if ($nome && $telefone && $endereco && $numero && $senha && $tipo) {
        $senha = password_hash($senha, PASSWORD_DEFAULT);

        $sqlCliente ="INSERT INTO tb_cliente (tb_cliente_nome, tb_cliente_tel, tb_cliente_endereco, tb_cliente_endereco_num) 
                       VALUES ('$nome', '$telefone', '$endereco', '$numero')";
        mysqli_query($conn, $sqlCliente);

        $cliente_id =mysqli_insert_id($conn);

        $sqlUsuario = "INSERT INTO usuario (usuario_nome, usuario_senha, usuario_tipo) 
                       VALUES ('$nome', '$senha', '$tipo')";
        mysqli_query($conn, $sqlUsuario);
    }
}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $res = mysqli_query($conn, "SELECT usuario_nome FROM usuario WHERE usuario_id = $id");
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $nome = $row['usuario_nome'];

        mysqli_query($conn,"DELETE FROM tb_cliente WHERE tb_cliente_nome = '$nome'");
    }

    mysqli_query($conn, "DELETE FROM usuario WHERE usuario_id = $id");

    header("Location: adm.php".$_SERVER['PHP_SELF']);
    exit;
}

$result = mysqli_query($conn, "SELECT u.usuario_id, u.usuario_nome, u.usuario_tipo, c.tb_cliente_tel, c.tb_cliente_endereco, c.tb_cliente_endereco_num 
FROM usuario u 
LEFT JOIN tb_cliente c ON u.usuario_nome = c.tb_cliente_nome");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Usuários</title>
</head>
<body>
<center>
  <h2>Cadastro de Usuários</h2>

  <form method="post">
    Nome: <input type="text" name="nome" required><br>
    Telefone: <input type="text" name="telefone" required><br>
    Endereço: <input type="text" name="endereco" required><br>
    Número: <input type="text" name="numero" required><br>

    Senha: <input type="password" name="senha" required><br>
    Tipo: 
    <select name="tipo" required>
        <option value="admin">Administrador</option>
        <option value="cliente">Cliente</option>
    </select><br>
    <br>
    <button type="submit" name="add">Adicionar</button>
  </form>
  <br><br>
  <h2>Lista de Usuários</h2>
  <table border="1" padding="5">
    <tr>
      <th>ID</th>
      <th>Nome</th>
      <th>Telefone</th>
      <th>Endereço</th>
      <th>Número</th>
      <th>Tipo</th>
      <th>Ação</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <tr>
        <td><?= $row['usuario_id'] ?></td>
        <td><?= $row['usuario_nome'] ?></td>
        <td><?= $row['tb_cliente_tel'] ?></td>
        <td><?= $row['tb_cliente_endereco'] ?></td>
        <td><?= $row['tb_cliente_endereco_num'] ?></td>
        <td><?= $row['usuario_tipo'] ?></td>
        <td><a href="?delete=<?= $row['usuario_id'] ?>">Excluir</a></td>
      </tr>
    <?php endwhile; ?>
  </table>
</center>
</body>
</html>
