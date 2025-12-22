<?php
header("Access-Control-Allow-Origin: https://front-weld-six.vercel.app/");
$pdo = new PDO("sqlite:forum.db");

$usuario_id = $_POST["usuario_id"] ?? "";
$titulo = $_POST["titulo"] ?? "";
$corpo = $_POST["corpo"] ?? "";

if ($usuario_id && $titulo && $corpo) {
    $stmt = $pdo->prepare("INSERT INTO perguntas (usuario_id, titulo, corpo) VALUES (?, ?, ?)");
    $stmt->execute([$usuario_id, $titulo, $corpo]);
    echo json_encode(["status" => "success", "mensagem" => "Pergunta publicada"]);
} else {
    echo json_encode(["status" => "error", "mensagem" => "Campos obrigatórios"]);
}
