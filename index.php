<?php
// api/index.php

// 1. IMPORTA O BANCO
require_once 'db.php';

// 2. PEGA O CÓDIGO DA URL (AQUI QUE ESTAVA O ERRO)
// Nós pegamos o valor da chave 'c', que o .htaccess nos deu.
// O '?? null' é uma segurança: se 'c' não existir, $codigo_recebido vira null.
$codigo_recebido = $_GET['c'] ?? null;

// 3. SE NENHUM CÓDIGO FOI PASSADO, PARE.
// (Isso acontece se alguém acessar /index.php diretamente)
if (empty($codigo_recebido)) {
    http_response_code(400); // 400 Bad Request
    echo "Nenhum código fornecido.";
    exit;
}

// 4. BUSCA O CÓDIGO NO BANCO
/** @var PDO $pdo */
$sql = "SELECT url_original FROM links WHERE codigo_curto = ?";
$stmt = $pdo->prepare($sql);

// 5. EXECUTA A BUSCA
// Agora $codigo_recebido existe e o erro deve sumir.
$stmt->execute([$codigo_recebido]);
$link_encontrado = $stmt->fetch(PDO::FETCH_ASSOC);

// 6. TOMA A DECISÃO
if ($link_encontrado) {
    // SUCESSO! Redireciona
    $url_para_redirecionar = $link_encontrado['url_original'];

    // Redirecionamento 301 (Permanente)
    header("Location: " . $url_para_redirecionar, true, 301);
    exit;

} else {
    // FALHA! Link não encontrado
    http_response_code(404);
    echo "Erro 404: Link não encontrado.";
    exit;
}