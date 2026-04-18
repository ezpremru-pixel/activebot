<?php
require_once __DIR__ . '/config.php';
if (!isset($_SESSION['user_id'])) { header("Location: /login/"); exit; }
$user_id = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT * FROM user WHERE id = ?"); $stmt->execute([$user_id]); $user = $stmt->fetch();
if (!$user) { session_destroy(); header("Location: /login/"); exit; }

$sub_ends = strtotime($user['sub_ends_at'] ?? '');
$days_left = floor(($sub_ends - time()) / (60 * 60 * 24));
$is_expired = ($days_left < 0 || !$user['sub_ends_at']);

$first_name = $user['first_name'] ?? ''; $last_name = $user['last_name'] ?? ''; $avatar_url = $user['avatar_url'] ?? '';

if (!empty($first_name) || !empty($last_name)) { $display_name = trim($first_name . ' ' . $last_name); } 
elseif (!empty($user['email'])) { $display_name = explode('@', $user['email'])[0]; } 
else { $display_name = 'Пользователь ' . $user['vk_id']; }

if (!empty($avatar_url)) {
    $avatar_html = '<img src="' . htmlspecialchars($avatar_url) . '" alt="Avatar" class="w-8 h-8 rounded-full object-cover">';
} else {
    $letter = mb_strtoupper(mb_substr($display_name, 0, 1, 'UTF-8'), 'UTF-8');
    $avatar_html = '<div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center font-bold text-white text-sm">' . $letter . '</div>';
}

$user_id_display = $user['id']; $balance = 0; $max_games = 1; $max_groups = 1;

// Умная подсветка меню
$curr = basename($_SERVER['PHP_SELF']);
function actCls($p) { global $curr; return $curr === $p ? 'bg-sidebarActive text-white' : 'hover:bg-sidebarHover text-gray-400 hover:text-white'; }
function showMarker($p) { global $curr; return $curr === $p ? '<div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 bg-primary rounded-r-md"></div>' : ''; }
?>
<!DOCTYPE html>
<html lang="ru" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>GAME SMM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class', theme: { extend: { colors: { sidebar: '#000000', sidebarHover: '#1f2937', sidebarActive: '#374151', primary: '#06b6d4' } } } }</script>
    <style> body { transition: background-color 0.3s, color 0.3s; scroll-behavior: smooth; } </style>
