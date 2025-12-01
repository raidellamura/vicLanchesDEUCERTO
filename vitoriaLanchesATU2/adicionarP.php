<?php
include("conexao.php");

if (isset($_POST['add'])) {
    $nomeProduto     = $_POST['nome_produto'];
    $tipoProdutoId   = $_POST['tipo_produto'];
    $descricaoProduto = $_POST['descricao_produto'];
    $precoProduto    = $_POST['preco_produto'];

    if ($nomeProduto && $tipoProdutoId && $precoProduto) {
        mysqli_query($conn, "INSERT INTO tb_produto 
            (tb_produto_nome, tb_tipo_produto_id, tb_produto_desc, tb_produto_preco_unit)
            VALUES ('$nomeProduto', '$tipoProdutoId', '$descricaoProduto', '$precoProduto')");
    }
}

if (isset($_GET['delete'])) {
    $produtoId = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM tb_produto WHERE tb_produto_id = $produtoId");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

if (isset($_POST['edit'])) {
    $produtoId        = $_POST['produto_id'];
    $nomeProduto      = $_POST['nome_produto'];
    $tipoProdutoId    = $_POST['tipo_produto'];
    $descricaoProduto = $_POST['descricao_produto'];
    $precoProduto     = $_POST['preco_produto'];

    mysqli_query($conn, "UPDATE tb_produto 
        SET tb_produto_nome='$nomeProduto', tb_tipo_produto_id='$tipoProdutoId', 
            tb_produto_desc='$descricaoProduto', tb_produto_preco_unit='$precoProduto'
        WHERE tb_produto_id=$produtoId");
}

$resultProdutos = mysqli_query($conn, "SELECT p.tb_produto_id, p.tb_produto_nome, p.tb_produto_desc, p.tb_produto_preco_unit, t.tb_tipo_produto_desc
FROM tb_produto p
LEFT JOIN tb_tipo_produto t ON p.tb_tipo_produto_id = t.tb_tipo_produto_id");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
</head>
<body>
<center>
<h2>Cadastro de Produtos</h2>

<form method="post">
    Nome do Produto: <input type="text" name="nome_produto" required><br><br>
    Tipo de Produto:
    <select name="tipo_produto" required>
        <?php
        $resultTipos = mysqli_query($conn, "SELECT * FROM tb_tipo_produto");
        while ($tipo = mysqli_fetch_assoc($resultTipos)) {
            echo "<option value='".$tipo['tb_tipo_produto_id']."'>".$tipo['tb_tipo_produto_desc']."</option>";
        }
        ?>
    </select><br><br>
    Descrição do Produto: <input type="text" name="descricao_produto"><br><br>
    Preço Unitário: <input type="number" step="0.01" name="preco_produto" required><br><br>
    <button type="submit" name="add">Adicionar</button>
    <br>
</form>

<h2>Lista de Produtos</h2>
<table border="1" padding="5">
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Tipo</th>
    <th>Descrição</th>
    <th>Preço</th>
    <th>Ação</th>
</tr>
<?php
while ($produto = mysqli_fetch_assoc($resultProdutos)) {
    echo "<tr>";
    echo "<td>".$produto['tb_produto_id']."</td>";
    echo "<td>".$produto['tb_produto_nome']."</td>";
    echo "<td>".$produto['tb_tipo_produto_desc']."</td>";
    echo "<td>".$produto['tb_produto_desc']."</td>";
    echo "<td>".$produto['tb_produto_preco_unit']."</td>";
    echo "<td> 
            <a href='?delete=".$produto['tb_produto_id']."'>Excluir</a>
          </td>";
    echo "</tr>";
}
?>
</table>
</center>
</body>
</html>
