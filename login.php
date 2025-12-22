<?php
header("Access-Control-Allow-Origin: https://front-weld-six.vercel.app/");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");


$pdo = new PDO("sqlite:forum.db");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$email = $_POST["email"] ?? "";
$senha = $_POST["senha"] ?? "";

if($email === "" || $senha === ""){
    echo json_encode(
        [
        "status" => "error",
        "mensagem" => "Campos obrigatórios"
    ]);
    exit;
}

$suspeito = ['\'', '"', ';', '--', '#', '/*', '*/', '=', '{', '}', '<', '>', '`', '~'];
foreach ($suspeito as $char) {
    if (strpos($email, $char) !== false || strpos($senha, $char) !== false) {
        echo json_encode(
            [
            "status" => "error",
            "mensagem" => "Entrada inválida"
        ]);
        exit;
    }
}

if(strlen($senha) > 100 || strlen($email) > 100) {
    echo json_encode(
        [
        "status" => "error",
        "mensagem" => "Entrada muito longa"
    ]);
    exit;
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(
        [
        "status" => "error",
        "mensagem" => "Email inválido"
    ]);
    exit;
}

if(strpos($email, ' ') !== false || strpos($senha, ' ') !== false) {
    echo json_encode(
        [
        "status" => "error",
        "mensagem" => "Espaços não são permitidos"
    ]);
    exit;
}

if(preg_match('/[^\x20-\x7E]/', $senha)) {
    echo json_encode(
        [
        "status" => "error",
        "mensagem" => "Caracteres inválidos na senha"
    ]);
    exit;
}

if(preg_match('/[^\x20-\x7E]/', $email)) {
    echo json_encode(
        [
        "status" => "error",
        "mensagem" => "Caracteres inválidos no email"
    ]);
    exit;
}

if(strlen($senha) < 6) {
    echo json_encode(
        [
        "status" => "error",
        "mensagem" => "Senha muito curta"
    ]);
    exit;
}



require 'vendor/autoload.php';
use Firebase\JWT\JWT;
use firebase\JWT\Key;
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
$stmt->execute([$email]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($usuario && password_verify($senha, $usuario["senha"])) {
    $payload =[
        "usuario_id" => $usuario["id"],
        "nickname" => $usuario["nickname"],
        "exp" => time() + 3600 // Token expira em 1 hora
    ];

    $secretKey = "minha_chave_super_secreta_gerada_com_32_caracteres_ou_mais";

    $jwt = JWT::encode($payload, $secretKey, "HS256");
    
    session_start();
    $_SESSION["usuario_id"] = $usuario["id"];
    $_SESSION["nickname"] = $usuario["nickname"];

    echo json_encode(
        [
            "status" => "success",
            "token" => $jwt,
            "usuario_id" => $usuario["id"], 
            "nickname" => $usuario["nickname"],
            "mensagem" => "Login bem-sucedido"
        ]
    );
} else {
    echo json_encode(
        [
        "status" => "error",
        "mensagem" => "Login inválido"
    ]);
}
