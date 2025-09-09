<?php
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id= $_POST['id'] ?? '';
    $nome              = $_POST['nome'] ?? '';
    $idade            = $_POST['idade'] ?? '';
    $genero           = $_POST['genero'] ?? '';
    $email =         $_POST['email'] ?? '';
    $voto            = $_POST['voto'] ?? '';
    $comentario = $_POST['comentario'] ??'';

    if ($id && $nome && $idade && $genero && $email && $voto && $comentario) {
        try {
            $sql = "UPDATE Votos SET
                        nome = :nome,
                        idade = :idade,
                        genero = :genero,
                        email = :email,
                        voto = :voto,
                        comentario = :comentario
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':nome', $nome, PDO::PARAM_STR);
            $stmt->bindParam(':idade', $idade, PDO::PARAM_STR);
            $stmt->bindParam(':genero', $genero, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam('voto', $voto, PDO::PARAM_STR);
            $stmt->bindParam('comentario', $comentario, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_STR);

            if ($stmt->execute()) {
                header("Location: Votos.php?msg=" . urlencode("Voto atualizado com sucesso!"));
                exit;
            } else {
                echo "Erro ao atualizar o Voto.";
            }
        } catch (PDOException $e) {
            echo "Erro no banco de dados: " . htmlspecialchars($e->getMessage());
        }
    } else {
        echo "Por favor, preencha todos os campos.";
    }
} else {
    header("Location: Votos.php");
    exit;
}