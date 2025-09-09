<?php
require_once 'conexao.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM Votos WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_STR);

    if ($stmt->execute()) {
        header("Location: Votos.php");
        exit;
    } else {
        echo "Erro ao excluir Voto.";
    }
} else {
    header("Location: Votos.php");
    exit;
}