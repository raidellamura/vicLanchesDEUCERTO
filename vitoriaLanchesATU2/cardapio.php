<?php
include_once "conexao.php";

function executarConsulta($query) {
    global $conn;
    return mysqli_query($conn, $query);
}
echo '<center>';
echo "<h2>Cardápio</h2>";
echo '</center>';

$query = "SELECT * FROM tb_produto";
$result = executarConsulta($query);

if (!$result) {
    echo "<p>Erro ao consultar produtos.</p>";
    exit;
}

echo "<div class='cardapio-container'>";
while ($row = mysqli_fetch_assoc($result)) {

    $id        = htmlspecialchars($row['tb_produto_id']);
    $nome      = htmlspecialchars($row['tb_produto_nome']);
    $descricao = htmlspecialchars($row['tb_produto_desc']);
    $preco     = htmlspecialchars($row['tb_produto_preco_unit']);


    echo "<div class='card'>";
    echo "<h3>$nome</h3>";

    // AGORA VAI FUNCIONAR
    echo "<p>$descricao</p>";
    echo "<p>Preço: R$ " . number_format($preco, 2, ',', '.') . "</p>";
    ?>
    <form method="POST" action="carrinho.php">
        <input type="hidden" name="id_produto" value="<?php echo $id; ?>">
        <input type="hidden" name="nome_produto" value="<?php echo $nome; ?>">
        <input type="hidden" name="descricao_produto" value="<?php echo $descricao; ?>">
        <input type="hidden" name="preco_unitario" value="<?php echo $preco; ?>">
        <input type="hidden" name="quantidade" value="1">
        <button class="btn-atualizar" type="submit">Adicionar ao Carrinho</button>
    </form>

    <?php
    echo "</div>";
    
}
?>
