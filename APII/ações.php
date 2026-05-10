<?php
require_once 'config_Painel.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'register') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';

    if ($name && $email) {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
            $stmt->execute([$name, $email]);
            $userId = $pdo->lastInsertId();

            // Criar notificação
            $msg = "O usuário \"$name\" acabou de fazer o cadastro";
            $stmtNotify = $pdo->prepare("INSERT INTO notifications (type, message) VALUES ('registration', ?)");
            $stmtNotify->execute([$msg]);

            echo json_encode(['success' => true, 'user_id' => $userId]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }
} elseif ($action === 'call_interpreter') {
    $userId = $_POST['user_id'] ?? '';
    $typeId = $_POST['type_id'] ?? '';

    if ($userId && $typeId) {
        try {
            // Buscar nome do usuário
            $stmtUser = $pdo->prepare("SELECT name FROM users WHERE id = ?");
            $stmtUser->execute([$userId]);
            $user = $stmtUser->fetch();

            // Buscar nome do intérprete
            $stmtType = $pdo->prepare("SELECT name FROM interpreter_types WHERE id = ?");
            $stmtType->execute([$typeId]);
            $type = $stmtType->fetch();

            if ($user && $type) {
                $stmt = $pdo->prepare("INSERT INTO calls (user_id, interpreter_type_id) VALUES (?, ?)");
                $stmt->execute([$userId, $typeId]);

                // Criar notificação
                $msg = "O usuário \"{$user['name']}\" acabou de ligar o intérprete {$type['name']}";
                $stmtNotify = $pdo->prepare("INSERT INTO notifications (type, message) VALUES ('call', ?)");
                $stmtNotify->execute([$msg]);

                echo json_encode(['success' => true]);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }
} elseif ($action === 'get_notifications') {
    try {
        $stmt = $pdo->query("SELECT * FROM notifications ORDER BY created_at DESC LIMIT 20");
        $notifications = $stmt->fetchAll();
        echo json_encode(['success' => true, 'notifications' => $notifications]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}
?>
