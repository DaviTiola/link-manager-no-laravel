<?php
//db.php

try {
    $db_path = __DIR__ . '/links.sqlite';
    $pdo = new PDO('sqlite:' . $db_path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS links (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            url_original TEXT NOT NULL,
            codigo_curto TEXT NOT NULL UNIQUE
        )
    ");

}  catch (PDOException $e) {
    die("Erro ao conectar ou configurar o banco de dados: " . $e->getMessage());
}

echo "Conexão com o banco de dados e tabela 'links' verificados com sucesso!";