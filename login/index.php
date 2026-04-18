<?php require_once '../config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="mailru-domain" content="l5TnWoaGMHLY7Yy6" />
    <title>SMM Игры | Авторизация</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        
        /* Фон страницы делаем прозрачным, чтобы iframe не перекрывал лендинг */
        body { 
            background-color: transparent; 
            background-image: none;
            color: #ffffff; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            justify-content: center; 
            min-height: 100vh; 
            text-align: center; 
            margin: 0;
        }
        
        /* ВОЗВРАЩЕН РОДНОЙ ЦВЕТ И ДИЗАЙН ФОРМЫ */
        .container { 
            width: 100%; 
            max-width: 400px; 
            padding: 2.5rem; 
            background: #1c1b23; 
            border-radius: 12px; 
            border: 1px solid rgba(255, 255, 255, 0.05); 
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5); 
            backdrop-filter: blur(10px); 
            position: relative; 
        }
        
        .back-arrow { position: absolute; top: 20px; left: 20px; color: #8b8b99; font-size: 1.5rem; text-decoration: none; transition: 0.3s; }
        .back-arrow:hover { color: #fff; transform: translateX(-2px); }
        .main-logo { max-width: 320px; height: auto; margin: 0 auto 1.5rem; display: block; }
        .auth-toggle { display: flex; width: 100%; background: #1e1e24; border-radius: 8px; margin-bottom: 20px; padding: 4px; border: 1px solid #333; }
        .toggle-btn { flex: 1; padding: 10px; text-align: center; color: #8b8b99; text-decoration: none; border-radius: 6px; font-weight: bold; transition: 0.3s; font-size: 0.95rem; }
        .toggle-btn.active { background: #3f88c5; color: #fff; }
        .toggle-btn:hover:not(.active) { color: #ddd; }
        .input-wrapper { position: relative; margin-bottom: 15px; text-align: left; }
        input { width: 100%; padding: 14px; background: #1e1e24; border: 1px solid #333; border-radius: 8px; color: #fff; font-size: 0.95rem; outline: none; transition: 0.3s; }
        input:focus { border-color: #3f88c5; }
        .eye-btn { position: absolute; right: 15px; top: 15px; cursor: pointer; opacity: 0.5; transition: 0.3s; background: none; border: none; color: white; font-size: 1.2rem; }
        .eye-btn:hover { opacity: 1; color: #3f88c5; }
        .strength-container { display: flex; gap: 5px; margin-top: 5px; margin-bottom: 15px; }
        .strength-bar { height: 4px; flex: 1; border-radius: 2px; background: #333; transition: 0.3s; }
        .btn-submit { width: 100%; padding: 14px; background: #3f88c5; color: #fff; font-size: 1.05rem; font-weight: bold; border: none; border-radius: 8px; cursor: pointer; transition: 0.3s; margin-bottom: 10px; }
        .btn-submit:hover { background: #357abd; transform: translateY(-1px); }
        .divider { margin: 15px 0; color: #666; font-size: 0.85rem; display: flex; align-items: center; justify-content: center; }
        .divider::before, .divider::after { content: ""; width: 30%; border-bottom: 1px solid #444; margin: 0 10px; }
        .links { margin-top: 15px; display: flex; justify-content: center; font-size: 0.9rem; }
        .links a { color: #3f88c5; text-decoration: none; transition: 0.3s; font-weight: 500; }
        .links a:hover { color: #5aa1d8; }
        .alert { color: #ff4757; background: rgba(255, 71, 87, 0.1); border: 1px solid rgba(255, 71, 87, 0.3); padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 0.9rem; }
        .success-msg { color: #2ed573; background: rgba(46, 213, 115, 0.1); border: 1px solid rgba(46, 213, 115, 0.3); padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 0.9rem; }
        #VkIdSdkOAuth { display: flex; justify-content: center; width: 100%; min-height: 44px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <?php $action = $_GET['action'] ?? 'login_form'; ?>
        <?php if (in_array($action, ['verify_code_form', 'reset_request_form', 'reset_form'])): ?>
            <a href="?action=login_form" class="back-arrow">&#8592;</a>
        <?php endif; ?>
        
        <img src="/assets/logo1.png" alt="GAME SMM" class="main-logo">
        <?php if (!empty($_GET['error'])): ?><div class="alert"><?php echo htmlspecialchars($_GET['error']); ?></div><?php endif; ?>
        <?php if (!empty($_GET['msg'])): ?><div class="success-msg"><?php echo htmlspecialchars($_GET['msg']); ?></div><?php endif; ?>

        <?php if ($action === 'login_form' || $action === 'register_form'): ?>
            <div class="auth-toggle">
                <a href="?action=login_form" class="toggle-btn <?php echo $action === 'login_form' ? 'active' : ''; ?>">Вход</a>
                <a href="?action=register_form" class="toggle-btn <?php echo $action === 'register_form' ? 'active' : ''; ?>">Регистрация</a>
            </div>
        <?php endif; ?>

        <?php if ($action === 'login_form'): ?>
            <form action="../auth_action.php" method="POST">
                <input type="hidden" name="action" value="login">
                <div class="input-wrapper"><input type="text" name="login" placeholder="Email" required></div>
                <div class="input-wrapper">
                    <input type="password" id="log_pass" name="password" placeholder="Пароль" required>
                    <button type="button" class="eye-btn" onclick="togglePass('log_pass')">👁</button>
                </div>
                <button type="submit" class="btn-submit">Войти</button>
            </form>
            
            <div class="divider">или</div>
            <div id="VkIdSdkOAuth"></div>
            <script src="https://unpkg.com/@vkid/sdk@latest/dist-sdk/umd/index.js"></script>
            <script type="text/javascript">
                if ('VKIDSDK' in window) {
                    const VKID = window.VKIDSDK;
                    VKID.Config.init({ app: 54548597, redirectUrl: 'https://game-smm.ru/vk_callback', responseMode: VKID.ConfigResponseMode.Callback, source: VKID.ConfigSource.LOWCODE, scope: '', });
                    const oAuth = new VKID.OAuthList();
                    oAuth.render({ container: document.getElementById('VkIdSdkOAuth'), scheme: 'dark', oauthList: ['vkid'] })
                    .on(VKID.WidgetEvents.ERROR, function(e) { console.error(e); })
                    .on(VKID.OAuthListInternalEvents.LOGIN_SUCCESS, function (p) {
                        VKID.Auth.exchangeCode(p.code, p.device_id).then(function(data) {
                            window.vkCallback = function(vkRes) {
                                let fName = '', lName = '', avatar = '';
                                if (vkRes.response && vkRes.response[0]) {
                                    fName = vkRes.response[0].first_name || '';
                                    lName = vkRes.response[0].last_name || '';
                                    avatar = vkRes.response[0].photo_200 || '';
                                }
                                const fd = new URLSearchParams(); 
                                fd.append('action', 'vk_id_login'); fd.append('vk_data', JSON.stringify(data)); 
                                fd.append('first_name', fName); fd.append('last_name', lName); fd.append('avatar_url', avatar);
                                fetch('../auth_action.php', { method: 'POST', body: fd }).then(r => r.text()).then(t => { 
                                    if(t.trim() === 'OK') window.location.href = '/panel.php'; else alert('Ошибка сервера: ' + t); 
                                });
                            };
                            let script = document.createElement('script');
                            script.src = `https://api.vk.com/method/users.get?fields=photo_200&access_token=${data.access_token}&v=5.199&callback=vkCallback`;
                            document.head.appendChild(script);
                        }).catch(function(err) { alert('Ошибка обмена токена: ' + JSON.stringify(err)); });
                    });
                }
            </script>

            <div class="links"><a href="?action=reset_request_form">Забыли пароль?</a></div>

        <?php elseif ($action === 'register_form'): ?>
            <form action="../auth_action.php" method="POST" id="regForm">
                <input type="hidden" name="action" value="register">
                <div class="input-wrapper"><input type="email" name="email" id="email" placeholder="Email" required></div>
                <div class="input-wrapper">
                    <input type="password" id="reg_pass" name="password" placeholder="Пароль" required oninput="checkStrength(this.value)">
                    <button type="button" class="eye-btn" onclick="togglePass('reg_pass')">👁</button>
                </div>
                <div class="input-wrapper">
                    <input type="password" id="reg_pass2" name="password_confirm" placeholder="Повторите пароль" required oninput="checkStrength(document.getElementById('reg_pass').value)">
                    <button type="button" class="eye-btn" onclick="togglePass('reg_pass2')">👁</button>
                </div>
                <div class="strength-container"><div class="strength-bar" id="bar1"></div><div class="strength-bar" id="bar2"></div><div class="strength-bar" id="bar3"></div></div>
                <button type="submit" class="btn-submit" id="regBtn" style="margin-top: 5px;">Зарегистрироваться</button>
            </form>

        <?php elseif ($action === 'reset_request_form'): ?>
            <h2 style="margin-bottom: 10px;">Сброс пароля</h2>
            <p style="color: #8b8b99; font-size: 0.9rem; margin-bottom: 20px;">Введите Email, на который зарегистрирован аккаунт.</p>
            <form action="../auth_action.php" method="POST">
                <input type="hidden" name="action" value="reset_request">
                <div class="input-wrapper"><input type="email" name="email" placeholder="Email" required></div>
                <button type="submit" class="btn-submit">Отправить ссылку</button>
            </form>

        <?php elseif ($action === 'reset_form'): ?>
            <h2 style="margin-bottom: 10px;">Новый пароль</h2>
            <form action="../auth_action.php" method="POST">
                <input type="hidden" name="action" value="reset_password">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($_GET['token'] ?? ''); ?>">
                <div class="input-wrapper">
                    <input type="password" id="new_pass" name="password" placeholder="Новый пароль" required>
                    <button type="button" class="eye-btn" onclick="togglePass('new_pass')">👁</button>
                </div>
                <div class="input-wrapper">
                    <input type="password" id="new_pass2" name="password_confirm" placeholder="Повторите пароль" required>
                    <button type="button" class="eye-btn" onclick="togglePass('new_pass2')">👁</button>
                </div>
                <button type="submit" class="btn-submit">Сохранить</button>
            </form>

        <?php elseif ($action === 'verify_code_form'): ?>
            <?php $email = htmlspecialchars($_GET['email'] ?? ''); ?>
            <h2 style="margin-bottom: 10px;">Подтверждение</h2>
            <p style="color: #8b8b99; font-size: 0.9rem; margin-bottom: 20px;">Код отправлен на <strong><?php echo $email; ?></strong></p>
            <form action="../auth_action.php" method="POST">
                <input type="hidden" name="action" value="verify_code">
                <input type="hidden" name="email" value="<?php echo $email; ?>">
                <div class="input-wrapper"><input type="text" name="code" placeholder="Код" required maxlength="6" style="text-align: center; font-size: 1.5rem; letter-spacing: 5px;"></div>
                <button type="submit" class="btn-submit">Подтвердить</button>
            </form>
        <?php endif; ?>
    </div>
    
    <script>
        function togglePass(id) { let el = document.getElementById(id); el.type = el.type === "password" ? "text" : "password"; }
        function checkStrength(pwd) {
            let b1 = document.getElementById('bar1'), b2 = document.getElementById('bar2'), b3 = document.getElementById('bar3');
            if(!b1) return; let strength = 0;
            if (pwd.length >= 6) strength++; if (pwd.match(/[a-zA-Zа-яА-Я]/) && pwd.match(/[0-9]/)) strength++; if (pwd.length >= 10 && pwd.match(/[^a-zA-Z0-9]/)) strength++;
            b1.style.background = b2.style.background = b3.style.background = "#333";
            if (strength === 0 && pwd.length > 0) { b1.style.background = "#ff4757"; }
            if (strength === 1) { b1.style.background = "#ffa502"; }
            if (strength === 2) { b1.style.background = "#eccc68"; }
            if (strength === 3) { b1.style.background = "#2ed573"; }
        }
    </script>
</body>
</html>
