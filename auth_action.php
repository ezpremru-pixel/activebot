<?php
require_once 'config.php';
require_once 'mailer.php';
ini_set('display_errors', 0); error_reporting(0);

try { $db->exec("ALTER TABLE user ADD COLUMN first_name TEXT DEFAULT ''"); } catch (PDOException $e) {}
try { $db->exec("ALTER TABLE user ADD COLUMN last_name TEXT DEFAULT ''"); } catch (PDOException $e) {}
try { $db->exec("ALTER TABLE user ADD COLUMN avatar_url TEXT DEFAULT ''"); } catch (PDOException $e) {}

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

elseif ($action === 'cancel_register') {
    $email = $_GET['email']; $stmt = $db->prepare("DELETE FROM user WHERE email = ? AND is_verified = 0"); $stmt->execute([$email]);
    header("Location: /login/?action=register_form"); exit;
}

elseif ($action === 'login') {
    $login = trim($_POST['login']); $password = $_POST['password'];
    $stmt = $db->prepare("SELECT * FROM user WHERE email = ? OR vk_id = ?"); $stmt->execute([$login, $login]); $user = $stmt->fetch();
    if ($user && $user['is_verified'] == 0) { header("Location: /login/?action=verify_code_form&email=" . urlencode($user['email'])); exit; }
    if ($user && password_verify($password, $user['password_hash'])) { $_SESSION['user_id'] = $user['id']; header("Location: /panel.php"); exit; } 
    else { header("Location: /login/?error=" . urlencode("Неверный логин или пароль")); exit; }
}

elseif ($action === 'vk_id_login') {
    $raw_data = $_POST['vk_data'] ?? '';
    $data = json_decode($raw_data, true);
    
    $access_token = $data['access_token'] ?? '';
    $vk_id = $data['user_id'] ?? '';
    $id_token = $data['id_token'] ?? '';

    if (!$vk_id && $id_token) {
        $parts = explode('.', $id_token);
        if (isset($parts[1])) {
            $payload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $parts[1])), true);
            $vk_id = $payload['sub'] ?? '';
        }
    }

    if (!$vk_id || !$access_token) { echo "Нет ID от виджета"; exit; }

    // Берем готовые данные от браузера
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $avatar_url = $_POST['avatar_url'] ?? '';

    // Подстраховка (вытягиваем из JWT, если браузеру отрезали интернет)
    if (empty($first_name) && $id_token) {
        $parts = explode('.', $id_token);
        if (isset($parts[1])) {
            $payload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $parts[1])), true);
            $first_name = $payload['first_name'] ?? '';
            $last_name = $payload['last_name'] ?? '';
            $avatar_url = $payload['avatar'] ?? '';
        }
    }
    
    try {
        $stmt = $db->prepare("SELECT id FROM user WHERE vk_id = ?"); $stmt->execute([$vk_id]); $user = $stmt->fetch();
        if ($user) { 
            $stmt = $db->prepare("UPDATE user SET vk_token = ?, first_name = ?, last_name = ?, avatar_url = ? WHERE id = ?"); 
            $stmt->execute([$access_token, $first_name, $last_name, $avatar_url, $user['id']]); 
            $_SESSION['user_id'] = $user['id']; 
        } else { 
            $stmt = $db->prepare("INSERT INTO user (vk_id, vk_token, is_verified, first_name, last_name, avatar_url) VALUES (?, ?, 1, ?, ?, ?)"); 
            $stmt->execute([$vk_id, $access_token, $first_name, $last_name, $avatar_url]); 
            $_SESSION['user_id'] = $db->lastInsertId(); 
        }
        echo "OK";
    } catch (Throwable $e) { echo "Ошибка БД: " . $e->getMessage(); }
    exit;
}
?>
