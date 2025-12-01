<?php
include("funcoes.php");

if (isset($_POST['submit'])) {
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];                                   
    $senha = $_POST['senha'];

    if (cadastrarCliente($nome, $telefone, $endereco) && cadastrarUsuario($nome, $senha)) {
        echo "<center>";
        echo "<p>Cadastro realizado com sucesso!</p>";
        echo "<a href='inicio.php?pagina=login'>Ir para login</a>";
        echo "</center>";
    } else {
        echo "<p>Erro ao cadastrar.</p>";
    }
}
?>

<h1>Cadastro de Cliente</h1>
<form method="post" action="">
    <input type="text" name="nome" placeholder="Nome completo" required><br><br>
    <input type="tel" name="telefone" placeholder="Telefone" required><br><br>
    <input type="text" name="endereco" placeholder="Endereço" required><br><br>
    <input type="password" name="senha" placeholder="Senha" required><br><br>
    <button type="submit" name="submit">Cadastrar</button>
</form>
<p>Já tem uma conta? 
    <a href="inicio.php?pagina=menu" class="botao-link">Voltar ao Inicio</a>
</p>