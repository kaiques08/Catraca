<?php

require_once __DIR__ . '/functions.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método não permitido']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input) || empty($input['cpf'])) {
    http_response_code(400);
    echo json_encode(['error' => 'CPF é obrigatório']);
    exit;
}

$cpf = (string)$input['cpf'];

try {
    $aluno = buscarAluno($cpf);
    echo json_encode([
        'success' => true,
        'aluno'   => $aluno,
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error'   => 'Erro interno ao buscar aluno',
    ]);
}


