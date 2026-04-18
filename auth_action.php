<?php
require_once 'config.php';
require_once 'mailer.php';
ini_set('display_errors', 0); error_reporting(0);

// Подстраховка структуры БД
try { $db->exec("ALTER TABLE user ADD COLUMN first_name TEXT DEFAULT ''"); } catch (PDOException $e) {}
try { $db->exec("ALTER TABLE user ADD COLUMN last_name TEXT DEFAULT ''"); } catch (PDOException $e) {}
try { $db->exec("ALTER TABLE user ADD COLUMN avatar_url TEXT DEFAULT ''"); } catch (PDOException $e) {}
try { $db->exec("ALTER TABLE user ADD COLUMN reset_token TEXT DEFAULT NULL"); } catch (PDOException $e) {}
try { $db->exec("ALTER TABLE user ADD COLUMN reset_expires_at DATETIME DEFAULT NULL"); } catch (PDOException $e) {}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'register') {
    $email = trim($_POST['email']); $password = $_POST['password']; $confirm = $_POST['password_confirm'];
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { header("Location: /login/?action=register_form&error=" . urlencode("Некорректный Email")); exit; }
    if ($password !== $confirm) { header("Location: /login/?action=register_form&error=" . urlencode("Пароли не совпадают")); exit; }
    try {
        $stmt = $db->prepare("SELECT id, is_verified FROM user WHERE email = ?"); $stmt->execute([$email]); $existing = $stmt->fetch();
        if ($existing && $existing['is_verified'] == 1) { header("Location: /login/?action=register_form&error=" . urlencode("Email уже занят")); exit; }
        $code = rand(100000, 999999);
        $hash = password_hash($password, PASSWORD_DEFAULT);
        if ($existing) {
            $stmt = $db->prepare("UPDATE user SET password_hash = ?, email_code = ? WHERE id = ?"); $stmt->execute([$hash, $code, $existing['id']]);
        } else {
            $stmt = $db->prepare("INSERT INTO user (email, password_hash, email_code, is_verified) VALUES (?, ?, ?, 0)"); $stmt->execute([$email, $hash, $code]);
        }
        sendBeautifulMail($email, "Код подтверждения GameSMM", $code, false);
        header("Location: /login/?action=verify_code_form&email=" . urlencode($email)); exit;
    } catch (PDOException $e) { exit; }
}

elseif ($action === 'verify_code') {
    $email = $_POST['email']; $code = trim($_POST['code']);
    $stmt = $db->prepare("SELECT id FROM user WHERE email = ? AND email_code = ?"); $stmt->execute([$email, $code]); $user = $stmt->fetch();
    if ($user) {
        $stmt = $db->prepare("UPDATE user SET is_verified = 1, email_code = NULL WHERE id = ?"); $stmt->execute([$user['id']]);
        $_SESSION['user_id'] = $user['id']; header("Location: /panel.php"); exit;
    } else {
        header("Location: /login/?action=verify_code_form&email=" . urlencode($email) . "&error=" . urlencode("Неверный код")); exit;
    }
}

elseif ($action === 'resend_code') {
    $email = $_GET['email'] ?? '';
    $stmt = $db->prepare("SELECT id, is_verified FROM user WHERE email = ?"); $stmt->execute([$email]); $user = $stmt->fetch();
    if ($user && $user['is_verified'] == 0) {
        $code = rand(100000, 999999);
        $stmt = $db->prepare("UPDATE user SET email_code = ? WHERE id = ?"); $stmt->execute([$code, $user['id']]);
        sendBeautifulMail($email, "Повторный код подтверждения GameSMM", $code, false);
        header("Location: /login/?action=verify_code_form&email=" . urlencode($email) . "&msg=" . urlencode("Новый код отправлен на почту")); exit;
    }
    header("Location: /login/?action=register_form"); exit;
}

