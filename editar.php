<?php
require_once 'conexao.php';

$id = $_GET['id'] ?? '';

if ($id === '') {
    die("ID não informado.");
}

// Buscar aluno no banco
$sql = "SELECT * FROM Votos WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $id, PDO::PARAM_STR);
$stmt->execute();
$Votos = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$Votos) {
    die("Voto não encontrado.");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Portal do Sistema de Votos</title>
    <link rel="stylesheet" type="text/css" href="index.css"> 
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
            <li><a href="Votos.php">Voltar</a></li>
		</ul>
	</div>

    <div class="formulario">
    <h1>Editar Voto</h1>

    <form action="atualizar.php" method="post">
         <h2><a name="cadastro">Cadastro de dados</a></h2>

        <label for ="id">Id:</label><br>
        <input type="text" name="id"value="<?= htmlspecialchars($Votos['id']) ?>" readonly>
        <br><br>

		<label for ="nome">Nome:</label><br>
		<input type="text" name = "nome" value="<?= htmlspecialchars($Votos['nome']) ?>">

		<br><br>
		<label for ="idade">Idade:</label><br>
		<input type="number" name="idade" value="<?= htmlspecialchars($Votos['idade']) ?>">

        <br><br>
		<label for = "sexo">Gênero:</label><br>
		<input type="radio" name="genero" value="F" <?= $Votos['genero'] === 'F' ? 'checked' : '' ?>>Feminino
		<input type="radio" name="genero" value="M" <?= $Votos['genero'] === 'M' ? 'checked' : '' ?>>Masculino
        <input type="radio" name="genero" value="N" <?= $Votos['genero'] === 'N' ? 'checked' : '' ?>>Prefiro Não Informar

        <br><br>
		<label for ="email">Email:</label><br>
		<input type="email" name="email" value="<?= htmlspecialchars($Votos['email']) ?>">>


        <br><br>
		<fieldset>

        <a name="votacao"><h2>Votação</h2></a>

           <label>Professora Favorita:<br></label>
		<select id="voto" name="voto">
			<option></option>
			<option value="Priscila" <?= $Votos['voto'] === 'Priscila' ? 'selected' : '' ?> readonly>Priscila</option>
			<option value="Simone" <?= $Votos['voto'] === 'Simone' ? 'selected' : '' ?> readonly>Simone</option>
			<option value="Tania" <?= $Votos['voto'] === 'Tania' ? 'selected' : '' ?> readonly>Tânia</option>
		</select>



        <br><br>
		<label for="comentario">Escreva uma cartinha (com elogios) para ela:<br></label>
		<textarea name="comentario" value="<?= htmlspecialchars($Votos['comentario']) ?>">></textarea>

        </fieldset>
        <br>

        <button type="submit">Salvar Alterações</button>
    </form>
    </div>
    <footer>
      <p>© 2025 Sistema de Alunos - Cotil/Unicamp</p>
    </footer>  
</body>
</html>
</body>
</html>