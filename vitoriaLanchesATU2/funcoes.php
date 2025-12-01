<?php
include("conexao.php");

// Função para cadastrar cliente
function cadastrarCliente($nome, $telefone, $endereco) {
    global $conn;
    $sql = "INSERT INTO tb_cliente (tb_cliente_nome, tb_cliente_tel, tb_cliente_endereco)
            VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nome, $telefone, $endereco);
    return $stmt->execute();
}

// Função para cadastrar usuário
function cadastrarUsuario($nome, $senha, $tipo = 'cliente') {
    global $conn;
    $sql = "INSERT INTO usuario (usuario_nome, usuario_senha, usuario_tipo)
            VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nome, $senha, $tipo);
    return $stmt->execute();
}

function loginUsuario($nome, $senha) {
    global $conn;

    $sql = "SELECT * FROM usuario WHERE usuario_nome = ? AND usuario_senha = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $nome, $senha);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        return $result->fetch_assoc(); 
    } else {
        return false;
    }
}

// Verificar login
function estaLogado() {
    return isset($_SESSION['usuario']);
}

function bloquearSeNaoLogado() {
    if (!estaLogado()) {
        header("Location: login.php");
        exit;
    }
}

function listarProdutos() {
    global $conn;
 
    $sql = "SELECT * FROM tb_produto";
    $resultado = $conn->query($sql);
 
    $produtos = [];
    while ($row = $resultado->fetch_assoc()) {
        $produtos[] = $row;
    }
    return $produtos;
}

function executarConsulta($query) {
    global $conn;
    return mysqli_query($conn, $query);
}


 
?>