elseif ($action === 'reset_request') {
    $email = trim($_POST['email']);
    $stmt = $db->prepare("SELECT id FROM user WHERE email = ? AND is_verified = 1"); $stmt->execute([$email]); $user = $stmt->fetch();
    if ($user) {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $stmt = $db->prepare("UPDATE user SET reset_token = ?, reset_expires_at = ? WHERE id = ?");
        $stmt->execute([$token, $expires, $user['id']]);
        $link = "https://game-smm.ru/login/?action=reset_form&token=" . $token;
        sendBeautifulMail($email, "Сброс пароля GameSMM", $link, true);
    }
    header("Location: /login/?action=reset_request_form&msg=" . urlencode("Если email-адрес указан верно, на него придет ссылка на восстановление пароля.")); exit;
}

elseif ($action === 'reset_password') {
    $token = $_POST['token']; $password = $_POST['password']; $confirm = $_POST['password_confirm'];
    if ($password !== $confirm) { header("Location: /login/?action=reset_form&token=$token&error=" . urlencode("Пароли не совпадают")); exit; }
    
    // Сначала находим пользователя по токену
    $stmt = $db->prepare("SELECT id, reset_expires_at FROM user WHERE reset_token = ?");
    $stmt->execute([$token]); $user = $stmt->fetch();
    
    if ($user) {
        // Проверяем время прямо в PHP
        if (strtotime($user['reset_expires_at']) > time()) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE user SET password_hash = ?, reset_token = NULL, reset_expires_at = NULL WHERE id = ?");
            $stmt->execute([$hash, $user['id']]);
            header("Location: /login/?msg=" . urlencode("Пароль успешно изменен.")); exit;
        } else {
            header("Location: /login/?error=" . urlencode("Ссылка устарела.")); exit;
        }
    } else {
        header("Location: /login/?error=" . urlencode("Недействительная ссылка.")); exit;
    }
}

elseif ($action === 'login') {
    $login = trim($_POST['login']); 
    $password = trim($_POST['password']); // Добавил trim для пароля
    $stmt = $db->prepare("SELECT * FROM user WHERE email = ? OR vk_id = ?"); $stmt->execute([$login, $login]); $user = $stmt->fetch();
    if ($user && $user['is_verified'] == 0) { header("Location: /login/?action=verify_code_form&email=" . urlencode($user['email'])); exit; }
    if ($user && password_verify($password, $user['password_hash'])) { $_SESSION['user_id'] = $user['id']; header("Location: /panel.php"); exit; } 
    header("Location: /login/?error=" . urlencode("Неверный логин или пароль")); exit;
}

elseif ($action === 'vk_id_login') {
    $raw_data = $_POST['vk_data'] ?? ''; $data = json_decode($raw_data, true);
    $access_token = $data['access_token'] ?? ''; $vk_id = $data['user_id'] ?? ''; $id_token = $data['id_token'] ?? '';
    if (!$vk_id && $id_token) {
        $parts = explode('.', $id_token);
        if (isset($parts[1])) { $payload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $parts[1])), true); $vk_id = $payload['sub'] ?? ''; }
    }
    if (!$vk_id || !$access_token) { echo "Нет ID от виджета"; exit; }
    $first_name = $_POST['first_name'] ?? ''; $last_name = $_POST['last_name'] ?? ''; $avatar_url = $_POST['avatar_url'] ?? '';
    try {
        $stmt = $db->prepare("SELECT id FROM user WHERE vk_id = ?"); $stmt->execute([$vk_id]); $user = $stmt->fetch();
        if ($user) { 
            $stmt = $db->prepare("UPDATE user SET vk_token = ?, first_name = ?, last_name = ?, avatar_url = ? WHERE id = ?"); 
            $stmt->execute([$access_token, $first_name, $last_name, $avatar_url, $user['id']]); 
        } else { 
            $stmt = $db->prepare("INSERT INTO user (vk_id, vk_token, is_verified, first_name, last_name, avatar_url) VALUES (?, ?, 1, ?, ?, ?)"); 
            $stmt->execute([$vk_id, $access_token, $first_name, $last_name, $avatar_url]); 
        }
        $_SESSION['user_id'] = $user ? $user['id'] : $db->lastInsertId(); echo "OK";
    } catch (Throwable $e) { echo "Ошибка БД"; }
    exit;
}
?>
