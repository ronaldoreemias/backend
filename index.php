<?php 
// Conectar ao banco de dados SQLite (ou criar se não existir)
$pdo = new PDO("sqlite:forum.db");

// Criar tabelas
$pdo->exec("
CREATE TABLE IF NOT EXISTS usuarios (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT UNIQUE NOT NULL,
    nickname TEXT UNIQUE NOT NULL,
    senha TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS perguntas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    usuario_id INTEGER NOT NULL,
    titulo TEXT NOT NULL,
    corpo TEXT NOT NULL,
    data DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(usuario_id) REFERENCES usuarios(id)
);

CREATE TABLE IF NOT EXISTS respostas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    pergunta_id INTEGER NOT NULL,
    usuario_id INTEGER NOT NULL,
    corpo TEXT NOT NULL,
    data DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(pergunta_id) REFERENCES perguntas(id),
    FOREIGN KEY(usuario_id) REFERENCES usuarios(id)
);
");

echo "Banco criado com sucesso!";
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$stmt = $pdo->prepare("INSERT OR IGNORE INTO usuarios (email, nickname, senha) VALUES (?, ?, ?)");
$stmt->execute(["teste@teste.com", "testeUser", password_hash("123456", PASSWORD_DEFAULT)]);


?>