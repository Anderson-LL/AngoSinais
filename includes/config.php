<?php
// Configuração da base de dados
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'sistema_web');

// Aqui o PHP tenta ligar-se ao MySQL
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD);

// Verificar conexão
if (!$conn) {
    die("ERRO: Não foi possível conectar ao MySQL. " . mysqli_connect_error());
}

// Criar a base de dados se não existir
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if (mysqli_query($conn, $sql)) {
    // Selecionar a base de dados
    mysqli_select_db($conn, DB_NAME);
} else {
    die("ERRO: Não foi possível criar a base de dados. " . mysqli_error($conn));
}

// Criar tabela de utilizadores se não existir
$sql = "CREATE TABLE IF NOT EXISTS usuarios (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    foto VARCHAR(255) DEFAULT 'default.jpg',
    data_registo TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!mysqli_query($conn, $sql)) {
    die("ERRO: Não foi possível criar a tabela de utilizadores. " . mysqli_error($conn));
}

// Definir variáveis de sessão ou Isso inicia a sessão PHP — como uma memória guardada
//session_start();






// ===============================
// ⚙️ CONFIGURAÇÕES GERAIS DA APLICAÇÃO
// ===============================
define('APP_NAME', 'AngoSinais');
define('APP_URL', 'http://localhost:8080/Angola');
define('APP_ENV', 'development'); // development, production

// Fuso horário
date_default_timezone_set('Africa/Luanda');

// ===============================
// 🔐 CONFIGURAÇÕES DE SESSÃO E SEGURANÇA
// ===============================
define('SESSION_LIFETIME', 3600); // 1 hora

session_start([
    'cookie_lifetime' => SESSION_LIFETIME,
    'gc_maxlifetime' => SESSION_LIFETIME,
]);

// ===============================
// 📧 CONFIGURAÇÕES DE EMAIL (para o futuro)
// ===============================
define('SMTP_HOST', 'smtp.example.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'noreply@angosinais.ao');
define('SMTP_PASS', '');
define('SMTP_FROM', 'noreply@angosinais.ao');
define('SMTP_FROM_NAME', 'AngoSinais');

// Função para limpar e validar dados de entrada
function limpar_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($conn, $data);
}

/**
 * Verificar se o utilizador está autenticado
 */
function usuario_logado() {
    return isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
}

/**
 * Obter o nome da aplicação
 */
function app_nome() {
    return APP_NAME;
}


?>
