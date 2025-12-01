<?php
include 'conexao.php';

// Deletar produto
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM tb_produto WHERE tb_produto_id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Produto deletado com sucesso!'); window.location='admGe.php';</script>";
        exit;
    } else {
        echo "Erro ao deletar produto: " . $stmt->error;
    }

    $stmt->close();
}

// Buscar produtos
$sql = "SELECT 
            p.tb_produto_id,
            p.tb_produto_nome,
            p.tb_produto_preco_unit,
            p.tb_produto_desc,
            t.tb_tipo_produto_desc
        FROM tb_produto p
        INNER JOIN tb_tipo_produto t 
        ON p.tb_tipo_produto_id = t.tb_tipo_produto_id";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Produtos</title>
</head>
<body>

<h1>Gerenciar Produtos</h1>

<a href="admAddProd.php" class="btn-add">Adicionar Produto</a>

<table>
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Preço</th>
        <th>Descrição</th>
        <th>Tipo</th>
        <th>Ações</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['tb_produto_id'] ?></td>
            <td><?= $row['tb_produto_nome'] ?></td>
            <td>R$ <?= number_format($row['tb_produto_preco_unit'], 2, ',', '.') ?></td>
            <td><?= $row['tb_produto_desc'] ?></td>
            <td><?= $row['tb_tipo_produto_desc'] ?></td>
            <td>
                <!-- Editar produto -->
                <a href="admEdit.php?id=<?= $row['tb_produto_id'] ?>" class="edit">Editar</a>

                <!-- Excluir produto -->
                <a href="admGe.php?delete=<?= $row['tb_produto_id'] ?>" 
                   class="delete"
                   onclick="return confirm('Tem certeza que deseja excluir este produto?')">
                   Excluir
                </a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
