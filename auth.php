<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Авторизация GameSMM</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .auth-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 300px; margin: 10px; }
        input { w-full; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; width: 90%; }
        button { background: #0077ff; color: white; border: none; padding: 10px; border-radius: 5px; cursor: pointer; width: 100%; font-weight: bold; }
        a { text-decoration: none; color: #0077ff; font-size: 14px; }
        .vk-btn { background: #4680C2; margin-top: 10px; }
    </style>
</head>
<body>

<?php $action = $_GET['action'] ?? 'login_form'; ?>

<?php if ($action === 'login_form'): ?>
<div class="auth-box">
    <h2>Вход</h2>
    <form action="auth_action.php" method="POST">
        <input type="hidden" name="action" value="login">
        <input type="text" name="login" placeholder="Email или ID" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <button type="submit">Войти</button>
    </form>
    <br>
    <a href="auth_action.php?action=vk_login"><button class="vk-btn">Войти через ВКонтакте</button></a>
    <br><br>
    <div style="display: flex; justify-content: space-between;">
        <a href="?action=register_form">Регистрация</a>
        <a href="?action=reset_request_form">Забыли пароль?</a>
    </div>
</div>

<?php elseif ($action === 'register_form'): ?>
<div class="auth-box">
    <h2>Регистрация</h2>
    <form action="auth_action.php" method="POST">
        <input type="hidden" name="action" value="register">
        <input type="email" name="email" placeholder="Ваш Email" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <button type="submit">Зарегистрироваться</button>
    </form>
    <br>
    <a href="?action=login_form">Уже есть аккаунт? Войти</a>
</div>

<?php elseif ($action === 'reset_request_form'): ?>
<div class="auth-box">
    <h2>Сброс пароля</h2>
    <p style="font-size: 12px; color: #666;">Введите ваш Email или ID. Мы отправим письмо со ссылкой.</p>
    <form action="auth_action.php" method="POST">
        <input type="hidden" name="action" value="reset_request">
        <input type="text" name="login" placeholder="Email или ID" required>
        <button type="submit">Отправить письмо</button>
    </form>
    <br>
    <a href="?action=login_form">Вернуться ко входу</a>
</div>

<?php elseif ($action === 'reset_form'): ?>
<div class="auth-box">
    <h2>Новый пароль</h2>
    <form action="auth_action.php" method="POST">
        <input type="hidden" name="action" value="reset_password">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($_GET['token']); ?>">
        <input type="password" name="new_password" placeholder="Новый пароль" required>
        <button type="submit">Сохранить</button>
    </form>
</div>
<?php endif; ?>

</body>
</html>
