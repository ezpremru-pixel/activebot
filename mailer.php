<?php
function sendBeautifulMail($to, $subject, $content, $isReset = false) {
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=utf-8\r\n";
    $headers .= "From: GameSMM <noreply@game-smm.ru>\r\n";

    $title = $isReset ? "Восстановление доступа" : "Код подтверждения";
    
    $valueHtml = $isReset 
        ? "<a href='{$content}' style='display: inline-block; padding: 12px 24px; background: #3f88c5; color: #fff; text-decoration: none; font-size: 16px; font-weight: bold; border-radius: 6px;'>Сбросить пароль</a>" 
        : "<span style='font-size: 36px; font-weight: bold; letter-spacing: 8px; color: #00e5ff;'>{$content}</span>";

    $html = "
    <div style='background-color: #0f0f13; padding: 40px 20px; font-family: Arial, sans-serif; text-align: center; color: #ffffff;'>
        <h1 style='color: #ffffff; margin-bottom: 5px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase;'>GAME<span style='color: #3f88c5;'>SMM</span></h1>
        <p style='color: #8b8b99; font-size: 16px; margin-bottom: 30px;'>{$title}</p>
        
        <div style='background: #1e1e24; border: 1px solid #333; padding: 30px; border-radius: 12px; display: inline-block; margin: 0 auto; box-shadow: 0 10px 20px rgba(0,0,0,0.5);'>
            {$valueHtml}
        </div>
        
        <p style='color: #555555; font-size: 12px; margin-top: 40px;'>Если вы не запрашивали это письмо, просто проигнорируйте его.</p>
    </div>";

    return @mail($to, $subject, $html, $headers);
}
?>
