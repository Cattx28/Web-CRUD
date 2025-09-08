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

	<form method="get" action="">
    <label>RA: <input type="text" name="ra"></label>
    <label>Nome: <input type="text" name="nome"></label>
    <button type="submit">Buscar</button>
</form>

<hr>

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
    $sql = "SELECT nome, idade, genero, email, voto, comentario";

    $filtroNome = $_GET['nome'] ?? '';
    $filtroVoto   = $_GET['voto'] ?? '';

    // Montagem condicional da query
    if (!empty($filtroVoto)) {
        $sql .= " AND voto = :voto";

    if (!empty($filtroNome)) {
        $sql .= " AND nome LIKE :nome";
    }

    $sql .= " ORDER BY nome";

    $stmt = $pdo->prepare($sql);

    // Bind dos parâmetros de forma segura
    if (!empty($filtroRa)) {
        $stmt->bindParam(':ra', $filtroRa, PDO::PARAM_STR);
    }

    if (!empty($filtroNome)) {
        $nomeParam = "%$filtroNome%";
        $stmt->bindParam(':nome', $nomeParam, PDO::PARAM_STR);
    }

    $stmt->execute();
    $alunos = $stmt->fetchAll();

    if ($alunos) {
        foreach ($alunos as $aluno) {
            echo "<tr>";
            echo "<td>" . $aluno['ra'] . "</td>";
            echo "<td>" . $aluno['nome'] . "</td>";
            echo "<td>" . $aluno['curso'] . "</td>";
            //echo "<td>" . $aluno['data_nascimento'] . "</td>";
            echo "<td>" . $aluno['data_formatada'] . "</td>";            
            echo "<td>" . $aluno['sexo'] . "</td>";

            //edição
            echo "<td><a href='editar.php?ra=" . urlencode($aluno['ra']) . "'>Editar</a></td>";

            //exclusão
            echo "<td><a href='excluir.php?ra=" . urlencode($aluno['ra']) . "' onclick=\"return confirm('Tem certeza que deseja excluir este aluno?')\">Excluir</a></td>";
     
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='8'>Nenhum aluno encontrado.</td></tr>";
    }

?>
</table>
</body>
</html>