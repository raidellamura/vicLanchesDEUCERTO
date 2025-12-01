<?php
include("conexao.php");


if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    
    $stmt = $conn->prepare("SELECT * FROM tb_produto WHERE tb_produto_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $produto = $result->fetch_assoc();

    if (!$produto) {
        die("Produto não encontrado!");
    }
    $stmt->close();
} else {
    die("ID do produto não informado!");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome      = $_POST['nome'] ?? "";
    $preco     = $_POST['preco'] ?? 0;
    $preco     = str_replace(',', '.', $preco); 
    $descricao = $_POST['descricao'] ?? "";
    $tipo      = (int) ($_POST['tipo'] ?? 0);

    $update = "UPDATE tb_produto
               SET tb_produto_nome = ?,
                   tb_produto_preco_unit = ?,
                   tb_produto_desc = ?,
                   tb_tipo_produto_id = ?
               WHERE tb_produto_id = ?";

    $stmt = $conn->prepare($update);
    $stmt->bind_param("sdssi", $nome, $preco, $descricao, $tipo, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Produto atualizado com sucesso!'); window.location='admGe.php';</script>";
        exit;
    } else {
        echo "Erro ao atualizar: " . $stmt->error;
    }
    $stmt->close();
}
?>
 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Editar Produto</h2>

<form method="POST">
    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?= htmlspecialchars($produto['tb_produto_nome']) ?>" required><br>

    <label>Preço:</label><br>
    <input type="number" step="0.01" name="preco" value="<?= htmlspecialchars($produto['tb_produto_preco_unit']) ?>" required><br>

    <label>Descrição:</label><br>
    <textarea name="descricao" rows="4"><?= htmlspecialchars($produto['tb_produto_desc']) ?></textarea><br>

    <label>Tipo:</label><br>
    <select name="tipo" required>
        <?php
        $tipos = $conn->query("SELECT * FROM tb_tipo_produto ORDER BY tb_tipo_produto_id");
        while ($row = $tipos->fetch_assoc()) {
            $selected = ($row['tb_tipo_produto_id'] == $produto['tb_tipo_produto_id']) ? "selected" : "";
            echo "<option value='{$row['tb_tipo_produto_id']}' $selected>{$row['tb_tipo_produto_desc']}</option>";
        }
        ?>
    </select><br><br>

    <button type="submit">Salvar Alterações</button>
    <a href="admGe.php">Cancelar</a>
</form>

</body>
</html>
admGerProd.php