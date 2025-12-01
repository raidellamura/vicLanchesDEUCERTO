<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Vitória Lanches</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>Vitória Lanches</h1>
    <nav>
      <ul>
        <a href="cliente.php?pagina=menu">Inicio</a>
        <a href="cliente.php?pagina=cardapio">Cardápio</a>
        <a href="cliente.php?pagina=sobre">Sobre</a>
        <a href="logout.php">SAIR</a>
        
      </ul>
    </nav>
    <div class="cart">
      <a href="carrinho.php" aria-label="Carrinho de compras">
        <img src="imgs/cesta__1_-removebg-preview.png" alt="Ícone de carrinho de compras">
      </a>
    </div>
  </header>

  <main>
    <?php
    session_start();

      if (isset($_GET['pagina'])) {
        $pagina = $_GET['pagina'] . '.php';
        if (file_exists($pagina)) {
          include($pagina);
        } else {
          echo "<p>Página não encontrada.</p>";
        }
      } else {
        echo "<h2>Bem-vindo à nossa lanchonete!</h2>
              <p>Escolha uma opção no menu acima.</p>";
      }
    ?>
  </main>

  <footer class="footer">
    <div class="footer-container">
      <p><strong>Telefone:</strong> (99) 99999-9999</p>
      <p><strong>Endereço:</strong> Rua Xique-Xique Rosário, 51 - Alphavela</p>
      <p>
        <strong>Instagram:</strong>
        <a href="https://instagram.com/dellamuraraissa"  @vitorialanches </a>
      </p>
    </div>
    <div class="footer-bottom">
      <p>Vitória Lanches - Raissa Dellamura</p>
    </div>
  </footer>
</body>
</html>
