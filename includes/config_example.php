<?php
/**
 * Ficheiro de Configuração - AngoSinais
 * 
 * Copie este ficheiro para config.php e ajuste as configurações
 * de acordo com o seu ambiente.
 */

// Configurações da Base de Dados (para implementação futura)
define('DB_HOST', 'localhost');
define('DB_NAME', 'angosinais');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configurações da Aplicação
define('APP_NAME', 'AngoSinais');
define('APP_URL', 'http://localhost:8000');
define('APP_ENV', 'development'); // development, staging, production

// Configurações de Segurança
define('SESSION_LIFETIME', 3600); // 1 hora
define('API_KEY', 'sua_chave_api_secreta_aqui');

// Configurações de Email (para notificações futuras)
define('SMTP_HOST', 'smtp.example.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'noreply@angosinais.ao');
define('SMTP_PASS', '');
define('SMTP_FROM', 'noreply@angosinais.ao');
define('SMTP_FROM_NAME', 'AngoSinais');

// Configurações WebRTC
define('STUN_SERVER', 'stun:stun.l.google.com:19302');
define('TURN_SERVER', ''); // Configurar servidor TURN próprio
define('TURN_USERNAME', '');
define('TURN_CREDENTIAL', '');

// Configurações de Logs
define('LOG_ENABLED', true);
define('LOG_PATH', __DIR__ . '/logs/');
define('LOG_LEVEL', 'debug'); // debug, info, warning, error

// Timezone
date_default_timezone_set('Africa/Luanda');

// Configurações de Upload
define('UPLOAD_MAX_SIZE', 10 * 1024 * 1024); // 10MB
define('UPLOAD_ALLOWED_TYPES', ['jpg', 'jpeg', 'png', 'pdf']);

// Configurações de Intérpretes
define('MAX_CONCURRENT_CALLS', 10);
define('CALL_TIMEOUT', 3600); // 1 hora

