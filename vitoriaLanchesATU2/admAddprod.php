<?php
include("conexao.php");


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome      = $_POST['nome'] ?? "";
    $tipo      = (int) ($_POST['tipo'] ?? 0);
    $descricao = $_POST['descricao'] ?? "";
    $preco     = $_POST['preco'] ?? 0;
    $preco     = str_replace(",", ".", $preco);

    $sql = "INSERT INTO tb_produto 
            (tb_produto_nome, tb_tipo_produto_id, tb_produto_desc, tb_produto_preco_unit)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sisd", $nome, $tipo, $descricao, $preco);

    if ($stmt->execute()) {
        echo "<script>alert('Produto adicionado com sucesso!'); window.location='admGe.php';</script>";
        exit;
    } else {
        echo "Erro ao cadastrar produto: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Produto</title>
    <link rel="stylesheet" href="style.css">

<h2>Adicionar Produto</h2>

<form method="POST">

    <label>Nome do Produto:</label>
    <input type="text" name="nome" required>

    <label>Tipo do Produto:</label>
    <select name="tipo" required>
        <option value="">Selecione...</option>

        <?php
        $tipos = $conn->query("SELECT * FROM tb_tipo_produto");
        while ($row = $tipos->fetch_assoc()) {
            echo "<option value='{$row['tb_tipo_produto_id']}'>{$row['tb_tipo_produto_desc']}</option>";
        }
        ?>
    </select>

    <label>Preço (ex: 12.50):</label>
    <input type="number" step="0.01" name="preco" required>

    <label>Descrição:</label>
    <textarea name="descricao" rows="4"></textarea>

    <button type="submit">Adicionar Produto</button>

    <a href="admGe.php">Cancelar</a>

</form>

</body>
</html>
