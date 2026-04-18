<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="mailru-domain" content="l5TnWoaGMHLY7Yy6" />
    <title>GAME SMM — Геймификация сообществ</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased overflow-x-hidden">
    
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="text-2xl font-black tracking-widest text-slate-900 uppercase">GAME<span class="text-cyan-500">SMM</span></span>
            </div>
            <div class="flex items-center gap-2 sm:gap-4">
                <button onclick="openAuthModal('login_form')" class="text-sm font-bold text-slate-600 hover:text-cyan-600 transition-colors px-2 py-2">Вход</button>
                <button onclick="openAuthModal('register_form')" class="text-sm font-bold bg-cyan-500 text-white px-4 py-2 rounded-lg hover:bg-cyan-600 transition-colors shadow-md shadow-cyan-500/30">Регистрация</button>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32 flex flex-col items-center text-center relative">
        <div class="absolute top-10 left-10 w-72 h-72 bg-cyan-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute top-10 right-10 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>

        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-cyan-100 text-cyan-800 text-xs font-black uppercase tracking-wider mb-8 shadow-sm">
            <span class="w-2 h-2 rounded-full bg-cyan-500 animate-pulse"></span>
            Платформа запущена
        </div>
        
        <h1 class="text-5xl md:text-7xl font-extrabold text-slate-900 tracking-tight mb-8 leading-tight">
            Превратите подписчиков <br class="hidden md:block" />
            в <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-500 to-blue-600">активных клиентов</span>
        </h1>
        
        <p class="text-lg md:text-xl text-slate-600 max-w-2xl mb-12 leading-relaxed">
            Автоматизированные конкурсы, рулетки и игры для ВКонтакте и Telegram. Увеличивайте охваты и продажи на автопилоте без рутины.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
            <button onclick="openAuthModal('register_form')" class="px-8 py-4 text-base font-bold text-white bg-slate-900 rounded-xl hover:bg-slate-800 transition-all shadow-xl shadow-slate-900/20 transform hover:-translate-y-1">Начать бесплатно</button>
            <a href="#features" class="px-8 py-4 text-base font-bold text-slate-700 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-all shadow-sm">Узнать больше</a>
        </div>
    </main>

    <div id="authModal" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-slate-900/70 backdrop-blur-md" onclick="closeAuthModal()"></div>
        
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[420px] transition-transform duration-300 scale-95" id="modalContent">
            <button onclick="closeAuthModal()" class="absolute top-0 right-0 md:-right-10 text-white hover:text-cyan-400 transition-colors p-2 z-50">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            
            <div class="relative w-full h-[700px]">
                <div id="modalLoader" class="absolute inset-0 flex items-center justify-center z-0">
                    <div class="w-10 h-10 border-4 border-cyan-500 border-t-transparent rounded-full animate-spin"></div>
                </div>
                <iframe id="authIframe" src="" class="w-full h-full border-none relative z-10 opacity-0 transition-opacity duration-500" allow="clipboard-write" onload="this.classList.remove('opacity-0'); document.getElementById('modalLoader').classList.add('hidden');"></iframe>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('authModal');
        const content = document.getElementById('modalContent');
        const iframe = document.getElementById('authIframe');
        const loader = document.getElementById('modalLoader');

        function openAuthModal(action) {
            loader.classList.remove('hidden');
            iframe.classList.add('opacity-0');
            iframe.src = '/login/?action=' + action;
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95');
                content.classList.add('scale-100');
            }, 10);
            document.body.style.overflow = 'hidden';
        }

        function closeAuthModal() {
            modal.classList.add('opacity-0');
            content.classList.remove('scale-100');
            content.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
                iframe.src = ''; 
                document.body.style.overflow = ''; 
            }, 300);
        }
    </script>
</body>
</html>