</head>
<body class="flex h-screen overflow-hidden bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100 relative">
    
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/70 z-40 hidden md:hidden transition-opacity" onclick="toggleSidebar()"></div>

    <aside id="mobile-sidebar" class="w-64 bg-sidebar flex flex-col text-slate-300 border-r border-slate-800 shrink-0 z-50 fixed inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition-transform duration-300 ease-in-out">
        <div class="p-5 relative flex items-center justify-center">
            <img src="/assets/logo2.png" alt="GAME SMM" class="w-[220px] h-[100px] object-contain">
            <button class="md:hidden absolute right-5 top-1/2 -translate-y-1/2 text-slate-500 hover:text-white" onclick="toggleSidebar()">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto py-2 custom-scrollbar">
            <div class="px-5 text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-2">Навигация</div>
            <nav class="px-3 space-y-1">
                <a href="/panel.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors relative <?php echo actCls('panel.php'); ?>">
                    <?php echo showMarker('panel.php'); ?>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                    <span class="text-sm font-medium">Дашборд</span>
                </a>
                <a href="/catalog.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors relative <?php echo actCls('catalog.php'); ?>">
                    <?php echo showMarker('catalog.php'); ?>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                    <span class="text-sm font-medium">Каталог игр</span>
                </a>
                <a href="/education.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors relative <?php echo actCls('education.php'); ?>">
                    <?php echo showMarker('education.php'); ?>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253"></path></svg>
                    <span class="text-sm font-medium">Обучение</span>
                </a>
            </nav>

            <div class="px-5 text-[10px] font-bold text-blue-500 uppercase tracking-wider mb-2 mt-6 flex items-center gap-2">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M22.688 6.551c.214-.664.062-1.151-.837-1.151h-2.906c-.76 0-1.107.411-1.296.861 0 0-1.48 3.593-3.568 5.942-.676.678-.985.894-1.365.894-.19 0-.476-.216-.476-.838V6.551c0-.759-.221-1.104-.863-1.104H7.202c-.473 0-.756.353-.756.686 0 .717 1.077.883 1.188 2.899v4.382c0 .963-.174 1.14-.555 1.14-.949 0-3.414-3.619-4.846-7.755-.286-.811-.572-1.14-1.336-1.14H-2.01c-.854 0-1.025.411-1.025.861 0 .782 1.002 4.673 4.664 9.805C4.07 20.255 7.518 22 10.655 22c1.884 0 2.115-.424 2.115-1.154v-2.659c0-.853.18-.949.77-.949.428 0 1.188.216 2.946 1.921C18.49 21.054 18.828 22 19.967 22h2.906c.854 0 1.282-.424 1.037-1.272-.266-.889-1.238-2.012-2.523-3.468-.618-.702-1.545-1.458-1.83-1.836-.38-.54-.286-.756 0-1.242 0 0 3.23-4.562 3.541-6.683z"/></svg>
                ВКонтакте
            </div>
            <nav class="px-3 space-y-1">
                <a href="/contests_vk.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors relative <?php echo actCls('contests_vk.php'); ?>">
                    <?php echo showMarker('contests_vk.php'); ?>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm font-medium">Мои конкурсы</span>
                </a>
                <a href="/groups_vk.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors relative <?php echo actCls('groups_vk.php'); ?>">
                    <?php echo showMarker('groups_vk.php'); ?>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span class="text-sm font-medium">Мои сообщества</span>
                </a>
            </nav>

            <div class="px-5 text-[10px] font-bold text-sky-400 uppercase tracking-wider mb-2 mt-6 flex items-center gap-2">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.223-.548.223l.188-2.85 5.18-4.686c.223-.195-.054-.31-.353-.114l-6.4 4.02-2.76-.89c-.6-.188-.61-.6.125-.89l10.736-4.13c.496-.182.932.115.748.887z"/></svg>
                Telegram
            </div>
            <nav class="px-3 space-y-1">
                <a href="/contests_tg.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors relative <?php echo actCls('contests_tg.php'); ?>">
                    <?php echo showMarker('contests_tg.php'); ?>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm font-medium">Мои конкурсы</span>
                </a>
                <a href="/channels_tg.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors relative <?php echo actCls('channels_tg.php'); ?>">
                    <?php echo showMarker('channels_tg.php'); ?>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    <span class="text-sm font-medium">Мои каналы/боты</span>
                </a>
            </nav>

            <div class="px-5 text-[10px] font-bold text-purple-500 uppercase tracking-wider mb-2 mt-6 flex items-center gap-2">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
                Сайты (JS Виджет)
            </div>
            <nav class="px-3 space-y-1">
                <a href="/widgets.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors relative <?php echo actCls('widgets.php'); ?>">
                    <?php echo showMarker('widgets.php'); ?>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm font-medium">Мои виджеты</span>
                </a>
                <a href="/domains.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors relative <?php echo actCls('domains.php'); ?>">
                    <?php echo showMarker('domains.php'); ?>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                    <span class="text-sm font-medium">Мои домены</span>
                </a>
            </nav>

            <div class="px-5 text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-6">Аккаунт</div>
            <nav class="px-3 space-y-1 mb-4">
                <a href="/billing.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors relative <?php echo actCls('billing.php'); ?>">
                    <?php echo showMarker('billing.php'); ?>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    <span class="text-sm font-medium">Подписки и платежи</span>
                </a>
                <a href="/referral.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors relative <?php echo actCls('referral.php'); ?>">
                    <?php echo showMarker('referral.php'); ?>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span class="text-sm font-medium">Партнерская программа</span>
                </a>
                <a href="/settings.php" class="flex items-center gap-3 px-3 py-2 rounded-md transition-colors relative <?php echo actCls('settings.php'); ?>">
                    <?php echo showMarker('settings.php'); ?>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span class="text-sm font-medium">Настройки</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-slate-800 bg-black flex items-center justify-between">
            <div class="flex items-start gap-3">
                <?php echo $avatar_html; ?>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-white truncate"><?php echo htmlspecialchars($display_name); ?></p>
                    <p class="text-[10px] text-slate-500 truncate">ID: <?php echo $user_id_display; ?></p>
                    
                    <div class="mt-1.5 flex flex-col gap-0.5">
                        <span class="text-[9px] text-emerald-400 font-bold bg-emerald-400/10 px-1.5 py-0.5 rounded w-max border border-emerald-400/20">Доступно игр: <?php echo $max_games; ?></span>
                        <span class="text-[9px] text-emerald-400 font-bold bg-emerald-400/10 px-1.5 py-0.5 rounded w-max border border-emerald-400/20">Доступно групп: <?php echo $max_groups; ?></span>
                    </div>

                </div>
            </div>
            <a href="/logout.php" class="text-red-500 hover:text-red-400 transition-colors ml-2" title="Выйти">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col min-w-0">
        <header class="h-14 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between px-4 sm:px-6 shrink-0 z-10">
            <button onclick="toggleSidebar()" class="md:hidden mr-auto text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
            <div class="hidden md:block"></div>
            
            <div class="flex items-center gap-2 sm:gap-4">
                <div class="hidden sm:flex items-center gap-1 text-xs font-medium bg-slate-100 dark:bg-slate-700 px-2 py-1 rounded text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-600">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><path d="M12 6v6l4 2"></path></svg>
                    <span id="moscow-time">--:--</span>
                    <span class="text-[9px] text-slate-400 ml-1">МСК</span>
                </div>
                
                <div class="flex items-center gap-1 text-xs font-bold text-primary bg-primary/10 border border-primary/20 px-2 py-1 rounded">
                    <span><?php echo $balance; ?> ₽</span>
                    <svg class="w-3 h-3 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0110 0v4"></path></svg>
                </div>

                <?php if ($is_expired): ?>
                    <div class="flex items-center gap-1 text-[10px] sm:text-xs font-bold text-red-500 bg-red-500/10 border border-red-500/20 px-2 py-1 rounded">
                        <span class="hidden sm:inline">Подписка истекла</span><span class="sm:hidden">Истекла</span>
                    </div>
                <?php else: ?>
                    <div class="flex items-center gap-1 text-[10px] sm:text-xs font-bold text-emerald-500 bg-emerald-500/10 border border-emerald-500/20 px-2 py-1 rounded">
                        <span class="hidden sm:inline">Осталось: <?php echo $days_left; ?> дней</span><span class="sm:hidden"><?php echo $days_left; ?> дн.</span>
                    </div>
                <?php endif; ?>

                <div class="hidden sm:block h-5 w-px bg-slate-300 dark:bg-slate-600"></div>
                <button onclick="toggleTheme()" class="hidden sm:block text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 transition-colors">
                    <svg id="theme-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"></svg>
                </button>
            </div>
        </header>
        
        <div class="flex-1 overflow-auto p-4 md:p-6 lg:p-8 relative">
            <div class="max-w-6xl mx-auto space-y-6">
