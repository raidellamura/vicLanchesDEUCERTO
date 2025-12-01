<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include("funcoes.php");

    $nomeusuario = $_POST['nome'];
    $senha = $_POST['senha'];

    $user = loginUsuario($nomeusuario, $senha);
 
    if ($user) {
        $_SESSION['usuario'] = $user['usuario_nome'];
        $_SESSION['tipo'] = $user['usuario_tipo'];
        
        if ($_SESSION['tipo'] === 'adm') {
            header("Location: adm.php");
            exit();
        } else {
            header("Location: cliente.php");
            exit();
        }
    } else {
        echo "<p>Usuário ou senha incorretos.</p>";
    }
}
?>

<h1>Login</h1>

<form method="post" action="">
    <input type="text" name="nome" placeholder="Nome" required><br><br>
    <input type="password" name="senha" placeholder="Senha" required><br><br>
    <button type="submit" name="submit">Entrar</button>
</form>
<p>Não tem uma conta? 
    <a href="inicio.php?pagina=cadastrar" class="botao-link">Cadastrar-se</a>
</p>
