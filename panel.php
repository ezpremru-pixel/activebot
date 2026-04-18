<?php require_once 'header.php'; ?>
<?php 
$stmt = $db->prepare("SELECT * FROM vk_groups WHERE user_id = ?"); 
$stmt->execute([$user_id]); 
$groups = $stmt->fetchAll(); 
?>
<div class="bg-gradient-to-r from-teal-50 to-emerald-50 dark:from-slate-800 dark:to-slate-800 border border-teal-100 dark:border-slate-700 rounded-xl p-6 md:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 relative overflow-hidden">
    <div class="relative z-10">
        <h2 class="text-2xl font-bold">Добро пожаловать, <?php echo htmlspecialchars($display_name); ?>!</h2>
        <p class="text-slate-500 dark:text-slate-400 mt-1 text-sm">Обзор и статистика ваших игровых кампаний ВКонтакте</p>
    </div>
    <div class="relative z-10 flex items-center gap-3">
        <a href="#" class="bg-primary text-white hover:bg-cyan-600 px-4 py-2 rounded-md text-sm font-medium transition-colors shadow-sm flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>Запустить игру</a>
        <a href="#" class="bg-white dark:bg-slate-700 text-slate-700 dark:text-white border border-slate-200 dark:border-slate-600 hover:bg-slate-50 dark:hover:bg-slate-600 px-4 py-2 rounded-md text-sm font-medium transition-colors shadow-sm">Пополнить баланс</a>
    </div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl p-5 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-500/20 flex items-center justify-center text-blue-600 dark:text-blue-400"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg></div>
            <div><p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Всего участников в играх</p><p class="text-2xl font-bold mt-0.5">0</p></div>
        </div>
    </div>
    <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl p-5 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-emerald-100 dark:bg-emerald-500/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg></div>
            <div><p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Успешно выдано призов</p><p class="text-2xl font-bold mt-0.5">0</p></div>
        </div>
    </div>
</div>
<div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-sm">
    <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
        <div class="flex items-center gap-2"><svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg><h3 class="text-base font-semibold">Мои сообщества</h3></div>
    </div>
    <div class="p-6">
        <?php if (count($groups) > 0): ?>
            <div class="space-y-3">
                <?php foreach ($groups as $group): ?>
                <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-700/50 rounded-lg border border-slate-100 dark:border-slate-700">
                    <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs font-bold shadow-sm">VK</div><div><p class="font-medium text-sm"><?php echo htmlspecialchars($group['name']); ?></p><p class="text-xs text-slate-500 dark:text-slate-400">ID: <?php echo htmlspecialchars($group['group_id']); ?></p></div></div>
                    <span class="text-xs font-medium text-emerald-500 bg-emerald-100 dark:bg-emerald-500/10 px-2 py-1 rounded">Активно</span>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-8"><p class="text-sm font-medium text-slate-600 dark:text-slate-300 mb-4">Ожидаем подтверждения прав от ВКонтакте.</p><button class="bg-primary text-white hover:bg-cyan-600 px-4 py-2 rounded-md text-sm font-medium transition-colors shadow-sm" onclick="alert('Тут будет OAuth подключение ВК')">Подключить сообщество</button></div>
        <?php endif; ?>
    </div>
</div>

<script>
    // Если панель открылась внутри модального окна на лендинге - вырываемся на весь экран
    if (window !== window.top) { window.top.location.href = window.location.href; }
</script>

<?php require_once 'footer.php'; ?>
