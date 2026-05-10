<?php
/**
 * API para verificar e atualizar o estado de uma chamada
 * AngoSinais - Conectando Surdos e Ouvintes em Angola
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

// Lidar com requisições OPTIONS (CORS preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$chamadas_dir = __DIR__ . '/../data/chamadas/';

// GET - Verificar estado da chamada
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isset($_GET['chamada_id']) || empty($_GET['chamada_id'])) {
        http_response_code(400);
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'ID da chamada não especificado.'
        ]);
        exit();
    }

    $chamada_id = $_GET['chamada_id'];
    $ficheiro_chamada = $chamadas_dir . $chamada_id . '.json';

    if (!file_exists($ficheiro_chamada)) {
        http_response_code(404);
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Chamada não encontrada.'
        ]);
        exit();
    }

    $chamada = json_decode(file_get_contents($ficheiro_chamada), true);

    http_response_code(200);
    echo json_encode([
        'sucesso' => true,
        'chamada' => $chamada
    ]);
    exit();
}

// POST - Atualizar estado da chamada
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $dados = json_decode($input, true);

    if (!isset($dados['chamada_id']) || empty($dados['chamada_id'])) {
        http_response_code(400);
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'ID da chamada não especificado.'
        ]);
        exit();
    }

    if (!isset($dados['estado']) || empty($dados['estado'])) {
        http_response_code(400);
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Estado da chamada não especificado.'
        ]);
        exit();
    }

    $chamada_id = $dados['chamada_id'];
    $ficheiro_chamada = $chamadas_dir . $chamada_id . '.json';

    if (!file_exists($ficheiro_chamada)) {
        http_response_code(404);
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Chamada não encontrada.'
        ]);
        exit();
    }

    // Carregar chamada existente
    $chamada = json_decode(file_get_contents($ficheiro_chamada), true);

    // Atualizar estado
    $chamada['estado'] = $dados['estado'];
    
    // Adicionar timestamp de término se a chamada foi terminada
    if ($dados['estado'] === 'terminada') {
        $chamada['timestamp_fim'] = date('Y-m-d H:i:s');
        
        // Calcular duração
        $inicio = strtotime($chamada['timestamp_inicio']);
        $fim = strtotime($chamada['timestamp_fim']);
        $chamada['duracao_segundos'] = $fim - $inicio;
    }

    // Guardar chamada atualizada
    file_put_contents(
        $ficheiro_chamada,
        json_encode($chamada, JSON_PRETTY_PRINT)
    );

    http_response_code(200);
    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Estado da chamada atualizado.',
        'chamada' => $chamada
    ]);
    exit();
}

// Método não suportado
http_response_code(405);
echo json_encode([
    'sucesso' => false,
    'mensagem' => 'Método não permitido.'
]);

