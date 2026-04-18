<?php
require_once __DIR__ . '/libs/PHPMailer/Exception.php';
require_once __DIR__ . '/libs/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/libs/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendBeautifulMail($to, $subject, $content, $isReset = false) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.mail.ru';
        $mail->SMTPAuth   = true;
        
        $mail->Username   = 'noreply@game-smm.ru'; 
        $mail->Password   = 'V04uyLL1Zk57vmx6lF3O'; 
        
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('noreply@game-smm.ru', 'GAME SMM');
        $mail->addAddress($to);

        // Динамические тексты в зависимости от типа письма
        $title = $isReset ? "Восстановление доступа к аккаунту" : "Код подтверждения регистрации";
        
        $messageText = $isReset 
            ? "Вы запросили сброс пароля для вашего аккаунта на платформе <b>GAME SMM</b>. Нажмите на кнопку ниже, чтобы задать новый пароль:"
            : "Добро пожаловать на платформу <b>GAME SMM</b>! Чтобы завершить регистрацию и подтвердить свой email, пожалуйста, введите этот код на сайте:";

        $valueHtml = $isReset 
            ? "<a href='{$content}' style='display: inline-block; padding: 14px 28px; background: #06b6d4; color: #fff; text-decoration: none; font-size: 16px; font-weight: bold; border-radius: 8px; box-shadow: 0 4px 15px rgba(6, 182, 212, 0.4); text-transform: uppercase;'>Сбросить пароль</a>" 
            : "<div style='font-size: 44px; font-weight: 900; letter-spacing: 14px; color: #06b6d4; text-shadow: 0 0 10px rgba(6, 182, 212, 0.3); margin-left: 14px;'>{$content}</div>";

        // Абсолютный путь до картинки (обязательно для писем)
        $logoUrl = "https://game-smm.ru/assets/logo2.png";

        $html = "
        <div style='background-color: #374151; padding: 50px 20px; font-family: \"Segoe UI\", Helvetica, Arial, sans-serif; text-align: center; color: #ffffff;'>
            <div style='max-width: 600px; margin: 0 auto; background: #2d3748; border: 1px solid #4a5568; border-radius: 16px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.4);'>
                
                <div style='background: #000000; padding: 35px 20px; border-bottom: 1px solid #4a5568;'>
                    <img src='{$logoUrl}' alt='GAME SMM' style='max-width: 360px; height: auto; display: block; margin: 0 auto;'>
                </div>

                <div style='padding: 45px 30px;'>
                    <h2 style='color: #ffffff; margin-top: 0; margin-bottom: 20px; font-size: 22px; font-weight: 700;'>{$title}</h2>
                    <p style='color: #cbd5e1; font-size: 15px; line-height: 1.6; margin-bottom: 35px;'>
                        {$messageText}
                    </p>
                    
                    <div style='background: #1e293b; border: 1px dashed #475569; padding: 25px; border-radius: 12px; display: inline-block; min-width: 250px;'>
                        {$valueHtml}
                    </div>
                    
                    " . (!$isReset ? "<p style='color: #94a3b8; font-size: 13px; margin-top: 25px;'>Код действителен в течение 15 минут.</p>" : "") . "
                </div>

                <div style='background: #1e293b; padding: 20px; text-align: center; border-top: 1px solid #4a5568;'>
                    <p style='color: #94a3b8; font-size: 12px; margin: 0; line-height: 1.5;'>
                        Если вы не запрашивали это письмо, просто проигнорируйте его.<br>
                        &copy; " . date('Y') . " GAME SMM. Все права защищены.
                    </p>
                </div>
            </div>
        </div>";

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $html;

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Ошибка отправки письма на {$to}: {$mail->ErrorInfo}");
        return false;
    }
}
?>
