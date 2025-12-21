<?php
header("Access-Control-Allow-Origin: http://localhost:5173");
$pdo = new PDO("sqlite:forum.db");

$usuario_id = $_POST["usuario_id"] ?? "";
$pergunta_id = $_POST["pergunta_id"] ?? "";
$corpo = $_POST["corpo"] ?? "";

if ($usuario_id && $pergunta_id && $corpo) {
    $stmt = $pdo->prepare("INSERT INTO respostas (pergunta_id, usuario_id, corpo) VALUES (?, ?, ?)");
    $stmt->execute([$pergunta_id, $usuario_id, $corpo]);
    echo json_encode(["status" => "success", "mensagem" => "Resposta publicada"]);
} else {
    echo json_encode(["status" => "error", "mensagem" => "Campos obrigatórios"]);
}
