<?php
/**
 * API para iniciar uma chamada e alocar um intérprete
 * AngoSinais - Conectando Surdos e Ouvintes em Angola
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Lidar com requisições OPTIONS (CORS preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Apenas aceitar requisições POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Método não permitido. Use POST.'
    ]);
    exit();
}

// Obter dados da requisição
$input = file_get_contents('php://input');
$dados = json_decode($input, true);

// Validar dados
if (!isset($dados['tipo']) || empty($dados['tipo'])) {
    http_response_code(400);
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Tipo de chamada não especificado.'
    ]);
    exit();
}

// Gerar ID único para a chamada
$chamada_id = uniqid('call_', true);

// Simular verificação de disponibilidade de intérpretes
// Em produção, isto consultaria uma base de dados real
$interpretes_disponiveis = [
    [
        'id' => 'int_001',
        'nome' => 'Maria Silva',
        'especialidade' => 'LGA',
        'disponivel' => true
    ],
    [
        'id' => 'int_002',
        'nome' => 'João Santos',
        'especialidade' => 'LGA',
        'disponivel' => true
    ],
    [
        'id' => 'int_003',
        'nome' => 'Ana Costa',
        'especialidade' => 'LGA',
        'disponivel' => false
    ]
];

// Encontrar um intérprete disponível
$interprete_alocado = null;
foreach ($interpretes_disponiveis as $interprete) {
    if ($interprete['disponivel']) {
        $interprete_alocado = $interprete;
        break;
    }
}

if (!$interprete_alocado) {
    http_response_code(503);
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Nenhum intérprete disponível no momento. Por favor, tente novamente em alguns instantes.'
    ]);
    exit();
}

// Criar registo da chamada
// Em produção, isto seria guardado numa base de dados
$chamada = [
    'chamada_id' => $chamada_id,
    'tipo' => $dados['tipo'],
    'interprete' => $interprete_alocado,
    'estado' => 'iniciada',
    'timestamp_inicio' => date('Y-m-d H:i:s'),
    'timestamp_criacao' => $dados['timestamp'] ?? date('c')
];

// Guardar a chamada num ficheiro temporário (em produção, usar base de dados)
$chamadas_dir = __DIR__ . '/../data/chamadas/';
if (!is_dir($chamadas_dir)) {
    mkdir($chamadas_dir, 0755, true);
}

file_put_contents(
    $chamadas_dir . $chamada_id . '.json',
    json_encode($chamada, JSON_PRETTY_PRINT)
);

// Retornar resposta de sucesso
http_response_code(200);
echo json_encode([
    'sucesso' => true,
    'mensagem' => 'Chamada iniciada com sucesso.',
    'chamada_id' => $chamada_id,
    'interprete' => [
        'id' => $interprete_alocado['id'],
        'nome' => $interprete_alocado['nome']
    ],
    'estado' => 'iniciada'
]);

