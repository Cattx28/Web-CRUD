<!DOCTYPE html>
<html lang="pt-br">
<head>
        <title>Votação</title>
        <link rel="icon" href="Imagem/favicon.ico" sizes="32x32">
        <link rel="stylesheet" href="index.css">
    </head>

    <body>
        <div id="menu">
            <ul>
                <img src="Imagem/Menu.jpg" class="imgMenu">
                <li><a href="index.html">Tela Inicial</a></li>
                <li><a href="Simone.html">Simone</a></li>
                <li><a href="Tania.html">Tânia</a></li>
                <li><a href="Priscila.html">Priscila</a></li>
                <li><a href="#votacao">VOTE AQUI</a></li>
                <li><a href="Votos.php">Votos</a></li>
            </ul>
        </div>

  <?php
    require_once 'conexao.php';

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nome              = $_POST['nome'] ?? '';
        $idade              = $_POST['idade'] ?? null;
        $genero              = $_POST['genero'] ?? null;
        $email              = $_POST['email'] ?? null;
        $voto              = $_POST['voto'] ?? '';
        $comentario          = $_POST['comentario'] ?? null;


        if (!empty($nome) && !empty($voto)) {
            
                    $sql = "INSERT INTO Votos (nome, idade, genero, email, voto, comentario)
                            VALUES (:nome, :idade, :genero, :email, :voto, :comentario)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->bindParam(':nome', $nome);
                    $stmt->bindParam(':idade', $idade);
                    $stmt->bindParam(':genero', $genero);
                    $stmt->bindParam(':email', $email);
                    $stmt->bindParam(':voto', $voto);
                    $stmt->bindParam(':comentario', $comentario);
                    
                    $stmt->execute();

                    echo "<p>Voto cadastrado com sucesso!</p>";
           
        } else {
            echo "<p>Nome e Voto são obrigatórios.</p>";
        }
    }
  ?>

  <h1><a href="Cadastro.html">Voltar ao formulário</a></h1>

  <hr>
  <footer>
      <p>© 2025 Professoras DS - Cotil/Unicamp</p>
  </footer>  
</body>
</html>