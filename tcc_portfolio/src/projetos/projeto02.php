<?php
$is_subpage = true;
$page_title = 'Aula Web 02';
require_once __DIR__ . '/../layout/header.php';
?>

<main class="pt-28 pb-20 px-6 max-w-4xl mx-auto">

    <!-- Cabeçalho do Projeto -->
    <div class="mb-8">
        <span class="text-xs font-bold uppercase tracking-wider text-orange-400">
            Material Didático & Desenvolvimento Web
        </span>
        <h1 class="text-3xl md:text-5xl font-extrabold text-white mt-2 mb-4">
            Aula Web 02: Elaboração de Projetos Sociais
        </h1>
    </div>

    <!-- Bloco de Acesso Direto -->
   

    <!-- Galeria em Carrossel -->
    <div class="space-y-14">

        <!-- CARROSSEL 1: Versão Site (11 Imagens) -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-white">1. Galeria da Página Web (Site)</h3>
                <span id="counter-site" class="text-xs font-semibold px-2.5 py-1 rounded-full bg-orange-500/10 text-orange-400 border border-orange-500/20">
                    1 de 11
                </span>
            </div>

            <div class="card-bg relative rounded-2xl overflow-hidden border border-slate-800 bg-slate-900 group">
                <div id="carousel-site" class="relative w-full aspect-video overflow-hidden">
                    <!-- Imagem 1 (Visível por padrão) -->
                    <div class="carousel-item-site absolute inset-0 transition-opacity duration-500 opacity-100 flex items-center justify-center bg-slate-950">
                        <img src="./img/img21.png" alt="Tela 1" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/f97316?text=Site+-+Tela+1'">
                    </div>
                    <!-- Imagens 2 a 11 -->
                    <div class="carousel-item-site absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img22.png" alt="Tela 2" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/fbbf24?text=Site+-+Tela+2'">
                    </div>
                    <div class="carousel-item-site absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img23.png" alt="Tela 3" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/38bdf8?text=Site+-+Tela+3'">
                    </div>
                    <div class="carousel-item-site absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img24.png" alt="Tela 4" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/34d399?text=Site+-+Tela+4'">
                    </div>
                    <div class="carousel-item-site absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img25.png" alt="Tela 5" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/a78bfa?text=Site+-+Tela+5'">
                    </div>
                    <div class="carousel-item-site absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img26.png" alt="Tela 6" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/f472b6?text=Site+-+Tela+6'">
                    </div>
                    <div class="carousel-item-site absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img27.png" alt="Tela 7" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/4ade80?text=Site+-+Tela+7'">
                    </div>
                    <div class="carousel-item-site absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img28.png" alt="Tela 8" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/60a5fa?text=Site+-+Tela+8'">
                    </div>
                    <div class="carousel-item-site absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img29.png" alt="Tela 9" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/facc15?text=Site+-+Tela+9'">
                    </div>
                    <div class="carousel-item-site absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img30.png" alt="Tela 10" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/ef4444?text=Site+-+Tela+10'">
                    </div>
                    <div class="carousel-item-site absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img31.png" alt="Tela 11" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/fb923c?text=Site+-+Tela+11'">
                    </div>
                </div>

                <!-- Botões de Navegação -->
                <button onclick="mudarSlide('site', -1)" class="absolute left-3 top-1/2 -translate-y-1/2 p-2 rounded-full bg-slate-950/70 text-white hover:bg-orange-500 transition-all opacity-80 group-hover:opacity-100 z-10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <button onclick="mudarSlide('site', 1)" class="absolute right-3 top-1/2 -translate-y-1/2 p-2 rounded-full bg-slate-950/70 text-white hover:bg-orange-500 transition-all opacity-80 group-hover:opacity-100 z-10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>

            <!-- 11 Quadradinhos Indicadores -->
            <div class="flex justify-center items-center gap-2 mt-4 flex-wrap" id="dots-container-site">
                <button onclick="irParaSlide('site', 0)" class="dot-site w-3.5 h-3.5 rounded-sm bg-orange-500 transition-all" aria-label="Slide 1"></button>
                <button onclick="irParaSlide('site', 1)" class="dot-site w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 2"></button>
                <button onclick="irParaSlide('site', 2)" class="dot-site w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 3"></button>
                <button onclick="irParaSlide('site', 3)" class="dot-site w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 4"></button>
                <button onclick="irParaSlide('site', 4)" class="dot-site w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 5"></button>
                <button onclick="irParaSlide('site', 5)" class="dot-site w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 6"></button>
                <button onclick="irParaSlide('site', 6)" class="dot-site w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 7"></button>
                <button onclick="irParaSlide('site', 7)" class="dot-site w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 8"></button>
                <button onclick="irParaSlide('site', 8)" class="dot-site w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 9"></button>
                <button onclick="irParaSlide('site', 9)" class="dot-site w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 10"></button>
                <button onclick="irParaSlide('site', 10)" class="dot-site w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 11"></button>
            </div>

            <p class="text-slate-400 text-sm mt-3">
                Utilize as setas nas laterais ou os quadradinhos abaixo para navegar entre as 11 telas do site.
            </p>
        </div>

        <!-- CARROSSEL 2: Apostila Google Docs (11 Imagens) -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-white">2. Galeria da Apostila (Google Docs)</h3>
                <span id="counter-docs" class="text-xs font-semibold px-2.5 py-1 rounded-full bg-orange-500/10 text-orange-400 border border-orange-500/20">
                    1 de 11
                </span>
            </div>

            <div class="card-bg relative rounded-2xl overflow-hidden border border-slate-800 bg-slate-900 group">
                <div id="carousel-docs" class="relative w-full aspect-video overflow-hidden">
                    <!-- Imagem 1 (Visível por padrão) -->
                    <div class="carousel-item-docs absolute inset-0 transition-opacity duration-500 opacity-100 flex items-center justify-center bg-slate-950">
                        <img src="./img/img11.png" alt="Página 1" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/38bdf8?text=Apostila+-+Página+1'">
                    </div>
                    <!-- Imagens 2 a 11 -->
                    <div class="carousel-item-docs absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img12.png" alt="Página 2" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/34d399?text=Apostila+-+Página+2'">
                    </div>
                    <div class="carousel-item-docs absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img13.png" alt="Página 3" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/fbbf24?text=Apostila+-+Página+3'">
                    </div>
                    <div class="carousel-item-docs absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img14.png" alt="Página 4" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/f97316?text=Apostila+-+Página+4'">
                    </div>
                    <div class="carousel-item-docs absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img15.png" alt="Página 5" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/a78bfa?text=Apostila+-+Página+5'">
                    </div>
                    <div class="carousel-item-docs absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img16.png" alt="Página 6" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/f472b6?text=Apostila+-+Página+6'">
                    </div>
                    <div class="carousel-item-docs absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img17.png" alt="Página 7" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/4ade80?text=Apostila+-+Página+7'">
                    </div>
                    <div class="carousel-item-docs absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img18.png" alt="Página 8" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/60a5fa?text=Apostila+-+Página+8'">
                    </div>
                    <div class="carousel-item-docs absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img19.png" alt="Página 9" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/facc15?text=Apostila+-+Página+9'">
                    </div>
                    <div class="carousel-item-docs absolute inset-0 transition-opacity duration-500 opacity-0 flex items-center justify-center bg-slate-950">
                        <img src="./img/img20.png" alt="Página 10" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/1200x675/0f141c/ef4444?text=Apostila+-+Página+10'">
                    </div>
            
                </div>

                <!-- Botões de Navegação -->
                <button onclick="mudarSlide('docs', -1)" class="absolute left-3 top-1/2 -translate-y-1/2 p-2 rounded-full bg-slate-950/70 text-white hover:bg-orange-500 transition-all opacity-80 group-hover:opacity-100 z-10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <button onclick="mudarSlide('docs', 1)" class="absolute right-3 top-1/2 -translate-y-1/2 p-2 rounded-full bg-slate-950/70 text-white hover:bg-orange-500 transition-all opacity-80 group-hover:opacity-100 z-10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>

            <!-- 10 Quadradinhos Indicadores -->
            <div class="flex justify-center items-center gap-2 mt-4 flex-wrap" id="dots-container-docs">
                <button onclick="irParaSlide('docs', 0)" class="dot-docs w-3.5 h-3.5 rounded-sm bg-orange-500 transition-all" aria-label="Slide 1"></button>
                <button onclick="irParaSlide('docs', 1)" class="dot-docs w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 2"></button>
                <button onclick="irParaSlide('docs', 2)" class="dot-docs w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 3"></button>
                <button onclick="irParaSlide('docs', 3)" class="dot-docs w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 4"></button>
                <button onclick="irParaSlide('docs', 4)" class="dot-docs w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 5"></button>
                <button onclick="irParaSlide('docs', 5)" class="dot-docs w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 6"></button>
                <button onclick="irParaSlide('docs', 6)" class="dot-docs w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 7"></button>
                <button onclick="irParaSlide('docs', 7)" class="dot-docs w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 8"></button>
                <button onclick="irParaSlide('docs', 8)" class="dot-docs w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 9"></button>
                <button onclick="irParaSlide('docs', 9)" class="dot-docs w-3.5 h-3.5 rounded-sm bg-slate-700 hover:bg-slate-600 transition-all" aria-label="Slide 10"></button>
            </div>

            <p class="text-slate-400 text-sm mt-3">
                Navegue pelas 10 páginas da documentação para conferir o rigor técnico e didático aplicado na apostila.
            </p>
        </div>

    </div>

    
