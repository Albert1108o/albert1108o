<?php
$base_url = isset($is_subpage) && $is_subpage ? '../' : '';
?>
<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth light-mode">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' • ' : '' ?>Portfólio TCC - Técnico em Informática</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        body, header, div, a, span, h1, h2, h3, p, button {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }
    </style>
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.remove('light-mode');
        } else {
            document.documentElement.classList.add('light-mode');
        }
    </script>
    <style>
        /* Regras customizadas para o Modo Claro */
        html.light-mode body { background-color: #f8fafc !important; color: #1e293b !important; }
        html.light-mode header { background-color: rgba(248, 250, 252, 0.9) !important; border-color: #e2e8f0 !important; }
        html.light-mode .card-bg { background-color: #ffffff !important; border-color: #e2e8f0 !important; }
        html.light-mode .text-slate-400 { color: #64748b !important; }
        html.light-mode .text-white { color: #0f172a !important; }
        /* Mantém texto branco dentro dos botões laranjas no modo claro */
        html.light-mode .bg-orange-500.text-white { color: #ffffff !important; }
        html.light-mode .border-slate-800 { border-color: #e2e8f0 !important; }
        html.light-mode .timeline-dot { background-color: #f8fafc !important; }
        html.light-mode .nav-icon-btn { background-color: #f1f5f9 !important; border-color: #cbd5e1 !important; color: #475569 !important; }
        html.light-mode .nav-icon-btn:hover { color: #f97316 !important; border-color: #f97316 !important; }
    </style>
</head>
<body class="bg-[#0f141c] text-slate-200 antialiased selection:bg-orange-500 selection:text-white">

    <!-- Navbar Fixa -->
    <header class="fixed top-0 w-full bg-[#0f141c]/90 backdrop-blur-md border-b border-slate-800/80 z-50">
        <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between">
            <!-- Logo / Título -->
            <a href="<?= $base_url ?>index.php" class="text-base font-bold tracking-tight text-white flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-orange-500 shadow-sm shadow-orange-500/50"></span>
                TCC<span class="text-orange-400">.Estágio</span>
            </a>
            
            <!-- Links de Navegação -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-400">
                <a href="<?= $base_url ?>index.php#sobre" class="hover:text-orange-400 transition-colors">Sobre</a>
                <a href="<?= $base_url ?>index.php#timeline" class="hover:text-orange-400 transition-colors">Timeline de Aprendizado</a>
                <a href="<?= $base_url ?>index.php#projetos" class="hover:text-orange-400 transition-colors">Projetos Práticos</a>
            </nav>

            <!-- Botões de Ação -->
            <div class="flex items-center gap-2.5">
                <!-- Ícone de Casa (Voltar ao Index) -->
                <a href="<?= $base_url ?>index.php" title="Voltar à Página Inicial" aria-label="Voltar à Página Inicial" class="nav-icon-btn p-2 rounded-lg bg-slate-800/50 border border-slate-700/60 text-slate-300 hover:text-orange-400 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                </a>

                <!-- Botão de Alternar Tema -->
                <button id="theme-toggle" title="Alternar Tema" aria-label="Alternar modo de cor" class="nav-icon-btn p-2 rounded-lg bg-slate-800/50 border border-slate-700/60 text-slate-300 hover:text-orange-400 transition-all">
                    <svg id="theme-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                    </svg>
                </button>

                <!-- Botão Ver Projetos -->
                <a href="<?= $base_url ?>index.php#projetos" class="px-4 py-2 text-xs font-semibold bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-all shadow-lg shadow-orange-500/10 hidden sm:inline-block">
                    Ver Projetos
                </a>
            </div>
        </div>
    </header>