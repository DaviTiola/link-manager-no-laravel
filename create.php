<?php
// api/create.php

// (Isso "traz" a variável $pdo para este arquivo)
require_once 'db.php';

$json_bruto = file_get_contents('php://input');
$dados = json_decode($json_bruto, true);

$url_original = $dados['url_original'] ?? null;

if (empty($url_original)) {

    http_response_code(400);
    echo json_encode(['erro' => 'Nenhuma url_original foi fornecida.']);
    exit;
}

// PASSO 3: GERAR O CÓDIGO CURTO (USANDO SUA LÓGICA)
// (Vamos adicionar uma checagem de loop depois, por enquanto assim)
$caracteres = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
$embaralhado = str_shuffle($caracteres);
$codigo_curto = substr($embaralhado, 0, 5); // Usando a lógica que criamos!

try {
    // PASSO 4: SALVAR NO BANCO
    $sql = "INSERT INTO links (url_original, codigo_curto) VALUES (?, ?)";
    /** @var PDO $pdo */
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$url_original, $codigo_curto]);

    // PASSO 5: PREPARAR A RESPOSTA (Respondendo sua pergunta!)
    $id_novo = $pdo->lastInsertId();

    // Monta o link completo dinamicamente
    // $_SERVER['HTTP_HOST'] pega o domínio (ex: 'api.test' ou 'localhost:8888')
    $dominio = $_SERVER['HTTP_HOST'];
    $link_completo = "http://" . $dominio . "/" . $codigo_curto;

    $resposta = [
        'id' => $id_novo,
        'url_original' => $url_original,
        'codigo_curto' => $codigo_curto,
        'link_completo_encurtado' => $link_completo
    ];

    // PASSO 6: ENVIAR A RESPOSTA PARA O REACT
    // Define o status 201 Created (como você sugeriu!)
    http_response_code(201);
    // Avisa o navegador que estamos enviando JSON
    header('Content-Type: application/json');
    // Imprime o JSON
    echo json_encode($resposta);

} catch (PDOException $e) {
    // Se der erro (ex: código curto duplicado), avisa o frontend
    http_response_code(500); // 500 Internal Server Error
    echo json_encode(['erro' => 'Erro ao salvar no banco de dados: ' . $e->getMessage()]);

}