</main>

<!-- Script de Controle dos Carrosséis -->
<script>
    let currentIndexes = {
        site: 0,
        docs: 0
    };

    function mudarSlide(tipo, direcao) {
        const items = document.querySelectorAll(`.carousel-item-${tipo}`);
        let total = items.length;
        let novoIndice = (currentIndexes[tipo] + direcao + total) % total;
        atualizarCarrossel(tipo, novoIndice);
    }

    function irParaSlide(tipo, indice) {
        atualizarCarrossel(tipo, indice);
    }

    function atualizarCarrossel(tipo, novoIndice) {
        const items = document.querySelectorAll(`.carousel-item-${tipo}`);
        const dots = document.querySelectorAll(`.dot-${tipo}`);
        const total = items.length;

        // Esconde o slide atual
        items[currentIndexes[tipo]].classList.remove('opacity-100');
        items[currentIndexes[tipo]].classList.add('opacity-0');
        if (dots[currentIndexes[tipo]]) {
            dots[currentIndexes[tipo]].classList.remove('bg-orange-500');
            dots[currentIndexes[tipo]].classList.add('bg-slate-700');
        }

        // Atualiza para o novo slide
        currentIndexes[tipo] = novoIndice;

        // Mostra o novo slide
        items[currentIndexes[tipo]].classList.remove('opacity-0');
        items[currentIndexes[tipo]].classList.add('opacity-100');
        if (dots[currentIndexes[tipo]]) {
            dots[currentIndexes[tipo]].classList.remove('bg-slate-700');
            dots[currentIndexes[tipo]].classList.add('bg-orange-500');
        }

        // Atualiza o contador de texto
        const counter = document.getElementById(`counter-${tipo}`);
        if (counter) {
            counter.innerText = `${currentIndexes[tipo] + 1} de ${total}`;
        }
    }
</script>

<?php
require_once __DIR__ . '/../layout/footer.php';
?>