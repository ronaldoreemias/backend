<?php
header("Access-Control-Allow-Origin: https://front-weld-six.vercel.app/");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$pdo = new PDO("sqlite:forum.db");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$email = $_POST["email"] ?? "";
$nickname = $_POST["nickname"] ?? "";
$senha = $_POST["senha"] ?? "";
$confimarsenha = $_POST["confirmarsenha"] ?? "";

if($email === "" || $nickname === "" || $senha === "" || $confimarsenha === ""){
    echo json_encode(
        [
        "status" => "error",
        "mensagem" => "Campos obrigatórios"
    ]);
    exit;
}

if($senha !== $confimarsenha){
    echo json_encode(
        [
        "status" => "error",
        "mensagem" => "Senhas não coincidem"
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



if(strlen($senha) > 25 || strlen($email) > 50 || strlen($nickname) > 50) {
    echo json_encode(
        [
        "status" => "error",
        "mensagem" => "Entrada muito longa"
    ]);
    exit;
}

$suspeita = ['\'', '"', ';', '--', '#', '/*', '*/', '=', '{', '}', '<', '>', '`', '~', "(", ")"];

if($email <= 50){
    foreach ($suspeita as $char) {
        if (strpos($email, $char) !== false) {
            echo json_encode(
                [
                "status" => "error",
                "mensagem" => "Email contém caracteres inválidos"
            ]);
            exit;
        }
    }
}

if($nickname <= 50){
    foreach ($suspeita as $char) {
        if (strpos($nickname, $char) !== false) {
            echo json_encode(
                [
                "status" => "error",
                "mensagem" => "Nickname contém caracteres inválidos"
            ]);
            exit;
        }
    }
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(
        [
        "status" => "error",
        "mensagem" => "Email inválido"
    ]);
    exit;
}


if($senha <= 25){
    if(preg_match('/[^\x20-\x7E]/', $senha)) {
        echo json_encode(
            [
            "status" => "error",
            "mensagem" => "Senha contém caracteres inválidos"
        ]);
        exit;
    }
}

if ($email && $nickname && $senha) {
    $stmt = $pdo->prepare("INSERT INTO usuarios (email, nickname, senha) VALUES (?, ?, ?)");
    try {
        $stmt->execute([$email, $nickname, password_hash($senha, PASSWORD_DEFAULT)]);
        echo json_encode(["status" => "success", "mensagem" => "Usuário cadastrado"]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "mensagem" => "Email ou nickname já existe"]);
    }
} else {
    echo json_encode(["status" => "error", "mensagem" => "Campos obrigatórios"]);
}
