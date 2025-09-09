<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" href="Imagem/favicon.ico" sizes="32x32">
	<title>
		Professoras Do Melhor Curso
	</title>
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
			<li><a href="Cadastro.html">Votação</a></li>
		</ul>
	</div>

    <h1>CRUD</h1>
	<form method="get" action="">
    <label>Nome: <input type="text" name="nome"></label>
    <label>Voto: <input type="text" name="voto"></label>
    <button type="submit">Buscar</button>
    </form>

<hr>

<br>

<!-- código para exibir confirmação de alteração -->
<?php if (!empty($_GET['msg'])): ?>
    <p id="msg" style="color: green; text-align: center;">
        <?= htmlspecialchars($_GET['msg']) ?>
    </p>

    <script>
        // Espera 3 segundos (5000 ms) e esconde a mensagem
        setTimeout(function() {
            const msg = document.getElementById('msg'); 
            if (msg) {
                msg.style.display = 'none';
            }
        }, 3000);
    </script>
<?php endif; ?>

<table>
    <tr>
        <th>Id</th>
        <th>Nome</th>
        <th>Idade</th>
        <th>Genero</th>
        <th>Email</th>
        <th>Voto</th>      
		<th>Comentário</th>  
        <th><img src="img/editar.png"></th>
        <th><img src="img/excluir.png"></th>
    </tr>

<?php

require_once 'conexao.php';

try {
    $sql = "SELECT id,nome, idade, genero, email, voto, comentario FROM Votos";

    $filtroNome = $_GET['nome'] ?? '';
    $filtroVoto   = $_GET['voto'] ?? '';

    // Montagem condicional da query
    if (!empty($filtroVoto)) {
        $sql .= " WHERE voto = :voto";
    }
    if (!empty($filtroNome)) {
        $sql .= " WHERE nome LIKE :nome";
    }

    $sql .= " ORDER BY nome";

    $stmt = $pdo->prepare($sql);

    // Bind dos parâmetros de forma segura
    if (!empty($filtroVoto)) {
        $stmt->bindParam(':voto', $filtroVoto, PDO::PARAM_STR);
    }

    if (!empty($filtroNome)) {
        $nomeParam = "%$filtroNome%";
        $stmt->bindParam(':nome', $nomeParam, PDO::PARAM_STR);
    }

    $stmt->execute();
    $votos = $stmt->fetchAll();

    if ($votos) {
        foreach ($votos as $votos) {
            echo "<tr>";
            echo "<td>" . $votos['id'] . "</td>";
            echo "<td>" . $votos['nome'] . "</td>";
            echo "<td>" . $votos['idade'] . "</td>";
            echo "<td>" . $votos['genero'] . "</td>";            
            echo "<td>" . $votos['email'] . "</td>";
            echo "<td>". $votos["voto"] . "</td>";
            echo "<td>". $votos["comentario"] . "</td>";

            //edição
            echo "<td><a href='editar.php?id=" . urlencode($votos['id']) . "'>Editar</a></td>";

            //exclusão
            echo "<td><a href='excluir.php?id=" . urlencode($votos['id']) . "' onclick=\"return confirm('Tem certeza que deseja excluir este Voto?')\">Excluir</a></td>";
     
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='8'>Nenhum Voto encontrado.</td></tr>";
    }
    }catch (PDOException $e) {
    echo "<tr><td colspan='8'>Erro: " . $e->getMessage() . "</td></tr>";
}
?>
</table>
	<footer>
		<p>© 2025 Professoras de DS - Cotil/Unicamp</p>
	</footer> 
</body>
</html>